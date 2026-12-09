export interface RootState {
  is_authorized: boolean;
  token: string;
  locale: string;
  translations: {};
  user: {
    driver_data: any;
    dropPoint: any;
    business_data: any;
    roles: string[];
    id: number | null;
    name: string | null;
    surname: string | null;
    email: string | null;
    phone: string | null;
    user_type: string | null;
    sender_id: number | null;
    image: any | null;
    expire_at: string | null;
  };
  sender: {
    orders: any[];
    currentPage: number;
    deliveryType: string;
    orderData: any[];
    createdOrdersById: any[];
    senderButtonLoading: boolean;
  };
  driver: {
    name: string | null;
    surname: string | null;
    email: string | null;
    phone: string | null;
    city: number | null;
    registration_type: string | null;
    roles: any[];
    cities: any[];
    driver_pickup_shipments: string[];
    pickupDropPoints: any[];
    deliveryDropPoints: any[];
    udropDropPoints: any[];
    allDeliveryDropPoints: any[];
    allUdropDropPoints: any[];
    driverButtonLoading: boolean;
    stats: {
      driver_pickup_count: number;
      driver_deliver_count: number;
    };
    dropPoints: any[];
  };
  dropPoint: {
    name: string | null;
    surname: string | null;
    email: string | null;
    phone: string | null;
    city: number | null;
    registration_type: string | null;
    roles: any[];
    cities: any[];
    driver_pickup_shipments: string[];
    pickupDropPoints: any[];
    deliveryDropPoints: any[];
    udropDropPoints: any[];
    allDeliveryDropPoints: any[];
    allUdropDropPoints: any[];
    dropPointButtonLoading: boolean;
    stats: {
      dropoint_pickup_count: number;
      dropoint_deliver_count: number;
    };
    dropPoints: any[];
  };
  isMobile: boolean;
}
