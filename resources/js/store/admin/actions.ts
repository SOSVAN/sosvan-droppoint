import { ActionContext, ActionPayload, ActionTree } from 'vuex';
import { RootState } from '../types';
import { AdminState, OrderStatus, OrdersFilter, UpdateOrderPayload } from './types';
import apiService from '../../services/apiService';
import { apiEndpoint } from '../../constants/api';
import { handleRequestError, handleRequestSuccess } from '../../helpers/handleRequest';
import { AxiosResponse } from 'axios';

export const actions: ActionTree<AdminState, RootState> = {
  //Fetch All ORDERS
  async fetchAllOrders(
    context: ActionContext<AdminState, RootState>,
    payload: { filter: {}; page: number } = { filter: {}, page: 1 },
  ): Promise<void> {
    try {
      context.commit('SET_LOADING', true);
      const response = await apiService.post(apiEndpoint.getAllOrdersForAdmin(payload.page), {
        filter: payload.filter,
      });
      if (response.status === 200) {
        if (!context.rootState.isMobile) {
          context.commit('SET_ORDERS', response.data.data);
        }
        if (context.rootState.isMobile) {
          context.commit('SET_MOBILE_ORDERS', response.data.data);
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
  async setOrdersFilter(
    context: ActionContext<AdminState, RootState>,
    data: OrdersFilter,
  ): Promise<void> {
    context.commit('SET_ORDERS_FILTER', data);
  },
  // RESET ORDERS FILTER
  async resetOrdersFilter(context: ActionContext<AdminState, RootState>): Promise<void> {
    context.commit('RESET_ORDERS_FILTER');
  },
  // CLEAR MOBILE ORDERS
  async clearMobileOrders(context: ActionContext<AdminState, RootState>): Promise<void> {
    context.commit('CLEAR_MOBILE_ORDERS');
  },
  // SET PAGE
  async setCurrentPage(context: ActionContext<AdminState, RootState>, page: number): Promise<void> {
    context.commit('SET_CURRENT_PAGE', page);
  },
  // FETCH ALL AVAILABLE DRIVERS
  async fetchAllAvailableDrivers(
    context: ActionContext<AdminState, RootState>,
    orderId: number,
  ): Promise<void> {
    try {
      const response = await apiService.post(apiEndpoint.getAvailableDrivers(orderId));
      if (response.status === 200) {
        context.commit('SET_AVAILABLE_DRIVERS', response.data.data);
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  // ASSIGN DRIVER TO ORDER
  async assignDriver(
    context: ActionContext<AdminState, RootState>,
    payload: { driverId: -1; orderId: -1; translate },
  ): Promise<void> {
    try {
      const response = await apiService.post(
        apiEndpoint.assignDriverToOrder(payload.driverId, payload.orderId),
      );
      if (response.status === 200) {
        handleRequestSuccess(payload.translate('driver_assign_success'));
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  // UPDATE ORDER
  async updateOrder(
    context: ActionContext<AdminState, RootState>,
    payload: UpdateOrderPayload,
  ): Promise<void> {
    try {
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.updateOrderAdmin(payload.order_id),
        payload.data,
      );
      if (response.status === 200) {
        handleRequestSuccess(payload.translate('saved'));
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  // CONFIRM ORDER COMPLETION
  async confirmOrderCompletion(
    context: ActionContext<AdminState, RootState>,
    payload: OrderStatus,
  ): Promise<any> {
    try {
      const response = await apiService.post(
        apiEndpoint.confirmOrderCompletion(payload.orderId),
        payload.data,
      );
      if (response.status === 200) {
        context.commit('SET_ORDER_STATUS', { id: payload.orderId, value: payload.data.status });
        handleRequestSuccess(payload.translate('order_completed'));
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  // UPDATE ORDER UI
  async setUpdateOrderUI(
    context: ActionContext<AdminState, RootState>,
    payload: {
      id: number;
      status: string;
      pickupCity: string;
      deliveryCity: string;
      pickupAddress: string;
      dropOffAddress: string;
    },
  ): Promise<void> {
    context.commit('SET_ORDER_UPDATE_DATA', {
      id: payload.id,
      status: payload.status,
      pickupCity: payload.pickupCity,
      deliveryCity: payload.deliveryCity,
      pickupAddress: payload.pickupAddress,
      dropOffAddress: payload.dropOffAddress,
    });
  },
};
