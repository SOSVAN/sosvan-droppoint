import { MutationTree } from 'vuex';
import { AdminState, Order, OrdersFilter } from './types';

export const mutations: MutationTree<AdminState> = {
  SET_ORDERS(state: AdminState, data: Order[]) {
    state.orders = data;
  },
  SET_MOBILE_ORDERS(state: AdminState, data: Order[]) {
    state.orders = [...state.orders, ...data];
  },
  CLEAR_MOBILE_ORDERS(state: AdminState) {
    state.orders = [];
  },
  SET_ORDERS_FILTER(state: AdminState, data: OrdersFilter) {
    state.ordersFilter = data;
  },
  RESET_ORDERS_FILTER(state: AdminState) {
    state.ordersFilter = {};
  },
  SET_AVAILABLE_DRIVERS(state: AdminState, data: []) {
    state.availableDrivers = data;
  },
  SET_ORDER_UPDATE_DATA(state: AdminState, data: any) {
    const { orders } = state;
    const order = orders.find((item) => item.id === data.id);
    order.status = data.status;
    order.pickup_city.name = data.pickupCity;
    order.delivery_city.name = data.deliveryCity;
    order.pickup.address = data.pickupAddress;
    if (order.delivery_type.name === 'drop_point') {
      order.drop_off.address = data.dropOffAddress;
    }
    if (order.delivery_type.name === 'address') {
      order.drop_off = data.drop_off_address;
    }
  },
  SET_ORDER_STATUS(state: AdminState, data: { id: number; value: string }) {
    const { orders } = state;
    const order = orders.find((item) => item.id === data.id);
    order.status = data.value;
  },
  SET_META(state: AdminState, meta) {
    state.meta = meta;
  },
  SET_LINKS(state: AdminState, links) {
    state.links = links;
  },
  SET_CURRENT_PAGE(state: AdminState, page: number) {
    state.currentPage = page;
  },
  SET_LOADING(state: AdminState, loading) {
    state.loading = loading;
  },
  SET_ERROR(state: AdminState, error) {
    state.error = error;
  },
  SET_ADMIN_BUTTON_LOADING(state: AdminState, loading) {
    state.adminButtonLoading = loading;
  }
};
