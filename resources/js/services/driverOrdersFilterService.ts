export const filterDriverOrders = ({ store, fromDate, toDate, statuses, deliveryTypes, t }) => {
  const isStatusValid = (orderStatus) => {
    return statuses.some((statusObj) => statusObj.isChecked && statusObj.status === orderStatus);
  };

  let filteredOrders = store.getters.getDriverOrders;
  let deliveryType = store.getters.getAllDeliveryTypes;
  deliveryTypes = deliveryType;

  if (fromDate || toDate) {
    const adjustedFromDate = fromDate ? new Date(fromDate) : null;
    const adjustedToDate = toDate ? new Date(toDate) : new Date();
    if (toDate) {
      adjustedToDate.setHours(23, 59, 59, 999);
    }

    filteredOrders = filteredOrders.filter((order) => {
      const orderDate = new Date(order.created_at);
      return (
        (!adjustedFromDate || orderDate >= adjustedFromDate) &&
        (!adjustedToDate || orderDate <= adjustedToDate)
      );
    });
  }

  if (deliveryTypes.some((dt) => dt.isChecked)) {
    filteredOrders = filteredOrders.filter((order) =>
      deliveryTypes.some((dt) => dt.isChecked && dt.id === order.delivery_type.id),
    );
  }

  if (statuses.some((s) => s.isChecked)) {
    filteredOrders = filteredOrders.filter((order) => isStatusValid(order.status));
  }

  return filteredOrders;
 
};
