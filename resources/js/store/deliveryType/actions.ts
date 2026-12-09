import { ActionContext, ActionTree } from 'vuex';
import { DeliveryTypesState } from './types';
import { RootState } from '../types';
import apiService from '../../services/apiService';
import { apiEndpoint } from '../../constants/api';
import { handleRequestError } from '../../helpers/handleRequest';
import { AxiosResponse } from 'axios';

export const actions: ActionTree<DeliveryTypesState, RootState> = {

  async getDeliveryTypes(context: ActionContext<DeliveryTypesState, RootState>): Promise<any> {
    try {
      const response: AxiosResponse = await apiService.get(apiEndpoint.getDeliveryTypes());
      if (response.status === 200) {
        context.commit('GET_DELIVERY_TYPES', response.data.data);
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
};
