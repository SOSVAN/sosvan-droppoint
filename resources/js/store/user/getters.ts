import { GetterTree } from 'vuex';
import { RootState } from '../types';
import { UserState } from './types';

export const getters: GetterTree<UserState, RootState> = {
  getUserType: (state: UserState) => state.user_type,
  isUserButtonLoading: (state: UserState) => state.buttonLoading,
};
