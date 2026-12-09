import { GetterTree } from 'vuex';
import { RootState } from '../types';
import { DropPointState } from './types';

export const getters: GetterTree<DropPointState, RootState> = {
  getAllCities: (state: DropPointState) => state.cities,
  getPickupDroppointsByCity: (state: DropPointState) => state.pickupDropPoints,
  getDeliveryDroppointsByCity: (state: DropPointState) => state.deliveryDropPoints,
  getUdropDroppointsByCity: (state: DropPointState) => state.udropDropPoints,
  isDroppointButtonLoading: (state: DropPointState) => state.dropPointButtonLoading,
  getStats: (state: DropPointState) => state.stats,
  getAllDropPoints(state) {
    return state.dropPoints;
  },
  // Get cities that have UDrop drop points
  getCitiesWithUdrop: (state: DropPointState) => {
    const allCities = state.cities || [];
    const udropDropPoints = state.allUdropDropPoints || [];
    
    // Get unique city IDs that have UDrop drop points
    const citiesWithUdrop = [...new Set(udropDropPoints.map(dp => dp.city))];
    
    // Return cities that have UDrop drop points
    return allCities.filter(city => citiesWithUdrop.includes(city.id));
  },
  // Get cities that have regular drop points
  getCitiesWithDropPoints: (state: DropPointState) => {
    const allCities = state.cities || [];
    const deliveryDropPoints = state.allDeliveryDropPoints || [];
    
    // Get unique city IDs that have regular drop points
    const citiesWithDropPoints = [...new Set(deliveryDropPoints.map(dp => dp.city))];
    
    // Return cities that have regular drop points
    return allCities.filter(city => citiesWithDropPoints.includes(city.id));
  }
};
