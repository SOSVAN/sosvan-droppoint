import { GetterTree } from "vuex";
import { DriverState } from "./types";
import { RootState } from "../types";

export const getters: GetterTree<DriverState, RootState> = {
    getOrdersByDriverSettings: (state: DriverState) => state.orders,
    getDriverOrders: (state: DriverState) => state.driverOrders,
    getDriverMeta: (state: DriverState) => state.meta,
    getDriverLinks: (state: DriverState) => state.links,
    isDriverOrdersLoading: (state: DriverState) => state.loading,
    getDriverCurrentPage: (state: DriverState) => state.currentPage,
    getDriverSettings: (state: DriverState) => state.driverSettings,
    getCities: (state: DriverState) => state.cities,
    getPickupCities: (state: DriverState) => state.pickupCities,
    getDeliveryCities: (state: DriverState) => state.deliveryCities,
    getDriverOrdersFilter: (state: DriverState) => state.driverOrdersFilter,
    isDriverButtonLoading: (state: DriverState) => state.driverButtonLoading,
}