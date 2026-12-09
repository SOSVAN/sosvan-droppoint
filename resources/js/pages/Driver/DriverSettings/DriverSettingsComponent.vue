<template>
  <div class="driver-settings-container">
    <div class="driver-settings-header">
      <i class="fa fa-gear"></i>
      <h2>{{ $t('shipping_settings') }}</h2>
    </div>
    <div class="driver-settings-form">
      <div class="notifications-container">
        <h3>{{ $t('driversettings_notifications_title') }}</h3>
        <div class="switch-container">
          <label class="switch-label">{{ $t('driversettings_notifications_label') }}</label>
          <div class="switch-wrapper">
            <input type="checkbox" id="pwa-notifications" v-model="pwaNotificationsEnabled" @change="handlePWANotificationsChange" class="switch-input">
            <label for="pwa-notifications" class="switch-label-toggle"></label>
          </div>
        </div>
      </div>

      <p>{{ $t('transportation_methods') }}</p>

      <div class="driver-settings-buttons-container">
        <ButtonComponent :isSelectable="true" :isSelected="selectedTransportTypes.includes('drop_point')"
          @selected="handleTransportTypeChange('drop_point')">
          <template #btnContent>
            <img src="/images/d_to_lt.jpg" />
            <!-- <p class="first-p">{{ $t('from') }} {{ $t('drop_point') }}</p>
            <p>{{ $t('to') }} {{ $t('drop_point') }}</p> -->
          </template>
        </ButtonComponent>

        <ButtonComponent
          :isSelectable="true"
          :isSelected="selectedTransportTypes.includes('address')"
          @selected="handleTransportTypeChange('address')"
        >
          <template #btnContent>
            <img src="/images/da.png" />
            <!-- <p class="first-p">{{ $t('from') }} {{ $t('drop_point') }}</p>
            <p>{{ $t('to_address') }}</p> -->
          </template>
        </ButtonComponent>
      </div>

      <h3>{{ $t('shipping_cities') }}</h3>
      <div class="driver-settings-selects-container">
        <div class="select-container">
          <StaticDropdownComponent :selectAllCheckboxId="'pickup-cities'" :title="$t('select_shipment_pickup_city')"
            :data="cities" :savedSelections="selectedPickupCity" @update:selectedValues="updateSelectedPickupCities">
          </StaticDropdownComponent>
        </div>
        <div class="select-container">
          <StaticDropdownComponent :selectAllCheckboxId="'dropoff-cities'" :title="$t('select_shipment_deilvery_city')"
            :data="cities" :savedSelections="selectedDeliveryCity"
            @update:selectedValues="updateSelectedDeliveryCities">
          </StaticDropdownComponent>
        </div>
      </div>
      <div class="buton-save-container">
        <ButtonComponent id="settings-save-submit-button" @clicked="handleSaveSettings"
          :disabled="!isSettingsChanged || isButtonLoading" :isLoading="isButtonLoading">
          <template #btnContent>
            <p>{{ $t('save') }}</p>
          </template>
        </ButtonComponent>
      </div>
    </div>

    <!-- Drop Point Management Section - Only visible to sosvanltd@gmail.com -->
    <div v-if="isAdminUser" class="drop-point-management-section">
      <div class="drop-point-management-header">
        <i class="fa fa-map-marker"></i>
        <h3>{{ $t('driversettings_drop_point_management') }}</h3>
      </div>
      <div class="drop-point-management-content">
        <div class="drop-points-list">
          <table>
            <thead>
              <tr>
                <th>{{ $t('driversettings_code_number') }}</th>
                <th>{{ $t('driversettings_city') }}</th>
                <th>{{ $t('driversettings_address') }}</th>
                <th>{{ $t('driversettings_status') }}</th>
                <th>{{ $t('driversettings_actions') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="dp in dropPoints" :key="dp.id">
                <td>{{ dp.drop_point_code }}</td>
                <td>{{ dp.city_name }}</td>
                <td>{{ dp.address }}</td>
                <td>
                  <span :class="{'status-active': dp.is_active, 'status-inactive': !dp.is_active}">
                    {{ dp.is_active ? $t('driversettings_active') : $t('driversettings_inactive') }}
                  </span>
                </td>
                <td>
                  <button
                    @click="toggleStatus(dp)"
                    :class="{'btn-activate': !dp.is_active, 'btn-deactivate': dp.is_active}"
                  >
                    {{ dp.is_active ? $t('driversettings_disable') : $t('driversettings_enable') }}
                  </button>
                </td>
              </tr>
              <tr v-if="dropPoints.length === 0">
                <td colspan="5" class="no-data">{{ $t('driversettings_no_drop_points') }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, nextTick, onMounted, ref, watch } from 'vue';
import './driverSettingsComponent.scss';
import ButtonComponent from '../../../components/button/ButtonComponent.vue';
import dropPoint from '/images/drop-point-to-drop-point.png';
import dropPointToAddress from '/images/drop-point-to-address.png';
import StaticDropdownComponent from '../../../components/staticDropdown/StaticDropdownComponent.vue';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'DriverSettingsComponent',
  components: {
    ButtonComponent,
    StaticDropdownComponent,
  },

  setup() {
    const store = useStore();
    const cities = computed(() => store.getters.getAllCities);
    const selectedTransportTypes = ref([]);
    const selectedPickupCity = ref([]);
    const selectedDeliveryCity = ref([]);
    const pwaNotificationsEnabled = ref(true);
    const { t } = useI18n();
    const deliverytypes = computed(() => store.getters.getAllDeliveryTypes);
    const driverSettings = computed(() => store.getters.getDriverSettings);
    const isSettingsChanged = ref(false);
    const initialSettings = ref({});
    const isButtonLoading = computed(() => {
      return store.getters.isDriverButtonLoading;
    });
    const isAdminUser = computed(() => {
      console.log('User email:', store.state.user.email);
      return store.state.user.email == 'sosvanltd@gmail.com';
    });
    const dropPoints = computed(() => {
      console.log('Drop points from store:', store.getters.getAllDropPoints);
      return store.getters.getAllDropPoints;
    });

    onMounted(async () => {
      await store.dispatch('getDriverSettings');
      await store.dispatch('getCities', {
        showAll: false,
      });
      await store.dispatch('getDeliveryTypes');

      nextTick(() => {
        const settings = driverSettings.value;
        if (settings) {
          // Nustatyti transportavimo tipus iš delivery_type_ids arba delivery_type_id
          if (settings.delivery_type_ids && settings.delivery_type_ids.length > 0) {
            selectedTransportTypes.value = settings.delivery_type_ids.map(id => {
              const foundType = deliverytypes.value.find((type) => type.id === id);
              return foundType?.name;
            }).filter(Boolean);
          } else if (settings.delivery_type_id) {
            const foundType = deliverytypes.value.find((type) => type.id === settings.delivery_type_id);
            selectedTransportTypes.value = foundType ? [foundType.name] : [];
          } else {
            selectedTransportTypes.value = [];
          }


          selectedPickupCity.value = settings.pickup_cities
            ? settings.pickup_cities.map((id) => parseInt(id))
            : [];

          selectedDeliveryCity.value = settings.delivery_cities
            ? settings.delivery_cities.map((id) => parseInt(id))
            : [];

          pwaNotificationsEnabled.value = Boolean(settings.pwa_notifications_enabled ?? true);

          initialSettings.value = {
            pickup_cities: [...selectedPickupCity.value],
            delivery_cities: [...selectedDeliveryCity.value],
            delivery_type_ids: [...selectedTransportTypes.value],
            pwa_notifications_enabled: pwaNotificationsEnabled.value,
          };

          isSettingsChanged.value = false;
        } else {
          console.log('No driver settings found in database');
        }
      });

      if (isAdminUser.value) {
        console.log('Admin user detected, fetching drop points');
        await store.dispatch('fetchAllDropPoints');
        console.log('After fetching drop points:', store.getters.getAllDropPoints);
      }
    });

    watch(
      [selectedTransportTypes, selectedPickupCity, selectedDeliveryCity],
      () => {
        isSettingsChanged.value =
          JSON.stringify({
            pickup_cities: selectedPickupCity.value,
            delivery_cities: selectedDeliveryCity.value,
            delivery_type_ids: selectedTransportTypes.value,
          }) !== JSON.stringify(initialSettings.value);
      },
      { deep: true },
    );

    watch(
      () => driverSettings.value,
      (newSettings) => {
        if (newSettings.pickup_cities) {
          selectedPickupCity.value = newSettings.pickup_cities.map((cityId) => parseInt(cityId));
        }
        if (newSettings.delivery_cities) {
          selectedDeliveryCity.value = newSettings.delivery_cities.map((cityId) =>
            parseInt(cityId),
          );
        }
      },
      { immediate: true },
    );

    const updateSelectedPickupCities = (newValues) => {
      selectedPickupCity.value = newValues.map((item) => item.id);
    };

    const updateSelectedDeliveryCities = (newValues) => {
      selectedDeliveryCity.value = newValues.map((item) => item.id);
    };

    const handleTransportTypeChange = async (type) => {
      const index = selectedTransportTypes.value.indexOf(type);
      if (index > -1) {
        // Pašalinti tipą, jei jis jau pasirinktas
        // Bet neleisti pašalinti, jei tai paskutinis pasirinktas tipas
        if (selectedTransportTypes.value.length > 1) {
          selectedTransportTypes.value.splice(index, 1);
        } else {
          // Jei bandoma pašalinti paskutinį tipą, parodyti pranešimą
          const { useToast } = await import('vue-toast-notification');
          const $toast = useToast();
          $toast.warning(t('driversettings_cannot_remove_last_transport_type'), { 
            position: 'top', 
            duration: 4000 
          });
          return; // Neatnaujinti
        }
      } else {
        // Pridėti tipą, jei jis nėra pasirinktas
        selectedTransportTypes.value.push(type);
      }
      isSettingsChanged.value = true;
    };

    const handlePWANotificationsChange = async () => {
      console.log('PWA notifications changed to:', pwaNotificationsEnabled.value);
      isSettingsChanged.value = true;
      
      // Automatiškai išsaugoti PWA notifikacijų nustatymą
      try {
        const selectedTypeIds = selectedTransportTypes.value.map(typeName => {
          return deliverytypes.value.find((type) => type.name === typeName)?.id;
        }).filter(Boolean);

        const settings = {
          driver_id: store.state.user.driver_data.id,
          delivery_type_ids: selectedTypeIds,
          pickup_cities: selectedPickupCity.value,
          delivery_cities: selectedDeliveryCity.value,
          pwa_notifications_enabled: pwaNotificationsEnabled.value,
        };

        await store.dispatch('saveDriverSettings', {
          settings: settings,
          translate: t,
        });

        // Atnaujinti initialSettings
        initialSettings.value = {
          pickup_cities: [...selectedPickupCity.value],
          delivery_cities: [...selectedDeliveryCity.value],
          delivery_type_ids: [...selectedTransportTypes.value],
          pwa_notifications_enabled: pwaNotificationsEnabled.value,
        };

        isSettingsChanged.value = false;
        console.log('PWA notifications setting saved successfully');
      } catch (error) {
        console.error('Error saving PWA notifications setting:', error);
        // Jei klaida, grąžinti prieš tai buvusią reikšmę
        pwaNotificationsEnabled.value = (initialSettings.value as any).pwa_notifications_enabled ?? true;
      }
    };

    const handleSaveSettings = async () => {
      const selectedTypeIds = selectedTransportTypes.value.map(typeName => {
        return deliverytypes.value.find((type) => type.name === typeName)?.id;
      }).filter(Boolean);

      const settings = {
        driver_id: store.state.user.driver_data.id,
        delivery_type_ids: selectedTypeIds,
        pickup_cities: selectedPickupCity.value,
        delivery_cities: selectedDeliveryCity.value,
        pwa_notifications_enabled: pwaNotificationsEnabled.value,
      };
      await store.dispatch('saveDriverSettings', {
        settings: settings,
        translate: t,
      });
      initialSettings.value = {
        pickup_cities: [...selectedPickupCity.value],
        delivery_cities: [...selectedDeliveryCity.value],
        delivery_type_ids: [...selectedTransportTypes.value],
        pwa_notifications_enabled: pwaNotificationsEnabled.value,
      };
      isSettingsChanged.value = false;
    };

    const toggleStatus = async (dp) => {
      const newStatus = !dp.is_active;
      await store.dispatch('updateDropPointStatus', {
        id: dp.id,
        is_active: newStatus,
        translate: t,
      });
    };

    return {
      dropPoint,
      dropPointToAddress,
      cities,
      deliverytypes,
      driverSettings,
      selectedTransportTypes,
      selectedPickupCity,
      selectedDeliveryCity,
      pwaNotificationsEnabled,
      handleTransportTypeChange,
      handlePWANotificationsChange,
      handleSaveSettings,
      updateSelectedPickupCities,
      updateSelectedDeliveryCities,
      t,
      isSettingsChanged,
      initialSettings,
      isButtonLoading,
      isAdminUser,
      dropPoints,
      toggleStatus,
    };
  },
});
</script>

