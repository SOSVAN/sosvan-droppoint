interface DeliveryCity {
  id: number;
  name: string;
}

interface PickupCity {
  id: number;
  name: string;
}

interface DeliveryType {
  id: number;
  name: string;
}

interface DropOff {
  id: number;
  user_id: number;
  address?: string;
  city: number; //id from backend
  drop_point_code?: string;
  zip_code: string;
}

interface PickUp {
  id: number;
  user_id: number;
  address: string;
  city: number; //id from backend
  drop_point_code: string;
  zip_code: string;
}

interface OrderDetails {
  item_price: string;
  order_description: string;
  order_type: string;
  order_weight: string;
}

interface OrderDriver {
  id: number;
  driver_code: string;
  user: {
    email: string;
    name: string;
    phone: string;
    surname: string;
  };
}

export interface Order {
  id: number;
  driver?: OrderDriver;
  delivery_type: DeliveryType;
  delivery_city: DeliveryCity;
  drop_off: DropOff | any;
  fragile: number; //0 | 1
  images: [];
  order_details: OrderDetails;
  pickup: PickUp;
  pickup_city: PickupCity;
  price: string;
  reservation_expires: string;
  reservation_extension: number; //0 | 1
  reservation_start: string;
  shipment_code: string;
  status: string;
  recipient_phone: string;
  sender_phone: string;
  created_at: string;
  updated_at: string;
}

export interface OrdersFilter {
  date_from?: string;
  date_to?: string;
  delivery_type?: [];
  status?: [];
}

interface UpdateOrder {
  delivery_type: string;
  status: string;
  pickup_city_id: number;
  delivery_city_id: number;
  pickup_id: number;
  drop_off_id?: number;
  drop_off_address?: string,
}

export interface UpdateOrderPayload {
  order_id: number;
  data: UpdateOrder;
  translate: any;
}

export interface OrderStatus {
  orderId: number;
  data: { id: number; driver_id: number; status: string };
  translate: any;
}
export interface AdminState {
  orders?: Order[];
  meta: {
    total: number;
  } | null;
  links: null;
  currentPage: number;
  loading: false;
  error: null;
  availableDrivers: [];
  ordersFilter: {};
  orderStatus: string;
  adminButtonLoading: false;
}
