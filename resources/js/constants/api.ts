export const apiEndpoint = {
  //auth
  login: () => `/login`,
  register: () => `/register`,
  logout: () => `/logout`,
  getMe: () => `me`,
  //orders
  getOrders: () => `/order`,
  createOrder: () => `/order/create`,
  getAllOrdersByOrderId: () => `/order/created-orders`,
  //create unauth order
  createUnauthOrder: () => `/unregistered-user/create/order`,
  //sender orders
  getSenderOrders: (sender_id: number, page: number) => `/order/sender/${sender_id}/?page=${page}`,
  //user
  sendPasswordResetLink: () => `/sendPasswordResetLink`,
  resetPassword: () => `/resetPassword`,
  updateUser: (id: string) => `/user/update/${id}`,
  deleteUser: (id: number) => `user/delete/${id}`,
  //get all cities
  getAllCities: () => `/cities`,
  //get orders by driver settings
  getOrdersByDriverSettings: (id: number) => `order/orders-by-driver-settings/${id}`,
  //get all driver orders
  getAllDriverOrders: (id: number, page: number) => `order/driver/${id}?page=${page}`,
  //get driver advertisements with filtering
  getDriverAdvertisements: () => `order/driver-advertisements`,
  //set extend order reservation
  setExtendOrderReservation: (id: number) => `order/extend-reservation/${id}`,
  // reserver orders
  reserveOrder: (driver_id: number, order_id: number) => `order/reserve/${driver_id}/${order_id}`,
  //cancel order reservation
  cancelOrderReservation: (order_id: number, driver_id: number) =>
    `order/cancel-reservation/${order_id}/${driver_id}`,
  //get driver settings
  getDriverSettings: (driver_id: number) => `driver-settings/${driver_id}`,
  //save driver settings
  saveDriverSettings: (driver_id: number) => `driver-settings/${driver_id}/save`,
  //get driver unpaid amount
  getDriverUnpaidAmount: (driver_id: number) => `driver-settings/${driver_id}/unpaid-amount`,
  //complete delivery to address
  completeDeliveryToAddress: () => `/order/complete-delivery-to-address`,
  //complete delivery to address by driver
  completeDeliveryToAddressByDriver: () => `/order/complete-delivery-to-address-by-driver`,
  //mark udrop as delivered
  markUdropAsDelivered: () => `/order/mark-udrop-as-delivered`,
  //get delivery types
  getDeliveryTypes: () => `/delivery-type`,
  //drop point
  completePickup: () => `/drop-point/complete-pickup`,
  receiveSenderOrder: () => `/drop-point/receive-sender-order`,
  getDriverPickupShipments: () => `/drop-point/pickup-shipments`,
  updateDriverPickupShipments: () => `/drop-point/update-pickup-shipments`,
  deliverShipments: () => `/drop-point/deliver-shipments`,
  getDroppointsByCity: (cityId: number, type?: string) => {
    const url = `/drop-point/list/${cityId}${type ? `/${type}` : ''}`;
    console.log('API URL generated:', { cityId, type, url });
    return url;
  },
  // ------------- ADMIN ---------------- //
  // get all orders
  getAllOrdersForAdmin: (page: number) => `/order/all-orders?page=${page}`,
  //edit order
  updateOrderAdmin: (order_id: number) => `/order/update/${order_id}`,
  //available drivers
  getAvailableDrivers: (orderId: number) => `/order/available-drivers/${orderId}`,
  //assign driver
  assignDriverToOrder: (driverId: number, orderId: number) =>
    `/order/reserve/${driverId}/${orderId}`,
  //confirm completion
  confirmOrderCompletion: (orderId: number) => `/order/update-status/${orderId}`,
  //order payment
  orderPayment: () => `payment/initiate`,
  //paysera
  payseraPayment: () => `paysera/redirect`,
  calculatePriceByWeight: () => `order/calculate/price`,
  getStats: () => `/drop-point/statistics`,
  //pricing
  getWeightPricing: (category: string) => `/pricing/weight/${category}`,
  getSizePricing: () => `/pricing/size/udrop`,
  getPricing: (type: string, category: string) => `/pricing/${type}/${category}`,
  
  //business pricing
  getBusinessWeightPricing: (category: string) => `/business/pricing/weight/${category}`,
  getBusinessSizePricing: () => `/business/pricing/size/udrop`,
  getBusinessPricing: (type: string, category: string) => `/business/pricing/${type}/${category}`,
  calculateBusinessPriceByWeight: () => `business/order/calculate/price`,
  
  //business payment
  businessPayment: () => `/business/payment/initiate`,
  businessPayseraPayment: () => `/business/paysera/redirect`,
  adminBusinessManualPayment: () => `/business/orders/admin-pay`,
  
  // Business Dashboard
  getBusinessStats: () => `/business/dashboard/stats`,
  getBusinessOrders: (page: number = 1) => `/business/dashboard/orders`,
  getBusinessProfile: () => `/business/dashboard/profile`,
  updateBusinessProfile: () => `/business/dashboard/profile/update`,
  checkBusinessVerification: () => `/business/dashboard/verification-status`,
  callCourier: () => `/business/courier-call`,
  getDriverShipments: () => `/business/driver-shipments`,
  confirmHandover: () => `/business/confirm-handover`,
  
  // Business Orders
  createBusinessOrder: () => `/business/orders/create`,
  businessOrderDraft: () => `/business/orders/draft`,
  businessOrderDraftById: (draftId: string) => `/business/orders/draft/${encodeURIComponent(draftId)}`,
  businessOrderTelemetry: () => `/business/orders/telemetry`,
  getBusinessOrdersList: (page: number = 1, filters?: any) => {
    const params = new URLSearchParams({ page: page.toString() });
    if (filters) {
      Object.entries(filters).forEach(([key, value]) => {
        if (value !== null && value !== undefined && value !== '') {
          params.append(key, value.toString());
        }
      });
    }
    return `/business/dashboard/orders?${params.toString()}`;
  },
  deleteBusinessOrder: (orderId: number) => `/business/dashboard/orders/${orderId}`,
  hideBusinessOrderAdvertisement: (orderId: number) => `/business/dashboard/orders/${orderId}/hide`,
  showBusinessOrderAdvertisement: (orderId: number) => `/business/dashboard/orders/${orderId}/show`,
  
  // Business Invoices
  getBusinessInvoices: () => `/business/invoices`,
};
