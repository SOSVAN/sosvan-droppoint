import { GetterTree } from "vuex";
import { DeliveryTypesState } from "./types";
import { RootState } from "../types";

export const getters: GetterTree<DeliveryTypesState, RootState> = {
   getAllDeliveryTypes: (state: DeliveryTypesState) => state.deliveryTypes
}