<style lang="scss" scoped>
@import './driverSettingsComponent.scss';

.notifications-container {
  margin: 3.125rem 0 2rem 0;

  h3 {
    color: $grey-dark;
    font-family: $font-family-barlow;
    font-size: $font-size-16;
    font-style: normal;
    font-weight: $font-weight-600;
    line-height: normal;
    margin-bottom: 2rem;
  }
}

.switch-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.5rem;
  border-radius: 0.375rem;
  border: 0.063rem solid $light-blue;
  background: $soft-white;
  box-shadow: 0rem 0.313rem 1.375rem 0rem rgba(0, 0, 0, 0.05);
  max-width: 32.563rem;
  width: 100%;
}

.switch-label {
  color: $grey-dark;
  font-family: $font-family-barlow;
  font-size: 1rem;
  font-weight: $font-weight-600;
  line-height: normal;
  cursor: pointer;
  user-select: none;
  margin: 0;
}

.switch-wrapper {
  position: relative;
  display: inline-block;
}

.switch-input {
  opacity: 0;
  width: 0;
  height: 0;
}

.switch-label-toggle {
  position: relative;
  display: inline-block;
  width: 3.5rem;
  height: 2rem;
  background-color: #ccc;
  border-radius: 2rem;
  cursor: pointer;
  transition: background-color 0.3s;

  &:before {
    content: "";
    position: absolute;
    height: 1.5rem;
    width: 1.5rem;
    left: 0.25rem;
    bottom: 0.25rem;
    background-color: white;
    border-radius: 50%;
    transition: transform 0.3s;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }

  &:hover {
    background-color: #b3b3b3;
  }
}

.switch-input:checked + .switch-label-toggle {
  background-color: $blue-dark;

  &:hover {
    background-color: #0056b3;
  }

  &:before {
    transform: translateX(1.5rem);
  }
}
</style>
