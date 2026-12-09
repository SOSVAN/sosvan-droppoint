import { GetterTree } from 'vuex';
import { AdminState } from './types';
import { RootState } from '../types';

export const getters: GetterTree<AdminState, RootState> = {
  receiveAllOrders: (state: AdminState) => state.orders,
  getMeta: (state: AdminState) => state.meta,
  getLinks: (state: AdminState) => state.links,
  getCurrentPage: (state: AdminState) => state.currentPage,
  getOrdersFilter: (state: AdminState) => state.ordersFilter,
  getAllAvailableDrivers: (state: AdminState) => state.availableDrivers,
  isOrdersLoading: (state: AdminState) => state.loading,
  isAdminButtonLoading: (state: AdminState) => state.adminButtonLoading,
};
