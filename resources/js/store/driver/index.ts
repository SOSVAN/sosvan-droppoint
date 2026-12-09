import { Module } from "vuex";
import { RootState } from "../types";
import { City, DriverState } from "./types";
import { getters } from "./getters";
import { mutations } from "./mutations";
import { actions } from "./actions";

const state: DriverState = {
    orders: [],
    driverOrders: [],
    driverSettings: [],
    cities: [],
    pickupCities: [],
    deliveryCities: [],
    recipient_code: '',
    meta: null,
    links: null,
    loading: false,
    currentPage: 1,
    driverOrdersFilter: {},
    driverButtonLoading: false,
}

export const driver: Module<DriverState, RootState> = {
    state,
    getters,
    mutations,
    actions
}
