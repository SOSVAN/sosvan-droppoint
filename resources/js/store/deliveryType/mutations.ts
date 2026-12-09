import { MutationTree } from 'vuex';
import { DeliveryTypesState} from './types';

export const mutations: MutationTree<DeliveryTypesState> = {

  GET_DELIVERY_TYPES(state, deliveryTypes) {
    state.deliveryTypes = deliveryTypes;
  },
};
