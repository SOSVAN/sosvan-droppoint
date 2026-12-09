import { Module } from 'vuex';
import { RootState } from '../types';
import { UserState } from './types';
import { getters } from './getters';
import { mutations } from './mutations';
import { actions } from './actions';

const state: UserState = {
  id: null,
  name: null,
  surname: null,
  email: null,
  user_type: null,
  phone: null,
  roles: [],
  driver_data: null,
  dropPoint: null,
  business_data: null,
  sender_id: null,
  image: null,
  isUnauthorized: false,
  buttonLoading: false,
    expire_at: null
};
export const user: Module<UserState, RootState> = {
  state,
  getters,
  mutations,
  actions,
};
