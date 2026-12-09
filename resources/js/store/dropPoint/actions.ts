import { ActionContext, ActionPayload, ActionTree } from 'vuex';
import { DropPointState, DroppointsData, DroppointsDropdownData } from './types';
import { RootState } from '../types';
import apiService from '../../services/apiService';
import { apiEndpoint } from '../../constants/api';
import { handleRequestError, handleRequestSuccess } from '../../helpers/handleRequest';
import { AxiosResponse } from 'axios';

export const actions: ActionTree<DropPointState, RootState> = {
  async getCities(context: ActionContext<DropPointState, RootState>, { showAll }): Promise<void> {
    try {
      await apiService.get(apiEndpoint.getAllCities() + `?showAll=${showAll}`).then((response) => {
        if (response.status === 200) {
          context.commit('SET_CITIES', response.data);
        }
      });
    } catch (error) {
      handleRequestError(error);
    }
  },
  async getStats(context: ActionContext<DropPointState, RootState>, data) {
      console.log(`Load`)
      const response = await apiService.get(apiEndpoint.getStats());
      console.log(response);
      context.commit('SET_STATS', response.data);
  },
  async dropPointRegister(
    context: ActionContext<DropPointState, RootState>,
    { payload, translate },
  ): Promise<void> {
    try {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', true);
      await apiService.post(apiEndpoint.register(), payload).then((response) => {
        if (response.status === 200) {
          context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
          handleRequestSuccess(translate('successful_registration_verify_email'));
        }
      });
    } catch (error) {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
      if (error.response?.data?.errors?.phone) {
        handleRequestError({ response: { data: { message: translate('phone_already_taken') } } });
      } else if (error.response?.data?.errors?.email) {
        handleRequestError({ response: { data: { message: translate('email_already_taken') } } });
      } else {
        handleRequestError(error);
      }
      throw error;
    }
  },
  //DropPointPanel: receiver sender order
  async receiveSenderOrder(
    context: ActionContext<DropPointState, RootState>,
    { payload, translate },
  ): Promise<void> {
    try {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.receiveSenderOrder(),
        payload,
      );
      if (response.status === 200) {
        context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
        handleRequestSuccess(translate('sender_shipment_accepted'));
      }
    } catch (error) {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
      if (error.response?.data?.errors?.shipment_code) {
        handleRequestError({ response: { data: { message: translate('invalid_shipment_code') } } });
      } else {
        handleRequestError(error);
      }
      throw error;
    }
  },
  //Get driver reserved orders
  async getDriverPickupShipments(
    context: ActionContext<DropPointState, RootState>,
    { payload, translate },
  ): Promise<void> {
    try {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', true);
      const response = await apiService.post(apiEndpoint.getDriverPickupShipments(), payload);

      if (response.status === 200) {
        context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
        let shipment_codes: string[] = [];

        response.data.data.forEach((element) => {
          shipment_codes.push(element.shipment_code);
        });

        context.commit('SET_DRIVER_PICKUP_SHIPMENTS', shipment_codes);
      }
    } catch (error) {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
      if (error.response?.data?.errors?.driver_code) {
        handleRequestError({ response: { data: { message: translate('invalid_driver_code') } } });
      } else {
        handleRequestError(error);
      }
      throw error;
    }
  },
  //deliver shipment from drop point to drop point
  //done
  async deliverShipments(
    context: ActionContext<DropPointState, RootState>,
    { payload, translate },
  ): Promise<void> {
    try {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.deliverShipments(),
        payload,
      );
      console.log(response.data);

      if (response.status === 200 && response.data.status === true) {
        context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
        handleRequestSuccess(translate('shipment_delivery_to_drop_point_confirmed'));
      } else{
        context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
        handleRequestError({ response: { data: { message: response.data.message } } });
        throw new Error(response.data.message);
      }
    } catch (error) {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
      // handleRequestError({ response: { data: { message: translate('invalid_shipment_code') } } });
      throw error;
    }
  },
  // complte order
  async completePickup(
    context: ActionContext<DropPointState, RootState>,
    { payload, translate },
  ) {
    try {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(apiEndpoint.completePickup(), payload);
      if (response.status === 200 && response.data.status === true) {
        context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
        handleRequestSuccess(translate('recipient_code_accepted'));
        return response;
      } else {
        context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
        handleRequestError({ response: { data: { message: response.data.message } } });
        throw new Error(response.data.message);
      }
    } catch (error) {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', false);


      if (error.response?.data?.errors?.recipient_code) {
        handleRequestError({
          response: { data: { message: translate('invalid_recipient_code') } },
        });
      } else {
        // handleRequestError(error);
      }
      throw error;
    }
  },
  //update orders statuses when driver recive orders
  //Done
  async updateDriverPickupShipments(
    context: ActionContext<DropPointState, RootState>,
    payload: { data: any; translate: Function },
  ): Promise<void> {
    try {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', true);
      const response: AxiosResponse = await apiService.post(
        apiEndpoint.updateDriverPickupShipments(),
        payload.data,
      );
      if (response.status === 200) {
        context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
        handleRequestSuccess(payload.translate('shipments_transferred_successfully_to_carrier'));
      }
    } catch (error) {
      context.commit('SET_DROP_POINT_BUTTON_LOADING', false);
      handleRequestError({
        response: { data: { message: payload.translate('something_is_wrong') } },
      });
      throw error;
    }
  },
  async fetchDroppointsByCity(
    context: ActionContext<DropPointState, RootState>,
    payload: { cityId: number; type: string },
  ): Promise<void> {
    try {
      let data: DroppointsDropdownData[] = [];
      
      // For pickup, only show drop_point type
      // For drop_off, show both drop_point and udrop types (no filter)
      let dropPointType = null;
      if (payload.type === 'pickup') {
        dropPointType = 'drop_point';
      }
      // For drop_off, we don't set dropPointType, so it remains null and fetches all types
      
      console.log('Fetching drop points:', {
        cityId: payload.cityId,
        type: payload.type,
        dropPointType: dropPointType,
        url: apiEndpoint.getDroppointsByCity(payload.cityId, dropPointType)
      });
      
      const response = await apiService.post(apiEndpoint.getDroppointsByCity(payload.cityId, dropPointType));
      if (response.status === 200) {
        response.data.data.map((item: DroppointsData) => {
          data.push({
            id: item.id,
            name: item.address,
            type: item.type,
            coordinates: item.coordinates,
            work_hours: item.work_hours,
            user_name: item.user_name,
            user_phone: item.user_phone,
            city_name: item.city_name,
            accepted_shipment_types: item.accepted_shipment_types,
            photo: item.photo,
            city: item.city_id, // Add city field for filtering
          });
        });
        if (payload.type === 'pickup') {
          context.commit('SET_PICKUP_DROPPOINTS_BY_CITY', data);
        }
        if (payload.type === 'drop_off') {
          context.commit('SET_DELIVERY_DROPPOINTS_BY_CITY', data);
        }
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  async fetchUdropDroppointsByCity(
    context: ActionContext<DropPointState, RootState>,
    payload: { cityId: number },
  ): Promise<void> {
    try {
      let data: DroppointsDropdownData[] = [];
      
      console.log('Fetching udrop points:', {
        cityId: payload.cityId,
        url: apiEndpoint.getDroppointsByCity(payload.cityId, 'udrop')
      });
      
      const response = await apiService.post(apiEndpoint.getDroppointsByCity(payload.cityId, 'udrop'));
      if (response.status === 200) {
        response.data.data.map((item: DroppointsData) => {
          data.push({
            id: item.id,
            name: item.address,
            type: item.type,
            coordinates: item.coordinates,
            work_hours: item.work_hours,
            user_name: item.user_name,
            user_phone: item.user_phone,
            city_name: item.city_name,
            accepted_shipment_types: item.accepted_shipment_types,
            photo: item.photo,
            city: item.city_id, // Add city field for filtering
          });
        });
        context.commit('SET_UDROP_DROPPOINTS_BY_CITY', data);
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  async fetchAllUdropDroppoints(
    context: ActionContext<DropPointState, RootState>,
  ): Promise<void> {
    try {
      let data: DroppointsDropdownData[] = [];
      
      console.log('Fetching all udrop points');
      
      // Get all cities first
      const cities = context.getters.getAllCities || [];
      
      // Fetch udrop points for each city
      for (const city of cities) {
        try {
          const response = await apiService.post(apiEndpoint.getDroppointsByCity(city.id, 'udrop'));
          if (response.status === 200) {
            response.data.data.map((item: DroppointsData) => {
              data.push({
                id: item.id,
                name: item.address,
                type: item.type,
                coordinates: item.coordinates,
                work_hours: item.work_hours,
                user_name: item.user_name,
                user_phone: item.user_phone,
                city_name: item.city_name,
                accepted_shipment_types: item.accepted_shipment_types,
                photo: item.photo,
                city: item.city_id, // Add city field for filtering
              });
            });
          }
        } catch (error) {
          console.warn(`Failed to fetch udrop points for city ${city.name}:`, error);
        }
      }
      
      context.commit('SET_ALL_UDROP_DROPPOINTS', data);
      console.log('All udrop points loaded:', data.length);
    } catch (error) {
      handleRequestError(error);
    }
  },
  async fetchAllDeliveryDropPoints(context: ActionContext<DropPointState, RootState>): Promise<void> {
    try {
      let data: DroppointsDropdownData[] = [];
      
      console.log('Fetching all delivery drop points');
      
      // Get all cities first
      const cities = context.getters.getAllCities || [];
      
      // Fetch delivery drop points for each city
      for (const city of cities) {
        try {
          const response = await apiService.post(apiEndpoint.getDroppointsByCity(city.id, 'drop_point'));
          if (response.status === 200) {
            response.data.data.map((item: DroppointsData) => {
              data.push({
                id: item.id,
                name: item.address,
                type: item.type,
                coordinates: item.coordinates,
                work_hours: item.work_hours,
                user_name: item.user_name,
                user_phone: item.user_phone,
                city_name: item.city_name,
                accepted_shipment_types: item.accepted_shipment_types,
                photo: item.photo,
                city: item.city_id, // Add city field for filtering
              });
            });
          }
        } catch (error) {
          console.warn(`Failed to fetch delivery drop points for city ${city.name}:`, error);
        }
      }
      
      context.commit('SET_ALL_DELIVERY_DROPPOINTS', data);
      console.log('All delivery drop points loaded:', data.length);
    } catch (error) {
      handleRequestError(error);
    }
  },
  async fetchAllDropPoints(context: ActionContext<DropPointState, RootState>): Promise<void> {
    try {
      console.log('Fetching drop points from API');
      const response = await apiService.get('/admin/drop-points');
      console.log('API response:', response);
      if (response.status === 200) {
        context.commit('SET_ALL_DROP_POINTS', response.data);
        console.log('Drop points set in store:', response.data);
      }
    } catch (error) {
      console.error('Error fetching drop points:', error);
      handleRequestError(error);
    }
  },
  async updateDropPointStatus(
    context: ActionContext<DropPointState, RootState>,
    payload: { id: number; is_active: boolean; translate: Function },
  ): Promise<void> {
    try {
      const response = await apiService.post(`/admin/drop-points/${payload.id}/update-status`, {
        is_active: payload.is_active ? 1 : 0,
      });
      if (response.status === 200) {
        context.commit('UPDATE_DROP_POINT_STATUS', { id: payload.id, is_active: payload.is_active });
        handleRequestSuccess(payload.is_active ? 'Pristatymo punktas įjungtas' : 'Pristatymo punktas išjungtas');
      }
    } catch (error) {
      handleRequestError(error);
    }
  },
  async fetchAllDropPointsByType(context: ActionContext<DropPointState, RootState>): Promise<void> {
    try {
      console.log('Fetching all drop points from regular API');
      
      // Use regular API to get all drop points at once
      const response = await apiService.get('/drop-point/all');
      
      if (response.status === 200) {
        const allDropPoints = response.data.data || [];
        
        console.log('Raw API response:', response.data);
        console.log('Number of drop points:', allDropPoints.length);
        
        // Filter and format drop points by type
        const udropPoints: DroppointsDropdownData[] = [];
        const deliveryPoints: DroppointsDropdownData[] = [];
        
        allDropPoints.forEach((item: any) => {
          console.log('Processing drop point:', item);
          
          const formattedPoint = {
            id: item.id,
            name: item.address,
            type: item.type,
            coordinates: item.coordinates || {
              latitude: '',
              longitude: ''
            },
            work_hours: item.work_hours,
            user_name: item.user_name || '',
            user_phone: item.user_phone || '',
            city_name: item.city_name,
            accepted_shipment_types: item.accepted_shipment_types,
            photo: item.photo,
            city: item.city, // City ID
          };
          
          if (item.type === 'udrop') {
            udropPoints.push(formattedPoint);
          } else if (item.type === 'drop_point') {
            deliveryPoints.push(formattedPoint);
          }
        });
        
        context.commit('SET_ALL_UDROP_DROPPOINTS', udropPoints);
        context.commit('SET_ALL_DELIVERY_DROPPOINTS', deliveryPoints);
        
        console.log('All drop points loaded:', {
          udrop: udropPoints.length,
          delivery: deliveryPoints.length
        });
      }
    } catch (error) {
      console.error('Error fetching all drop points:', error);
      handleRequestError(error);
    }
  },
};
