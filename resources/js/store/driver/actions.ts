import { ActionContext, ActionTree } from 'vuex';
import { DriverOrdersFilter, DriverState } from './types';
import { RootState } from '../types';
import apiService from '../../services/apiService';
import { apiEndpoint } from '../../constants/api';
import { handleRequestDanger, handleRequestError, handleRequestSuccess } from '../../helpers/handleRequest';
import { AxiosResponse } from 'axios';

export const actions: ActionTree<DriverState, RootState> = {
  async fetchOrders(context: ActionContext<DriverState, RootState>): Promise<any> {
    try {
      const driverID = context.rootState.user.driver_data.id;
      const response: AxiosResponse = await apiService.get(
        apiEndpoint.getOrdersByDriverSettings(driverID),
      );
      if (response.status === 200) {
        context.commit('SET_ORDERS', response.data.data);
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  async getDriverOrders(
    context: ActionContext<DriverState, RootState>,
    payload: { filter: {}; page: number } = { filter: {}, page: 1 },
  ): Promise<any> {
    try {
      context.commit('SET_LOADING', true);
      const driverId = context.rootState.user.driver_data.id;
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.getAllDriverOrders(driverId, payload.page),
        {
          filter: payload.filter,
        },
      );

      if (response.status === 200) {
        if (!context.rootState.isMobile) {
          context.commit('SET_DRIVER_ORDERS', response.data.data);
        }
        if (context.rootState.isMobile) {
          context.commit('SET_MOBILE_DRIVER_ORDERS', response.data.data);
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
  async setDriverOrdersFilter(
    context: ActionContext<DriverState, RootState>,
    data: DriverOrdersFilter,
  ): Promise<void> {
    context.commit('SET_ORDERS_FILTER', data);
  },
  // RESET ORDERS FILTER
  async resetDriverOrdersFilter(context: ActionContext<DriverState, RootState>): Promise<void> {
    context.commit('RESET_ORDERS_FILTER');
  },
  //SET PAGE
  async setDriverCurrentPage(
    context: ActionContext<DriverState, RootState>,
    page: number,
  ): Promise<void> {
    context.commit('SET_DRIVER_CURRENT_PAGE', page);
  },
  //Clear mobile orders
  async clearDriverMobileOrders(context: ActionContext<DriverState, RootState>): Promise<void> {
    context.commit('CLEAR_DRIVER_MOBILE_ORDERS');
  },
  async reserveOrder(
    context: ActionContext<DriverState, RootState>,
    { order_id, translate },
  ): Promise<any> {
    try {
      context.commit('STE_DRIVER_BUTTON_LOADING', true);
      const driverID = context.rootState.user.driver_data.id;
      

      const response: AxiosResponse = await apiService.post(
        apiEndpoint.reserveOrder(driverID, order_id),
      );

      console.log(response);

      if (response.data.success == true) {
        context.commit('STE_DRIVER_BUTTON_LOADING', false);
        context.commit('SET_ORDER_RESERVED', order_id);
        handleRequestSuccess(translate('reserved'));
      } else {
        context.commit('STE_DRIVER_BUTTON_LOADING', false);
        handleRequestDanger(response.data.message);
        throw new Error(response.data.message);
      }



    } catch (error) {
      context.commit('STE_DRIVER_BUTTON_LOADING', false);
      if (error.response && error.response.data && error.response.data.message) {
        handleRequestError({
          response: { data: { message: error.response.data.message } },
        });
      } else {
        // handleRequestError({
        //   response: { data: { message: translate('something_is_wrong') } },
        // });
      }
      throw error;
    }
  },
  async cancelOrderReservation(
    context: ActionContext<DriverState, RootState>,
    { order_id, translate },
  ): Promise<any> {
    try {
      context.commit('STE_DRIVER_BUTTON_LOADING', true);
      const driverID = context.rootState.user.driver_data.id;
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.cancelOrderReservation(order_id, driverID),
      );
      if (response.status === 200) {
        context.commit('STE_DRIVER_BUTTON_LOADING', false);
        context.commit('SET_ORDER_CANCELLED', order_id);
        handleRequestSuccess(translate('reservation_deleted_success'));
      }
    } catch (error) {
      context.commit('STE_DRIVER_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },

  async extendReservation(
    context: ActionContext<DriverState, RootState>,
    { orderId, translate },
  ): Promise<any> {
    try {
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.setExtendOrderReservation(orderId),
      );
      if (response.status === 200) {
        handleRequestSuccess(translate('time_added'));
      }
    } catch (error) {
      handleRequestError(error);
    }
  },

  async completePickupShipment(
    context: ActionContext<DriverState, RootState>,
    { recipient_code, translate },
  ): Promise<any> {
    try {
      context.commit('STE_DRIVER_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.completeDeliveryToAddress(),
        {
          recipient_code,
        },
      );
      if (response.status === 200) {
        context.commit('STE_DRIVER_BUTTON_LOADING', false);
        context.commit('SET_COMPLETE_PICKUP_SHIPMENT', recipient_code);
        handleRequestSuccess(translate('shipment_has_been_delivered'));
        return response.data;
      }
    } catch (error) {
      context.commit('STE_DRIVER_BUTTON_LOADING', false);
      handleRequestError({
        response: { data: { message: translate('invalid_recipient_code') } },
      });
      handleRequestError(error);
    }
  },

  async completeDeliveryToAddressByDriver(
    context: ActionContext<DriverState, RootState>,
    { recipient_code, translate },
  ): Promise<any> {
    try {
      context.commit('STE_DRIVER_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.completeDeliveryToAddressByDriver(),
        {
          recipient_code,
        },
      );
      if (response.status === 200) {
        context.commit('STE_DRIVER_BUTTON_LOADING', false);
        handleRequestSuccess(translate('shipment_has_been_delivered'));
        return response.data;
      }
    } catch (error) {
      context.commit('STE_DRIVER_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },

  async markUdropAsDelivered(
    context: ActionContext<DriverState, RootState>,
    { order_id, translate },
  ): Promise<any> {
    try {
      context.commit('STE_DRIVER_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.markUdropAsDelivered(),
        {
          order_id,
        },
      );
      if (response.status === 200) {
        context.commit('STE_DRIVER_BUTTON_LOADING', false);
        handleRequestSuccess(translate('udrop_shipment_marked_as_delivered'));
        return response.data;
      }
    } catch (error) {
      context.commit('STE_DRIVER_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },
  
  async getDriverSettings(context: ActionContext<DriverState, RootState>): Promise<any> {
    try {
      const driverId = context.rootState.user.driver_data.id;
      const response: AxiosResponse = await apiService.get(apiEndpoint.getDriverSettings(driverId));
      if (response.status === 200) {
        context.commit('SET_DRIVER_SETTINGS', response.data.data);
      }
    } catch (error) {
      handleRequestError(error);
    }
  },

  async getDriverUnpaidAmount(context: ActionContext<DriverState, RootState>): Promise<any> {
    try {
      const driverId = context.rootState.user.driver_data.id;
      const response: AxiosResponse = await apiService.get(apiEndpoint.getDriverUnpaidAmount(driverId));
      if (response.status === 200) {
        return response.data;
      }
    } catch (error) {
      handleRequestError(error);
      return { unpaid_amount: '0.00', unpaid_orders_count: 0 };
    }
  },

  async saveDriverSettings(
    context: ActionContext<DriverState, RootState>,
    { settings, translate },
  ): Promise<any> {
    try {
      context.commit('STE_DRIVER_BUTTON_LOADING', true);
      const driverID = context.rootState.user.driver_data.id;
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.saveDriverSettings(driverID),
        settings,
      );
      if (response.status === 200) {
        context.commit('STE_DRIVER_BUTTON_LOADING', false);
        context.commit('SET_DRIVER_SETTINGS', settings);
        handleRequestSuccess(translate('settings_saved'));
      }
    } catch (error) {
      context.commit('STE_DRIVER_BUTTON_LOADING', false);
      handleRequestError(error);
    }
  },

  async getCities(context: ActionContext<DriverState, RootState>, { showAll }): Promise<void> {
    try {
      await apiService.get(apiEndpoint.getAllCities() + `?showAll=${showAll}`).then((response) => {
        if (response.status === 200) {
          context.commit('SET_CITIES', response.data);
        }
      });
    } catch (error) {
      handleRequestError(error);
    }
  },

  setPickupCities({ commit }, cities) {
    commit('SET_PICKUP_CITIES', cities);
  },
  setDeliveryCities({ commit }, cities) {
    commit('SET_DELIVERY_CITIES', cities);
  },
  resetCitiesFilter({ commit }) {
    commit('RESET_CITIES_FILTER');
  },

  async getDriverAdvertisements(
    context: ActionContext<DriverState, RootState>,
    filters: any = {}
  ): Promise<any> {
    try {
      // Build query params
      const params = new URLSearchParams();
      if (filters.pickupCity) params.append('pickupCity', filters.pickupCity);
      if (filters.deliveryCity) params.append('deliveryCity', filters.deliveryCity);
      if (filters.pickupType) params.append('pickupType', filters.pickupType);
      if (filters.deliveryType) params.append('deliveryType', filters.deliveryType);
      
      const url = params.toString() ? `${apiEndpoint.getDriverAdvertisements()}?${params.toString()}` : apiEndpoint.getDriverAdvertisements();
      const response: AxiosResponse = await apiService.get(url);
      
      if (response.status === 200) {
        console.log('Driver advertisements received:', response.data.data);
        context.commit('SET_ORDERS', response.data.data);
        return response.data.data;
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
};
