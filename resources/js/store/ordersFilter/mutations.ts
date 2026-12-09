import { MutationTree } from 'vuex';
import { FilterDeliveryType, FilterState } from './types';

export const mutations: MutationTree<FilterState> = {
  SET_FROM_DATE(state, date) {
    state.fromDate = date;
  },
  SET_TO_DATE(state, date) {
    state.toDate = date;
  },
  SET_STATUSES(state, statuses) {
    state.ordersStatuses = statuses;
  },
  SET_DELIVERY_TYPE(state, deliveryTypes) {
    state.filterDeliveryTypes = Array.isArray(deliveryTypes) ? deliveryTypes : [];
  },
  RESET_FILTER(state) {
    state.fromDate = null;
    state.toDate = null;
    if (Array.isArray(state.filterDeliveryTypes)) {
      state.filterDeliveryTypes.forEach((filterDeliveryType) => {
        filterDeliveryType.isChecked = false;
      });
    }
    if (Array.isArray(state.ordersStatuses)) {
      state.ordersStatuses.forEach((orderStatus) => {
        orderStatus.isChecked = false;
      });
    }
    if (Array.isArray(state.adminOrderStatuses)) {
      state.adminOrderStatuses.forEach((orderStatus) => {
        orderStatus.isChecked = false;
      });
    }
  },
  SET_ORDERS_DROPDOWN_ID(state, data: number) {
    state.ordersDropdownId = data;
  },
};
