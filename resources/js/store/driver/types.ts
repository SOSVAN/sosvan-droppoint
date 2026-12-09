export interface DriverState {
  orders: Order[];
  driverOrders: DriverOrder[];
  driverSettings: DriverSettings[];
  cities: Cities[];
  pickupCities: City[] | [];
  deliveryCities: City[] | [];
  recipient_code: string;
  meta: null;
  links: null;
  loading: false;
  currentPage: number;
  driverOrdersFilter: {};
  driverButtonLoading: boolean;
}

export interface Order {
  status: string;
  reservation_expires: any;
  id: any;
  pickup_city_id: number;
  delivery_city_id: number;
  price: number;
  created_at: Date;
  delivery_type_id: number;
  recipient_phone?: string;
  sender_phone?: string;
}
export interface DriverOrder {
  status: string;
  reservation_expires: any;
  id: any;
  pickup_city_id: number;
  delivery_city_id: number;
  price: number;
  created_at: Date;
  delivery_type_id: number;
  recipient_phone?: string;
  sender_phone?: string;
}
export interface DriverSettings {
  driver_id: number;
  delivery_type_id: number;
  pickup_cities: [] | City[];
  delivery_cities: [] | City[];
}

export interface Cities {
  id: number;
  name:string;
}

export interface City {
  id: number;
  name: string;
  isChecked: boolean;
  orderCount: number;
}

export interface DriverOrdersFilter {
  date_from?: string;
  date_to?: string;
  delivery_type?: [];
  status?: [];
}