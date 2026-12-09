import { ActionContext, ActionTree } from 'vuex';
import { NewSenderOrder, SenderOrdersFilter, SenderState } from './types';
import { RootState } from '../types';
import apiService from '../../services/apiService';
import { apiEndpoint } from '../../constants/api';
import { handleRequestError, handleRequestSuccess } from '../../helpers/handleRequest';
import { router } from '../../app';
import { routesConst } from '../../routes';
import { debounce } from '../../utils/debounce';

// Create debounced version of the API call per shipment index
const debouncedPriceCalculations = new Map();

const getDebouncedPriceCalculation = (index: number) => {
  if (!debouncedPriceCalculations.has(index)) {
    debouncedPriceCalculations.set(index, debounce(async (
      context: ActionContext<SenderState, RootState>,
      payload: { index: any, weight: any }
    ) => {
      // Get delivery_type from order data
      const orderData = context.state.newOrder[payload.index];
      const deliveryType = orderData.delivery_type || 'drop_point';

      const response = await apiService.post(apiEndpoint.calculatePriceByWeight(), {
        weight: payload.weight,
        delivery_type: deliveryType,
      })
      context.commit('UPDATE_PRICE', { index: payload.index, value: response.data.price });
    }, 500));
  }
  return debouncedPriceCalculations.get(index);
};

export const actions: ActionTree<SenderState, RootState> = {
  //GET ORDERS
  async getSenderOrders(
    context: ActionContext<SenderState, RootState>,
    payload: { filter: {}; page: number } = { filter: {}, page: 1 },
  ): Promise<void> {
    try {
      context.commit('SET_LOADING', true);
      const senderID = context.rootState.user.sender_id;
      let response = await apiService.post(apiEndpoint.getSenderOrders(senderID, payload.page), {
        filter: payload.filter,
      });

      if (response.status === 200) {
        if (!context.rootState.isMobile) {
          context.commit('SET_SENDER_ORDERS', response.data.data);
        }
        if (context.rootState.isMobile) {
          context.commit('SET_SENDER_MOBILE_ORDERS', response.data.data);
        }
        context.commit('SET_META', response.data.meta);
        context.commit('SET_LINKS', response.data.links);
        context.commit('SET_LOADING', false);
      }
    } catch (error) {
      context.commit('SET_LOADING', false);
      handleRequestError(error);
    }
  },
  // FILTER ORDERS
  async setSenderOrdersFilter(
    context: ActionContext<SenderState, RootState>,
    data: SenderOrdersFilter,
  ): Promise<void> {
    context.commit('SET_ORDERS_FILTER', data);
  },
  // RESET ORDERS FILTER
  async resetSenderOrdersFilter(context: ActionContext<SenderState, RootState>): Promise<void> {
    context.commit('RESET_ORDERS_FILTER');
  },
  //SET PAGE
  async setSenderCurrentPage(
    context: ActionContext<SenderState, RootState>,
    page: number,
  ): Promise<void> {
    context.commit('SET_SENDER_CURRENT_PAGE', page);
  },
  //Clear mobile orders
  async clearSenderMobileOrders(context: ActionContext<SenderState, RootState>): Promise<void> {
    context.commit('CLEAR_SENDER_MOBILE_ORDERS');
  },
  // CREATE NEW ORDER
  async setDeliveryType(
    context: ActionContext<SenderState, RootState>,
    type: number,
  ): Promise<void> {
    context.commit('SET_DELIVERY_TYPE', type);
  },
  async addAdditionalShipment(
    context: ActionContext<SenderState, RootState>,
    type: any,
  ): Promise<void> {
    context.commit('ADD_ADDITIONAL_SHIPMENT', type);
  },
  async deleteAdditionalShipment(
    context: ActionContext<SenderState, RootState>,
    index: number,
  ): Promise<void> {
    context.commit('DELETE_ADDITIONAL_SHIPMENT', index);
  },
  async resetOrderData(context: ActionContext<SenderState, RootState>): Promise<void> {
    await context.commit('RESET_ORDER_DATA');
  },
  // SEND NEW ORDER
  async sendNewOrder(
    context: ActionContext<SenderState, RootState>,
    payload: { data: NewSenderOrder[]; translate: Function },
  ): Promise<void> {
    try {
      const response = await apiService.post(apiEndpoint.createOrder(), { data: payload.data });
      if (response.status === 200) {
        return response.data.ids;
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  async updateOrderPriceByWeight(
    context: ActionContext<SenderState, RootState>,
    payload: { index: any, weight: any },
  ) {
    // Use debounced version per shipment index to avoid conflicts between multiple shipments
    const debouncedFn = getDebouncedPriceCalculation(payload.index);
    debouncedFn(context, payload);
  },
  // SEND UNAUTHORIZED NEW ORDER
  async sendUnauthorizedNewOrder(
    context: ActionContext<SenderState, RootState>,
    payload: { data: NewSenderOrder[]; translate: Function },
  ): Promise<void> {
    try {
      console.log('STORE: siunčiam užsakymą');
      const response = await apiService.post(apiEndpoint.createUnauthOrder(), {
        data: payload.data,
      });
      console.log('STORE: gavom atsakymą:', response);
      if (response.status === 200) {
        return response.data.ids;
      }
    } catch (error) {
      console.log('STORE: klaida:', error);
      handleRequestError(error);
    }
  },
  async initiateOrderPayment(
    context: ActionContext<SenderState, RootState>,
    payload: { data: any; translate: Function },
  ): Promise<void> {
    try {
      const response = await apiService.post(apiEndpoint.orderPayment(), payload.data);
      if (response.status === 200) {
        context.commit('SET_SENDER_BUTTON_LOADING', false);
        // Don't show success notification here - payment is not completed yet
        // Success notification will be shown after Stripe redirect
        return response.data;
      }
    } catch (error) {
      context.commit('SET_SENDER_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },
  async initiatePayseraPayment(
    context: ActionContext<SenderState, RootState>,
    data: any,
  ): Promise<void> {
    try {
      const response = await apiService.post(apiEndpoint.payseraPayment(), data);
      if (response.status === 200) {
        context.commit('SET_SENDER_BUTTON_LOADING', false);
        return response.data;
      }
    } catch (error) {
      context.commit('SET_SENDER_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },

  async getNewCreatedOrderById(
    context: ActionContext<SenderState, RootState>,
    orderId: string,
  ): Promise<void> {
    try {
      const response = await apiService.post(apiEndpoint.getAllOrdersByOrderId(), {
        order_id: orderId,
      });

      if (response.status === 200) {
        context.commit('SET_NEW_ORDERS_BY_ID', response.data.data);
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  async resetCreatedOrders(context: ActionContext<SenderState, RootState>): Promise<void> {
    context.commit('RESET_NEW_ORDERS_BY_ID');
  },
};
