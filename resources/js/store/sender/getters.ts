import { GetterTree } from 'vuex';
import { SenderState } from './types';
import { RootState } from '../types';

export const getters: GetterTree<SenderState, RootState> = {
  getDeliveryType: (state: SenderState) => state.deliveryType,
  getSenderOrderData: (state: SenderState) => state.newOrder,
  getAllSenderOrders: (state: SenderState) => state.orders,
  getSenderMeta: (state: SenderState) => state.meta,
  getSenderLinks: (state: SenderState) => state.links,
  isSenderOrdersLoading: (state: SenderState) => state.loading,
  getSenderCurrentPage: (state: SenderState) => state.currentPage,
  getSenderOrdersFilter: (state: SenderState) => state.senderOrdersFilter,
  getOrdersByOrderId: (state: SenderState) => state.createdOrders,
  isSenderButtonLoading: (state: SenderState) => state.senderButtonLoading,
};
