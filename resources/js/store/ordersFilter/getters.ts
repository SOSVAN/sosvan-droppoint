import { GetterTree } from 'vuex';
import { FilterState } from './types';
import { RootState } from '../types';

export const getters: GetterTree<FilterState, RootState> = {
  getFilterDeliveryTypes: (state: FilterState) => state.filterDeliveryTypes,
  getOrderStatuses: (state: FilterState) => state.ordersStatuses,
  getAdminOrderStatuses: (state: FilterState) => state.adminOrderStatuses,
  getOrdersDropdownId: (state: FilterState) => state.ordersDropdownId,
  getOrdersDateFromDate: (state: FilterState) => state.fromDate,
  getOrdersDateToDate: (state: FilterState) => state.toDate
};
