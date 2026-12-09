import { ITable, ITableHeader, ITableRow } from '../interfaces/ITable.interface';

export const ordersTable: ITable = {
  headers: [
    { key: '', value: 'order_date' } as ITableHeader,
    { key: '', value: 'order_no' } as ITableHeader,
    { key: '', value: 'shipping_from' } as ITableHeader,
    { key: '', value: 'shipping_to' } as ITableHeader,
    { key: '', value: 'pick_up_date' } as ITableHeader,
    { key: '', value: 'status' } as ITableHeader,
  ],
  rows: [
    { key: 'created_at' } as ITableRow,
    { key: 'shipment_code' } as ITableRow,
    { key: 'pickup_city' } as ITableRow,
    { key: 'delivery_city' } as ITableRow,
    { key: 'updated_at' } as ITableRow,
    { key: 'status' } as ITableRow,
  ],
};

export const driverOrdersTable: ITable = {
  headers: [
    { key: 'created_at', value: 'order_date' } as ITableHeader,
    { key: 'shipment_code', value: 'order_no' } as ITableHeader,
    { key: 'pickup_city', value: 'shipping_from' } as ITableHeader,
    { key: 'delivery_city', value: 'shipping_to' } as ITableHeader,
    // { key: 'udrop_size', value: 'size_weight' } as ITableHeader,
    { key: 'updated_at', value: 'pick_up_date' } as ITableHeader,
    { key: 'reservation_expires', value: 'time_left' } as ITableHeader,
    { key: 'status', value: 'status' } as ITableHeader,
  ],
  rows: [
    { key: 'created_at' } as ITableRow,
    { key: 'shipment_code' } as ITableRow,
    { key: 'pickup_city' } as ITableRow,
    { key: 'delivery_city' } as ITableRow,
    // { key: 'udrop_size' } as ITableRow,
    { key: 'updated_at' } as ITableRow,
    { key: 'reservation_expires' } as ITableRow,
    { key: 'status' } as ITableRow,
  ],
};

export const adminOrdersTable: ITable = {
  headers: [
    { key: 'created_at', value: 'order_date' } as ITableHeader,
    { key: 'shipment_code', value: 'order_no' } as ITableHeader,
    { key: 'updated_at', value: 'pick_up_date' } as ITableHeader,
    { key: 'reservation_expires', value: 'time_left' } as ITableHeader,
    { key: 'price', value: 'price' } as ITableHeader,
    { key: 'status', value: 'status' } as ITableHeader,
  ],
  rows: [
    { key: 'created_at', value: 'order_date' } as ITableHeader,
    { key: 'shipment_code', value: 'order_no' } as ITableHeader,
    { key: 'updated_at', value: 'pick_up_date' } as ITableHeader,
    { key: 'reservation_expires', value: 'time_left' } as ITableHeader,
    { key: 'price', value: 'price' } as ITableHeader,
    { key: 'status', value: 'status' } as ITableHeader,
  ],
};
