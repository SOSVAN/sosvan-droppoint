import { Module } from 'vuex';
import { FilterState } from './types';
import { RootState } from '../types';
import { actions } from './actions';
import { getters } from './getters';
import { mutations } from './mutations';

const state: FilterState = {
  fromDate: null,
  toDate: null,
  filterDeliveryTypes: [
    { type: 'drop_point', text: 'from_drop_point_to_drop_point', isChecked: false },
    { type: 'address', text: 'from_drop_point_to_address', isChecked: false },
  ],
  ordersStatuses: [
    { status: 'PENDING', text: 'Pending', isChecked: false, isDriver: false },
    { status: 'READY', text: 'Ready', isChecked: false, isDriver: false },
    { status: 'RESERVED', text: 'Reserved', isChecked: false, isDriver: true },
    { status: 'IN_TRANSIT', text: 'In transit', isChecked: false, isDriver: true },
    { status: 'DELIVERED', text: 'Delivered', isChecked: false, isDriver: true },
    { status: 'COLLECTED', text: 'Collected', isChecked: false, isDriver: false },
    { status: 'UNPAYED', text: 'Unpayed', isChecked: false, isDriver: false },
  ],
  adminOrderStatuses: [
    // { status: 'REGISTERED', text: 'registered', isChecked: false },
    // { status: 'DROP_POINT', text: 'drop_point', isChecked: false },
    // { status: 'RESERVED', text: 'reserved', isChecked: false },
    // { status: 'IN_PROGRESS', text: 'in_progress', isChecked: false },
    // { status: 'DELIVERED', text: 'delivered', isChecked: false },
    // { status: 'PAY', text: 'pay', isChecked: false },
    // { status: 'COMPLETED', text: 'completed', isChecked: false },
    // { status: 'UNPAYED', text: 'pay', isChecked: false },
    ////////////////////////////////////////////////////////////////////
    { status: 'PENDING', text: 'pending', isChecked: false },
    { status: 'READY', text: 'ready', isChecked: false },
    { status: 'RESERVED', text: 'reserved', isChecked: false },
    { status: 'IN_TRANSIT', text: 'in_transit', isChecked: false },
    { status: 'DELIVERED', text: 'delivered', isChecked: false },
    { status: 'COLLECTED', text: 'collected', isChecked: false },
  ],
  ordersDropdownId: null,
};
export const filter: Module<FilterState, RootState> = {
  state,
  actions,
  getters,
  mutations,
};
