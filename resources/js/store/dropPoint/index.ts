import { Module } from 'vuex';
import { RootState } from '../types';
import { DropPointState } from './types';
import { getters } from './getters';
import { mutations } from './mutations';
import { actions } from './actions';

const state: DropPointState = {
  name: null,
  surname: null,
  email: null,
  phone: null,
  city: null,
  registration_type: null,
  roles: [],
  cities: [],
  driver_pickup_shipments: [],
  pickupDropPoints: [],
  deliveryDropPoints: [],
  udropDropPoints: [],
  allDeliveryDropPoints: [],
  allUdropDropPoints: [],
  dropPointButtonLoading: false,
  stats: {
    dropoint_pickup_count: 0,
    dropoint_deliver_count: 0
  },
  dropPoints: [],
};
export const dropPoint: Module<DropPointState, RootState> = {
  state,
  getters,
  mutations,
  actions,
};
