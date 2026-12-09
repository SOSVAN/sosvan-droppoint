import Vuex, { ActionContext, StoreOptions } from 'vuex';
import { RootState } from './types';
import { user } from './user';
import VuexPersistence from 'vuex-persist';
import { admin } from './admin';
import { sender } from './sender';
import { driver } from './driver';
import { dropPoint } from './dropPoint';
import { filter } from './ordersFilter';
import { deliveryType } from './deliveryType';
import { UserState } from './user/types';
import { AxiosResponse } from 'axios';
import apiService from '../services/apiService';
import { apiEndpoint } from '../constants/api';
import { handleRequestError } from '../helpers/handleRequest';

const vuexLocal = new VuexPersistence<RootState>({
  storage: window.localStorage,
});

const defaultState = () => {
  return {
    is_authorized: false,
    token: '',
    locale: 'lt',
    translations: {},
    user: {
      driver_data: null,
      dropPoint: null,
      business_data: null,
      roles: [] as string[],
      id: null,
      name: null,
      surname: null,
      email: null,
      phone: null,
      user_type: null,
      sender_id: null,
      image: null,
      expire_at: null,
    },
    sender: {
      orders: [],
      currentPage: 1,
      deliveryType: '',
      orderData: [],
      createdOrdersById: [],
      senderButtonLoading: false,
    },
    driver: {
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
      driverButtonLoading: false,
      stats: {
        driver_pickup_count: 0,
        driver_deliver_count: 0
      },
      dropPoints: [],
    },
    dropPoint: {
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
    },
    isMobile: false,
  };
};

const state = defaultState();

const store: StoreOptions<RootState> = {
  mutations: {
    SET_USER_AUTH(state: RootState, data: boolean) {
      state.is_authorized = data;
    },
    SET_TRANSLATIONS(state: RootState, data: object) {
      state.translations = data;
    },
    SET_LOCALE(state: RootState, data: string) {
      state.locale = data;
    },
    SET_TOKEN(state: RootState, data: string) {
      state.token = data;
    },
    CLEAR_ROOT_STATE(state: RootState) {
      const defaultLocale = state.locale;
      Object.assign(state, defaultState());
      state.locale = defaultLocale;
    },
    SET_IS_MOBILE(state: RootState, data: boolean) {
      state.isMobile = data;
    },
  },
  actions: {
    async getTranslations(context: ActionContext<RootState, RootState>) {
      await fetch('/api/translations/')
        .then((payload) => payload.json())
        .then((payload) => {
          context.commit('SET_TRANSLATIONS', payload.data.frontend);
        });
    },
    changeLocale(context: ActionContext<RootState, RootState>, locale: string) {
      context.commit('SET_LOCALE', locale);
    },
    async checkAuth(context: ActionContext<RootState, RootState>, token) {
      try {
        const response = await fetch('/api/check-token', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            authorization: `Bearer ${token}`,
          },
        });
        
        if (response.ok) {
          const res = await response.json();
          context.commit('SET_USER_AUTH', response.ok);
          if (res.token) {
            context.commit('SET_TOKEN', res.token);
          }
          if (res.data) {
            context.commit('SET_USER', res.data);
          }
          return res;
        } else {
          context.commit('SET_TOKEN', null);
          context.commit('SET_USER_AUTH', null);
          return null;
        }
      } catch (err) {
        console.log(err);
        context.commit('SET_TOKEN', null);
        context.commit('SET_USER_AUTH', null);
        return null;
      }
    },
    async clearRootUser(context: ActionContext<RootState, RootState>) {
      await context.commit('CLEAR_ROOT_STATE');
      // Force full page refresh to clear all cached state
      window.location.reload();
    },
    setIsMobile(context: ActionContext<RootState, RootState>, value: boolean) {
      context.commit('SET_IS_MOBILE', value);
    },
  },
  getters: {
    getIsGuestUser: (state: RootState) => !state.is_authorized,
    getLocale: (state: RootState) => state.locale,
    getIsMobileDevice: (state: RootState) => state.isMobile,
    getUser: (state: RootState) => state.user,
  },
  modules: {
    user,
    admin,
    sender,
    driver,
    dropPoint,
    filter,
    deliveryType,
  },
  plugins: [vuexLocal.plugin],
};

export default new Vuex.Store<RootState>(store);
