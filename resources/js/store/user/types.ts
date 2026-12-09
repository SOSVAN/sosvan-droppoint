export interface UserState {
  id: number | null;
  name: string | null;
  surname: string | null;
  email: string | null;
  phone: string | null;
  user_type: string | null;
  roles: [];
  driver_data: object | null;
  dropPoint?: DropPointData | null;
  business_data?: BusinessData | null;
  sender_id: number | null;
  image: any | null;
  isUnauthorized: boolean;
  buttonLoading: boolean;
  expire_at: String,
}

export interface DropPointData {
  address?: string | null;
  city?: number | null;
  zip_code?: string | null;
  drop_point_code?: string | null;
  coordinates?: {
    latitude: string;
    longitude: string;
  }
}

export interface BusinessData {
  business_name?: string | null;
  business_code?: string | null;
  business_phone?: string | null;
  business_address?: string | null;
  business_city?: string | null;
  business_zip_code?: string | null;
  vat_number?: string | null;
  pickup_preference?: 'office' | 'drop_point' | null;
  monthly_billing_enabled?: boolean | null;
}
