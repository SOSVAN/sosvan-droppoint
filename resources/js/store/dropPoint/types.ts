export interface DroppointsData {
  id: number;
  user_id: number;
  city_id: number;
  address: string;
  drop_point_code: string;
  zip_code: string;
  type: string;
  coordinates: {
    latitude: string;
    longitude: string;
  },
  work_hours?: {
    mondayFriday: string;
    saturday: string;
    sunday: string;
  },
  user_name: string;
  user_phone: string;
}

export interface DroppointsDropdownData {
  id: number;
  name: string;
  type: string;
  coordinates: {
    latitude: string;
    longitude: string;
  },
  work_hours?: {
    mondayFriday: string;
    saturday: string;
    sunday: string;
  },
  user_name: string;
  user_phone: string;
  city: number;
}

export interface AdminDropPoint {
  id: number;
  user_id: number;
  city: number;
  city_name: string;
  address: string;
  zip_code: string;
  drop_point_code: string;
  is_active: boolean;
}

export interface DropPointState {
  name: string | null;
  surname: string | null;
  email: string | null;
  phone: string | null;
  city: number | null;
  registration_type: string | null;
  roles: any[];
  cities: any[];
  driver_pickup_shipments: string[];
  pickupDropPoints: DroppointsDropdownData[];
  deliveryDropPoints: DroppointsDropdownData[];
  udropDropPoints: DroppointsDropdownData[];
  allDeliveryDropPoints: DroppointsDropdownData[]; // All delivery drop points from all cities
  allUdropDropPoints: DroppointsDropdownData[]; // All UDrop drop points from all cities
  dropPointButtonLoading: boolean;
  stats: any;
  dropPoints: AdminDropPoint[];
}
