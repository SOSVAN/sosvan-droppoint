<template>
  <teleport to="body">
    <div class="filter-deliveries-component">
      <div class="filter-orders-bg" @click="closeFilter"></div>
      <div class="filter-orders-container">
        <div class="filter-orders-container-header">
          <div class="filter-title">
            <i class="fas fa-sliders-h"></i>
            <p>{{ $t('filter') }}</p>
          </div>
          <i class="fa-solid fa-x" @click="closeFilter"></i>
        </div>

        <div class="filter-deliveries-content">
          <div class="delivery-types-cointener">
            <span class="title">{{ $t('pickup_delivery_shipments') }}</span>
            <p>
              {{
                driverSettings.delivery_type_id === 1
                  ? $t('from_drop_point_to_drop_point')
                  : driverSettings.delivery_type_id === 2
                    ? $t('from_drop_point_to_address')
                    : $t('all_shipping_methods')
              }}
            </p>
          </div>
          <div class="shipment-types-container">
            <span class="title">{{ $t('shipment_pickup_city') }}</span>
            <div class="shipment-container">
              <div v-for="city in pickupCities" :key="city.id" class="pickup-cities-container">
                <div class="pickup-checkbox-container">
                  <CheckBoxComponent :isChecked="city.isChecked" :id="`pickup-city-${city.id}`"
                    :name="`pickup-city-${city.id}`" @onClick="() => handleCityCheck(city, 'pickup')"
                    class="grey-Checkbox-component" />
                  <label :for="`pickup-city-${city.id}`">{{ city.name }} </label>
                </div>
                <p>({{ city.orderCount }})</p>
              </div>
            </div>
          </div>
          <div class="shipment-types-container">
            <span class="title">{{ $t('shipment_delivery_city') }}</span>
            <div class="shipment-container">
              <div v-for="city in deliveryCities" :key="city.id" class="pickup-cities-container">
                <div class="pickup-checkbox-container">
                  <CheckBoxComponent :isChecked="city.isChecked" :id="`delivery-city-${city.id}`"
                    :name="`delivery-city-${city.id}`" @onClick="() => handleCityCheck(city, 'delivery')"
                    class="grey-Checkbox-component" />
                  <label :for="`delivery-city-${city.id}`">{{ city.name }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="filter-orders-buttons">
          <span class="restore-btn" @click="resetFilter">{{ $t('restore') }}</span>
          <ButtonComponent class="typeSubmitButton" @click="applyFilter">
            <template #btnContent>
              <span>{{ $t('filter') }}</span>
            </template>
          </ButtonComponent>
        </div>
      </div>
    </div>
  </teleport>
</template>

<script lang="ts">
import './filterDeliveriesComponent.scss';
import { computed, onMounted, ref, watch } from 'vue';
import { useStore } from 'vuex';
import ButtonComponent from '../../components/button/ButtonComponent.vue';
import CheckBoxComponent from '../checkBox/CheckBoxComponent.vue';

export default {
  name: 'FilterDeliveriesComponent',
  components: { ButtonComponent, CheckBoxComponent },

  emits: ['close-filter', 'filter-orders'],

  setup(_, context) {
    const store = useStore();
    const cities = computed(() => store.getters.getCities);
    const driverSettings = computed(() => store.getters.getDriverSettings);

    const deliveryCities = ref([]);
    const pickupCities = ref([]);

    const handleCityCheck = (city, type) => {
      city.isChecked = !city.isChecked;
    };

    const dispatchToStore = () => {
      store.dispatch('setPickupCities', pickupCities.value);
      store.dispatch('setDeliveryCities', deliveryCities.value);
    };

    const closeFilter = () => {
      context.emit('close-filter');
    };

    const applyFilter = () => {
      context.emit('filter-orders', {
        pickupCities: pickupCities.value,
        deliveryCities: deliveryCities.value,
      });
      dispatchToStore();
      closeFilter();
    };

    const resetFilter = () => {
      resetCitiesIsChecked();
      applyFilter();
    };

    const resetCitiesIsChecked = () => {
      deliveryCities.value.forEach((city) => {
        city.isChecked = false;
      });
      pickupCities.value.forEach((city) => {
        city.isChecked = false;
      });
    };

    const calculateOrderCount = (cityId) => {
      return store.state.driver.orders.reduce((count, order) => {
        return order.pickup_city?.id === cityId ? count + 1 : count;
      }, 0);
    };

    const generateCityList = (cityIds, orderCountNeeded = false) => {
      const idsToUse =
        cityIds && cityIds.length > 0 ? cityIds : cities.value.map((city) => city.id.toString());
      return idsToUse
        .map((cityId) => {
          const city = cities.value.find((c) => c.id === parseInt(cityId));
          const storedCity = store.state.driver[
            orderCountNeeded ? 'pickupCities' : 'deliveryCities'
          ].find((c) => c.id === parseInt(cityId));
          if (!city) return null;

          const cityData = {
            ...city,
            isChecked: storedCity ? storedCity.isChecked : false,
          };
          if (orderCountNeeded) {
            cityData.orderCount = calculateOrderCount(city.id);
          }
          return cityData;
        })
        .filter((city) => city !== null);
    };

    const generateCities = () => {
      const pickupCityIds =
        driverSettings.value.pickup_cities && driverSettings.value.pickup_cities.length > 0
          ? driverSettings.value.pickup_cities
          : cities.value.map((city) => city.id.toString());
      const deliveryCityIds =
        driverSettings.value.delivery_cities && driverSettings.value.delivery_cities.length > 0
          ? driverSettings.value.delivery_cities
          : cities.value.map((city) => city.id.toString());

      pickupCities.value = generateCityList(pickupCityIds, true);
      deliveryCities.value = generateCityList(deliveryCityIds);
    };

    watch(driverSettings, generateCities, { immediate: true });

    onMounted(async () => {
      await store.dispatch('getCities', { showAll: false });
      await store.dispatch('getDeliveryTypes');
      await store.dispatch('getDriverSettings').then(() => {
        generateCities();
      });
    });

    return {
      closeFilter,
      applyFilter,
      resetFilter,
      resetCitiesIsChecked,
      deliveryCities,
      pickupCities,
      handleCityCheck,
      dispatchToStore,
      driverSettings,
    };
  },
};
</script>
