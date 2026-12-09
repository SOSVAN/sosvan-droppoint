import { MutationTree } from 'vuex';
import { City, DriverOrdersFilter, DriverState } from './types';

export const mutations: MutationTree<DriverState> = {
  SET_ORDERS(state, orders) {
    state.orders = orders;
  },
  SET_DRIVER_ORDERS(state, payload) {
    state.driverOrders = payload;
  },
  SET_ORDERS_FILTER(state: DriverState, data: DriverOrdersFilter) {
    state.driverOrdersFilter = data;
  },
  RESET_ORDERS_FILTER(state: DriverState) {
    state.driverOrdersFilter = {};
  },
  SET_MOBILE_DRIVER_ORDERS(state, payload) {
    state.driverOrders = [...state.driverOrders, ...payload];
  },
  SET_META(state, meta) {
    state.meta = meta;
  },
  SET_LINKS(state, links) {
    state.links = links;
  },
  SET_LOADING(state, loading) {
    state.loading = loading;
  },
  SET_DRIVER_CURRENT_PAGE(state: DriverState, page: number) {
    state.currentPage = page;
  },
  CLEAR_DRIVER_MOBILE_ORDERS(state: DriverState) {
    state.driverOrders = [];
  },
  SET_ORDER_RESERVED(state, orderId) {
    const orderIndex = state.orders.findIndex(order => order.id === orderId);
    if (orderIndex !== -1) {
      state.orders[orderIndex].status = 'RESERVED';
    }
  },
  SET_ORDER_CANCELLED(state, orderId) {
    const orderIndex = state.orders.findIndex(order => order.id === orderId);
    if (orderIndex !== -1) {
      state.orders[orderIndex].status = 'READY';
    }
  },
  SET_COMPLETE_PICKUP_SHIPMENT (state, recipient_code) {
    state.recipient_code = recipient_code;
  },
  SET_DRIVER_SETTINGS(state, newSettings) {
    state.driverSettings = newSettings;
  },
  SET_CITIES(state, cities) {
    state.cities = cities;
  },
  SET_PICKUP_CITIES(state, cities) {
    state.pickupCities = cities;
  },
  SET_DELIVERY_CITIES(state, cities) {
    state.deliveryCities = cities;
  },
  RESET_CITIES_FILTER(state) {
    state.pickupCities.forEach((city: City) => {
      if (city.isChecked) city.isChecked = false;
    });
    state.deliveryCities.forEach((city: City) => {
      if (city.isChecked) city.isChecked = false;
    });
  },
  STE_DRIVER_BUTTON_LOADING(state: DriverState, loading) {
    state.driverButtonLoading = loading;
  }
  
};
