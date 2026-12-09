export interface NewSenderOrder {
  pickup_city_id: number;
  pickup_city_name?: string;
  delivery_city_id?: number;
  delivery_city_name?: string;
  price: string;
  delivery_type: string;
  pickup_id: number;
  pickup_name?: string;
  drop_off_id?: number;
  drop_off_address?: string;
  drop_off_apartment?: string;
  drop_off_zip_code?: string;
  drop_off_name?: string;
  droppoint_type?: string | null; // Add field to track udrop vs drop_point selection
  udrop_size?: string | null; // Add field to track selected udrop size
  deliveryDroppoints?: any[]; // Add field to store per-shipment delivery droppoints
  sender_phone: string;
  recipient_phone: string;
  order_weight: string;
  length?: string;
  width?: string;
  height?: string;
  item_price: string;
  order_description: string;
  order_type: string;
  fragile: number; //0: false, 1: true
  email: string;
  images?: string[];
}

export interface Order {
  id: number;
  created_at: string;
  order_number: string;
  pickup_city: string;
  delivery_city: string;
  updated_at: string;
  status: string;
}
export interface CreatedOrdersById {
  id: number;
  shipment_code: string;
  pickup_city: {
    id: number;
    name: string;
  };
  sender_code?: {
    sender_code: string;
  };
  pickup: {
    id: number;
    address: string;
    user_phone: string;
    work_hours?: {
      sunday?: string;
      saturday?: string;
      mondayFriday?: string;
    };
  };
}

export interface SenderState {
  orders?: Order[];
  createdOrders?: CreatedOrdersById[];
  deliveryType: string;
  newOrder: NewSenderOrder[];
  meta: null;
  links: null;
  loading: false;
  currentPage: number;
  senderOrdersFilter: {};
  senderButtonLoading: boolean;
}

export interface SenderOrdersFilter {
  date_from?: string;
  date_to?: string;
  delivery_type?: [];
  status?: [];
}

export enum DeliveryTypes {
  ADDRESS = 'address',
  DROP_POINT = 'drop_point',
}

export interface UpdatePhonePayload {
  index: number;
  value: string;
}

export interface UpdatePackageInfo {
  index: number;
  value: string;
}
export interface UpdateFragile {
  index: number;
  value: number;
}
