import { MutationTree } from 'vuex';
import { DropPointState, DroppointsDropdownData } from './types';

export const mutations: MutationTree<DropPointState> = {
  SET_DROPPOINT(state: DropPointState, data: any) {
    if (data) {
      state.name = data.name || null;
      state.surname = data.surname || null;
      state.email = data.email;
      state.phone = data.phone;
      state.city = data.city;
      state.roles = data.roles;
      state.registration_type = data.registration_type;
    }
  },
  SET_CITIES(state: DropPointState, cities: any) {
    state.cities = cities;
  },
  SET_DRIVER_PICKUP_SHIPMENTS(state: DropPointState, shipments: string[]) {
    state.driver_pickup_shipments = shipments;
  },
  SET_PICKUP_DROPPOINTS_BY_CITY(state: DropPointState, data: DroppointsDropdownData[]) {
    state.pickupDropPoints = data;
  },
  SET_DELIVERY_DROPPOINTS_BY_CITY(state: DropPointState, data: DroppointsDropdownData[]) {
    state.deliveryDropPoints = data;
  },
  SET_UDROP_DROPPOINTS_BY_CITY(state: DropPointState, data: DroppointsDropdownData[]) {
    state.udropDropPoints = data;
  },
  SET_ALL_DELIVERY_DROPPOINTS(state: DropPointState, data: DroppointsDropdownData[]) {
    state.allDeliveryDropPoints = data;
  },
  SET_ALL_UDROP_DROPPOINTS(state: DropPointState, data: DroppointsDropdownData[]) {
    state.allUdropDropPoints = data;
  },
  SET_DROP_POINT_BUTTON_LOADING(state: DropPointState, loading) {
    state.dropPointButtonLoading = loading;
  },
  SET_STATS(state, data) {
    console.log(data);
    state.stats = data;
  },
  SET_ALL_DROP_POINTS(state: DropPointState, data) {
    state.dropPoints = data;
  },
  UPDATE_DROP_POINT_STATUS(state: DropPointState, payload: { id: number; is_active: boolean }) {
    const dropPoint = state.dropPoints.find((dp) => dp.id === payload.id);
    if (dropPoint) {
      dropPoint.is_active = payload.is_active;
    }
  }
};
