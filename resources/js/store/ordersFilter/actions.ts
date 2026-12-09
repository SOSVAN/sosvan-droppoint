import { ActionContext, ActionTree } from 'vuex';
import { FilterState, OrderStatus, FilterDeliveryType } from './types';
import { RootState } from '../types';

export const actions: ActionTree<FilterState, RootState> = {
  async setFromDate(context: ActionContext<FilterState, RootState>, date: string): Promise<void> {
    context.commit('SET_FROM_DATE', date);
  },

  async setToDate(context: ActionContext<FilterState, RootState>, date: string): Promise<void> {
    context.commit('SET_TO_DATE', date);
  },
  async setDeliveryType(
    context: ActionContext<FilterState, RootState>,
    deliveryTypesfilter: FilterDeliveryType[],
  ): Promise<void> {
    context.commit('SET_DELIVERY_TYPE', deliveryTypesfilter);
  },
  async setStatuses(
    context: ActionContext<FilterState, RootState>,
    statuses: OrderStatus[],
  ): Promise<void> {
    context.commit('SET_STATUSES', statuses);
  },

  async resetFilter(context: ActionContext<FilterState, RootState>): Promise<void> {
    context.commit('RESET_FILTER');
  },
  setOrdersDropdownId(context: ActionContext<FilterState, RootState>, data) {
    context.commit('SET_ORDERS_DROPDOWN_ID', data);
  },
};
