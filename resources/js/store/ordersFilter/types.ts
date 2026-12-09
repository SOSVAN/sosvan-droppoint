export interface FilterDeliveryType {
  type: string;
  text: string;
  isChecked: boolean;
}

export interface OrderStatus {
  status: string;
  text: string;
  isChecked: boolean;
  isDriver?: boolean;
}

export interface AdminOrderStatuses {
  status: string;
  text: string;
  isChecked: boolean;
}

export interface FilterState {
  fromDate: string | null;
  toDate: string | null;
  filterDeliveryTypes: FilterDeliveryType[];
  ordersStatuses: OrderStatus[];
  adminOrderStatuses?: AdminOrderStatuses[];
  ordersDropdownId: number | null;
}
