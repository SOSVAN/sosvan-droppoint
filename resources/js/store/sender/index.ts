import { Module } from 'vuex';
import { SenderState } from './types';
import { RootState } from '../types';
import { actions } from './actions';
import { getters } from './getters';
import { mutations } from './mutations';

const state: SenderState = {
  orders: [],
  createdOrders: [],
  deliveryType: '',
  newOrder: [],
  meta: null,
  links: null,
  loading: false,
  currentPage: 1,
  senderOrdersFilter: {},
  senderButtonLoading: false
};

export const sender: Module<SenderState, RootState> = {
  state,
  actions,
  getters,
  mutations,
};
