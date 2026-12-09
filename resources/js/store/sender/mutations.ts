import { MutationTree } from 'vuex';
import {
  SenderOrdersFilter,
  SenderState,
  UpdatePhonePayload,
  UpdatePackageInfo,
  UpdateFragile,
} from './types';
import { DeliveryTypes } from './types';
import { droppointForm, addressForm } from '../../constants/orderForms';
import apiService from 'resources/js/services/apiService';

export const mutations: MutationTree<SenderState> = {
  SET_SENDER_ORDERS(state, payload) {
    state.orders = payload;
  },
  SET_SENDER_MOBILE_ORDERS(state: SenderState, payload) {
    const newOrders = payload.filter(
      (newOrder) => !state.orders.some((existingOrder) => existingOrder.id === newOrder.id),
    );
    state.orders.push(...newOrders);
    state.orders = state.orders.sort((a, b) => b.id - a.id);
  },
  SET_ORDERS_FILTER(state: SenderState, data: SenderOrdersFilter) {
    state.senderOrdersFilter = data;
  },
  RESET_ORDERS_FILTER(state: SenderState) {
    state.senderOrdersFilter = {};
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
  SET_SENDER_CURRENT_PAGE(state: SenderState, page: number) {
    state.currentPage = page;
  },
  CLEAR_SENDER_MOBILE_ORDERS(state: SenderState) {
    state.orders = [];
  },
  // CREATE NEW ORDER
  SET_DELIVERY_TYPE(state: SenderState, type: string) {
    state.deliveryType = type;
  },
  ADD_ADDITIONAL_SHIPMENT(state: SenderState) {
    const { deliveryType } = state;
    switch (deliveryType) {
      case DeliveryTypes.ADDRESS:
        state.newOrder.push({ ...addressForm, delivery_type: DeliveryTypes.ADDRESS });
        break;
      case DeliveryTypes.DROP_POINT:
        state.newOrder.push({ ...droppointForm, delivery_type: DeliveryTypes.DROP_POINT });
        break;
      default:
        state.newOrder.push({ ...droppointForm, delivery_type: DeliveryTypes.DROP_POINT });
    }
  },
  DELETE_ADDITIONAL_SHIPMENT(state: SenderState, order: number) {
    const { newOrder } = state;
    newOrder.splice(order, 1);
  },
  RESET_ORDER_DATA(state: SenderState) {
    state.newOrder = [];
  },
  UPDATE_SENDER_PHONE(state: SenderState, data: UpdatePhonePayload) {
    state.newOrder[data.index].sender_phone = data.value;
  },
  UPDATE_RECIPIENT_PHONE(state: SenderState, data: UpdatePhonePayload) {
    state.newOrder[data.index].recipient_phone = data.value;
  },
  UPDATE_SHIPMENT_WEIGHT(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].order_weight = data.value;
  },
  UPDATE_SHIPMENT_LENGTH(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].length = data.value;
  },
  UPDATE_SHIPMENT_WIDTH(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].width = data.value;
  },
  UPDATE_SHIPMENT_HEIGHT(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].height = data.value;
  },
  UPDATE_SHIPMENT_WORTH(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].item_price = data.value;
  },
  UPDATE_DROPPOINT_TYPE(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].droppoint_type = data.value;
  },
  UPDATE_UDROP_SIZE(state: SenderState, data: UpdatePackageInfo) {
    console.log('UPDATE_UDROP_SIZE mutation called with data:', data);
    state.newOrder[data.index].udrop_size = data.value;
    console.log('Updated state.newOrder[', data.index, '].udrop_size to:', state.newOrder[data.index].udrop_size);
  },
  UPDATE_PRICE(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].price = data.value;
  },
  UPDATE_DELIVERY_DROPPOINTS(state: SenderState, data: { index: number; droppoints: any[] }) {
    state.newOrder[data.index].deliveryDroppoints = data.droppoints;
  },
  UPDATE_SHIPMENT_DESCRIPTION(state: SenderState, data: UpdatePackageInfo) {
    state.newOrder[data.index].order_description = data.value;
  },
  UPDATE_SHIPMENT_FRAGILE(state: SenderState, data: UpdateFragile) {
    state.newOrder[data.index].fragile = data.value;
  },
  SET_NEW_ORDERS_BY_ID(state: SenderState, payload) {
    state.createdOrders = payload;
  },
  RESET_NEW_ORDERS_BY_ID(state: SenderState) {
    state.createdOrders = [];
  },
  SET_SENDER_BUTTON_LOADING(state: SenderState, loading) {
    state.senderButtonLoading = loading;
  }
};
