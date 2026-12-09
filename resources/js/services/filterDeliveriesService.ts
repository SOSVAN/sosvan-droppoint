export const filterDeliveries = ({ store, pickupCities, deliveryCities }) => {
  let filteredOrders = store.getters.getOrdersByDriverSettings;

  if (pickupCities.some((city) => city.isChecked)) {
    filteredOrders = filteredOrders.filter((order) => {
      // Include office/business pickups where pickup_city might be null
      if (!order.pickup_city || order.pickup_city.id == null) {
        return true;
      }
      return pickupCities.some((city) => city.isChecked && city.id === order.pickup_city.id);
    });
  }

  if (deliveryCities.some((city) => city.isChecked)) {
    filteredOrders = filteredOrders.filter((order) => {
      return deliveryCities.some((city) => {
        if (!city.isChecked) return false;
        // Match by id when available
        if (order.delivery_city && order.delivery_city.id != null) {
          return city.id === order.delivery_city.id;
        }
        // For address deliveries, delivery_city.id is null but name is present
        if (order.delivery_city && order.delivery_city.name) {
          return (city.name || '').toLowerCase() === (order.delivery_city.name || '').toLowerCase();
        }
        return false;
      });
    });
  }

  return filteredOrders;
};
