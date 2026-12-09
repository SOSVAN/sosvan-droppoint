import { Module } from "vuex";
import { RootState } from "../types";
import { DeliveryTypesState } from "./types";
import { getters } from "./getters";
import { mutations } from "./mutations";
import { actions } from "./actions";

const state: DeliveryTypesState = {
    deliveryTypes: [],
}

export const deliveryType: Module<DeliveryTypesState, RootState> = {
    state,
    getters,
    mutations,
    actions
}