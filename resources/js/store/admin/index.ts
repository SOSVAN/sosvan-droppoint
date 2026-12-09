import { Module } from 'vuex';
import { AdminState } from './types';
import { RootState } from '../types';
import { actions } from './actions';
import { getters } from './getters';
import { mutations } from './mutations';

const state: AdminState = {
  orders: [],
  meta: null,
  links: null,
  currentPage: 1,
  loading: false,
  error: null,
  availableDrivers: [],
  ordersFilter: {},
  orderStatus: '',
  adminButtonLoading: false,
};

export const admin: Module<AdminState, RootState> = {
  state,
  actions,
  getters,
  mutations,
};
