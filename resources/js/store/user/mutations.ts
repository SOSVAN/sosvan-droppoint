import { MutationTree } from 'vuex';
import { RootState } from '../types';
import { UserState } from './types';

const normalizeImageValue = (value: unknown): string | null => {
  if (value === null || value === undefined) {
    return null;
  }

  if (Array.isArray(value)) {
    return value.length > 0 ? normalizeImageValue(value[0]) : null;
  }

  if (typeof value === 'string') {
    const trimmed = value.trim();
    if (!trimmed) {
      return null;
    }

    if (trimmed.startsWith('data:image')) {
      return trimmed;
    }

    if (trimmed.startsWith('http') || trimmed.startsWith('/storage/')) {
      return trimmed;
    }

    const unquoted = trimmed.replace(/^"+|"+$/g, '');

    try {
      const parsed = JSON.parse(unquoted);
      return normalizeImageValue(parsed);
    } catch (error) {
      return unquoted;
    }
  }

  if (typeof value === 'object') {
    return null;
  }

  return null;
};

export const mutations: MutationTree<UserState> = {
  SET_USER(state: UserState, data: any) {
    state.id = data.id;
    state.name = data.name;
    state.surname = data.surname;
    state.email = data.email;
    state.phone = data.phone;
    state.roles = data.roles;
    state.driver_data = data.driver ? data.driver : null;
    state.dropPoint = data.dropPoint ? (data.dropPoint as any) : null;
    state.business_data = data.business_data ? data.business_data : null;
    state.sender_id = data.sender_id ? data.sender_id : null;
    state.image = normalizeImageValue(data.image ?? data.imageString ?? null);
    state.expire_at = data.expire_at ? data.expire_at : null;
  },
  SET_USER_TYPE(state: UserState, data: string) {
    state.user_type = data;
  },
  UPDATE_USER_PROFILE(state: UserState, payload: any) {
    state.name = payload.name;
    state.surname = payload.surname;
    state.email = payload.email;
    state.phone = payload.phone;
    state.expire_at = payload.expire_at;
    state.image = normalizeImageValue(payload.imageString ?? payload.image ?? null);
    if (payload.dropPoint) {
      const dropPointState = (state.dropPoint ?? {}) as any;
      state.dropPoint = dropPointState;
      dropPointState.address = payload.dropPoint.address || dropPointState.address;
      dropPointState.city = payload.dropPoint.city || dropPointState.city;
      dropPointState.zip_code = payload.dropPoint.zip_code || dropPointState.zip_code;
      dropPointState.coordinates = payload.dropPoint.coordinates || dropPointState.coordinates;
      dropPointState.work_hours = payload.dropPoint.work_hours || dropPointState.work_hours;
      dropPointState.accepted_shipment_types =
        payload.dropPoint.accepted_shipment_types || dropPointState.accepted_shipment_types;
      dropPointState.photo = payload.dropPoint.photo || dropPointState.photo;
    }
    if (payload.business_data) {
      state.business_data = {
        ...state.business_data,
        business_name: payload.business_data.business_name || state.business_data?.business_name,
        business_code: payload.business_data.business_code || state.business_data?.business_code,
        business_phone: payload.business_data.business_phone || state.business_data?.business_phone,
        business_address: payload.business_data.business_address || state.business_data?.business_address,
        business_city: payload.business_data.business_city || state.business_data?.business_city,
        business_zip_code: payload.business_data.business_zip_code || state.business_data?.business_zip_code,
        vat_number: payload.business_data.vat_number || state.business_data?.vat_number,
        pickup_preference: payload.business_data.pickup_preference || state.business_data?.pickup_preference,
        monthly_billing_enabled: payload.business_data.monthly_billing_enabled ?? state.business_data?.monthly_billing_enabled,
      };
    }
    if (payload.driver || payload.driver_data) {
      state.driver_data = (payload.driver || payload.driver_data) ?? state.driver_data;
    }
  },
  SET_UNAUTHORIZED_USER(state: UserState, payload: boolean) {
    state.isUnauthorized = payload;
  },
  LOGOUT(state: UserState, root: RootState) {
    state.id = null;
    state.name = null;
    state.surname = null;
    state.email = null;
    state.phone = null;
    // state.user_type = null;
    state.roles = [];
    state.driver_data = null;
    state.dropPoint = null;
    state.sender_id = null;
    state.image = null;
    state.isUnauthorized = true;
    state.expire_at = null;
  },
  SET_BUTTON_LOADING(state, loading) {
    state.buttonLoading = loading;
  },
}
