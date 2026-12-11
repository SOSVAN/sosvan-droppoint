<template>
  <CardComponent class="shipment-information-card" :id="`shipmentDeliveryInfo${arrayIndex}`"
    :cardHeight="deliveryType === 'address' ? 790 : 645" :isToggleBtn="true" ref="card">
    <template #cardContent>
      <div class="card-shipment-information-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('shipment_transportation_info') }}</p>
          
          
          <button 
            v-if="canShowPricingButton"
            @click="handlePricingModalOpen"
            class="pricing-button"
          >
            {{ getPricingButtonText() }}
          </button>
        </div>
        <div class="flex-container">
          <!-- Pickup selects section -->
          <div class="pickup-section" style="flex: 1">
            <div class="input-wrapper" v-for="(item, index) in pickupItems" :key="`pickup-${String(index)}`" style="flex: 1">
              <div class="data-title-wrapper"
                v-bind:style="[item.title !== '' ? 'height: 0.938rem' : 'height: 1.813rem']">
                <!-- <p class="data-title">{{ $t(item.title) }}</p> -->
              </div>
              <DropdownComponent ref="dropdownPickup" :disable="item.key === 'droppoints' && !isPickupCitySelected"
                :title="$t(item.subtitle)" :data="item.key === 'cities' ? cities : pickupDroppoints"
                @selectedValue="(value) => handleDropdownSelection(value, item, index)" @click="setDropdownIndex(index)"
                :activeItem="item.key === 'cities' ? selectedPickupCity : selectedPickupDroppoint" />
              <div class="map-button-wrapper" v-if="
                item.key === 'droppoints' && pickupDroppoints.length > 0 && isPickupCitySelected
              ">
                <img src="/icons/small-icons/location-small.svg" />
                <span class="droppoints-map-opener" @click="handleDroppointsMapOpen('pickup')">{{
                  $t('see_the_map')
                  }}</span>
              </div>
            </div>
          </div>

          <!-- Drop Off selects section -->
          <div class="dropoff-section" style="flex: 1" v-if="deliveryType === 'drop_point'">
            <div class="input-wrapper" v-for="(item, index) in dropoffItems" :key="`dropoff-${String(index)}`">
              <div class="data-title-wrapper"
                v-bind:style="[item.title !== '' ? 'height: 0.938rem' : 'height: 1.813rem']">
                <!-- <p class="data-title">{{ $t(item.title) }}</p> -->
              </div>
              <DropdownComponent ref="dropdownDropOff" :disable="item.key === 'droppoints' && !isDropOffCitySelected"
                v-if="deliveryType === 'drop_point'" :title="$t(item.subtitle)"
                :data="item.key === 'cities' ? cities : deliveryDroppoints" :type="item.type"
                @selectedValue="(value) => handleDropdownSelection(value, item, index)" @click="setDropdownIndex(index)"
                :activeItem="item.key === 'cities' ? selectedDeliveryCity : selectedDropOffDroppoint" />
              <div class="map-button-wrapper" v-if="
                item.key === 'droppoints' &&
                deliveryDroppoints.length > 0 &&
                isDropOffCitySelected
              ">
                <img src="/icons/small-icons/location-small.svg" />
                <span class="droppoints-map-opener" @click="handleDroppointsMapOpen('dropoff')">{{
                  $t('see_the_map')
                  }}</span>
              </div>
            </div>
          </div>

          <div class="dropoff-section" v-if="deliveryType === 'address'">
            <div class="data-title-wrapper">
              <p class="data-title">
                {{ $t('shipment_delivery_city') }}
              </p>
            </div>
            <AddressInformation v-if="deliveryType === 'address'" ref="addressInformation"
              :uniqueId="`address-${arrayIndex}`" :initialAddress="dropOffAddress" :initialCity="dropOffAddressCity"
              :initialApartment="dropOffApartment" :initialZipCode="dropOffZipCode" @updateAddressInfo="handleUpdateAddressInfo" @addressSelectionChanged="isAddressSelected = $event" />
              <span></span>
          </div>
        </div>
      </div>
    </template>
  </CardComponent>
  <DroppointsMap :isDroppointsMapOpen="isDroppointsMapOpen" :droppointData="droppointData" :key="droppointData.length > 0 ? droppointData[0].id : 'empty'"
    @closeModal="handleDroppointsMapClose" @selectDropPoint="handleSelectDropPoint" />
  <PricingModal 
    :isModalShowing="isPricingModalOpen" 
    :droppointType="selectedDroppointType"
    :deliveryType="deliveryType"
    @closeModal="handlePricingModalClose" 
  />
</template>

<script lang="ts">
import { computed, defineComponent, onMounted, ref } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import DropdownComponent from '../../../../../components/Dropdown2/DropdownComponent.vue';
import AddressInformation from './components/AddressInformation/AddressInformation.vue';
import DroppointsMap from '../../components/DroppointsMap/DroppointsMap.vue';
import PricingModal from '../../../../../components/PricingModal/PricingModal.vue';
import { useState } from '../../../../../hooks/useState';
import GoogleAddressInput from '../../../../../components/GoogleInput/GoogleAddressInput.vue';
import data from './data';
import './styles.scss';
import { useStore } from 'vuex';

export default defineComponent({
  name: 'ShipmentInformation',
  components: {
    CardComponent,
    DropdownComponent,
    AddressInformation,
    DroppointsMap,
    PricingModal,
    GoogleAddressInput,
  },
  props: {
    deliveryType: {
      type: String,
      required: true,
    },
    pickupCityId: {
      type: Number,
    },
    pickupCityName: {
      type: String,
    },
    deliveryCityId: {
      type: Number,
      default: null,
    },
    deliveryCityName: {
      type: String,
      daufault: '',
    },
    pickupDroppointId: {
      type: Number,
      default: -1,
    },
    pickupDroppointName: {
      type: String,
    },
    dropOffDroppointId: {
      type: [Number, null],
      default: null,
    },
    dropOffDroppointName: {
      type: String,
    },
    dropOffAddress: {
      type: String,
      default: '',
    },
    dropOffApartment: {
      type: String,
      default: '',
    },
    dropOffAddressCity: {
      type: String,
      default: '',
    },
    dropOffZipCode: {
      type: String,
      default: '',
    },
    arrayIndex: {
      type: Number,
    },
  },
  emits: [
    'update:pickupCityId',
    'update:pickupCityName',
    'update:deliveryCityId',
    'update:deliveryCityName',
    'update:pickupDroppointId',
    'update:pickupDroppointName',
    'update:dropOffDroppointId',
    'update:dropOffDroppointName',
    'update:streetAddress',
    'update:updateDropOffCityName',
    'update:dropOffAddress',
    'update:dropOffApartment',
    'update:dropOffZipCode',
    'update:droppointType', // Add new emit for droppoint type
  ],
  setup(props, { emit }) {
    const [dropdownIndex, setDropdownIndex] = useState(undefined);
    //----- if address selected -----//
    const [address, setAddress] = useState('');
    const [city, setCity] = useState('');

    const isAddressSelected = ref(false);

    const store = useStore();
    const cities = computed(() => {
      return store.getters.getAllCities;
    });
    

    const deliveryType = computed(() => {
      return props.deliveryType;
    });
    const pickupDroppoints = computed(() => {
      return store.getters.getPickupDroppointsByCity;
    });
    // Per-shipment droppoints cache
    const shipmentDroppointsCache = ref({});
    
    const deliveryDroppoints = computed(() => {
      // Get droppoints from per-shipment cache
      const shipmentKey = `deliveryDroppoints_${props.arrayIndex}`;
      return shipmentDroppointsCache.value[shipmentKey] || [];
    });

    onMounted(async () => {
      await store.dispatch('getCities', {
        showAll: false
      });
    });
    const pickupItems = computed(() => data.filter((item) => item.type === 'pickup'));

    const dropoffItems = computed(() => data.filter((item) => item.type === 'drop_off'));

    const handleUpdateAddressInfo = ({ address: newAddress, apartment: newApartment, city: newCity, zip_code: newZipCode }) => {
      setAddress(newAddress);
      emit('update:dropOffAddress', newAddress);
      emit('update:dropOffApartment', newApartment || '');
      setCity(newCity);
      emit('update:deliveryCityName', newCity);
      emit('update:dropOffZipCode', newZipCode);
    };
    return {
      store,
      dropdownIndex,
      setDropdownIndex,
      cities,
      deliveryType,
      pickupDroppoints,
      deliveryDroppoints,
      shipmentDroppointsCache,
      pickupItems,
      dropoffItems,
      handleUpdateAddressInfo,
      address,
      city,
      isAddressSelected,
    };
  },
  data() {
    return {
      data: data,
      isDropdownOpen: false,
      isDroppointsMapOpen: false,
      isPricingModalOpen: false,
      droppointData: [],
      currentDropdownType: '',
      isPickupCitySelected: false,
      isDropOffCitySelected: false,
      selectedPickupCity: this.pickupCityName,
      selectedDeliveryCity: this.deliveryCityName,
      selectedPickupDroppoint: this.pickupDroppointName,
      selectedDropOffDroppoint: this.dropOffDroppointName,
      selectedDroppointType: null,
    };
  },
  async mounted() {
    this.isPickupCitySelected = this.pickupCityId > 0;
    this.isDropOffCitySelected = this.deliveryCityId > 0;

    // Telefone pirmos siuntos informacija atidaroma iš karto (kitos kortelės lieka suskleistos).
    if (this.arrayIndex === 0) {
      this.$nextTick(() => (this.$refs.card as any)?.handleOpenDropdownContent?.());
    }

    // Jei punktai jau parinkti (pvz., tituliniame puslapyje per punktų paiešką),
    // užkrauname tų miestų punktų sąrašus, kad veiktų sąrašai, žemėlapis ir kainos.
    if (this.isPickupCitySelected) {
      await this.store.dispatch('fetchDroppointsByCity', { cityId: this.pickupCityId, type: 'pickup' });
      this.droppointData = this.store.getters.getPickupDroppointsByCity;
    }
    if (this.deliveryType === 'drop_point' && this.isDropOffCitySelected) {
      await this.store.dispatch('fetchDroppointsByCity', { cityId: this.deliveryCityId, type: 'drop_off' });
      const deliveryPoints = this.store.getters.getDeliveryDroppointsByCity || [];
      this.shipmentDroppointsCache[`deliveryDroppoints_${this.arrayIndex}`] = deliveryPoints;

      const chosen = deliveryPoints.find((point) => point.id === this.dropOffDroppointId);
      if (chosen) {
        this.selectedDroppointType = chosen.type;
        this.$emit('update:droppointType', { index: this.arrayIndex, value: chosen.type });
      }
    }
    
    console.log('=== MOUNTED DEBUG ===');
    console.log('Initial selectedDroppointType:', this.selectedDroppointType);
    console.log('Initial canShowPricingButton:', this.canShowPricingButton);
  },

  computed: {
    canShowPricingButton() {
      // Show pricing button when:
      // 1. DROP-OFF droppoint is selected with valid type, OR
      // 2. Delivery type is 'address'
      const canShow = this.deliveryType === 'address' || 
             (this.selectedDroppointType !== null && 
              (this.selectedDroppointType === 'udrop' || this.selectedDroppointType === 'drop_point') &&
              this.selectedDropOffDroppoint !== '');
      
      console.log('=== PRICING BUTTON DEBUG ===');
      console.log('deliveryType:', this.deliveryType);
      console.log('selectedDroppointType:', this.selectedDroppointType);
      console.log('selectedDropOffDroppoint:', this.selectedDropOffDroppoint);
      console.log('canShow:', canShow);
      
      return canShow;
    },
  },

  methods: {
    async handleDropdownSelection(value: any, item: any, index) {
      console.log('=== DROPDOWN SELECTION DEBUG ===');
      console.log('Value received:', value);
      console.log('Item received:', item);
      console.log('Index received:', index);
      console.log('Value type:', value.type);
      
      this.setDropdownIndex(index); //Set index selection
      const type = item.key === 'cities' ? 'city' : 'droppoint';

      // Call the appropriate method based on the type and option type
      if (item.type === 'pickup') {
        await this.handlePickupSelection(value, type);
      } else if (item.type === 'drop_off') {
        await this.handleDropOffSelection(value, type);
      }
    },
    handleSelectDropPoint(dropPoint) {
      this.updateDropdownSelection(dropPoint, this.currentDropdownType);
    },

    updateDropdownSelection(selectedValue: any, type: string) {
      if (type === 'pickup') {
        const dropdownComponent =
          this.$refs.dropdownPickup[this.findDropdownIndexByKey('droppoint-from')];
        if (dropdownComponent) {
          // Directly set values without triggering dropdown open
          dropdownComponent.selectedValue = { id: selectedValue.id, name: selectedValue.name, type: selectedValue.type };
          dropdownComponent.isSelectionEmpty = false;
          dropdownComponent.isOpen = false; // Ensure dropdown is closed
          if (dropdownComponent.setArrowIcon) {
            dropdownComponent.setArrowIcon();
          }
        }
        // Also call the proper selection handler to update internal state
        this.handlePickupSelection(selectedValue, 'droppoint');
      } else if (type === 'dropoff') {
        const dropdownComponent =
          this.$refs.dropdownDropOff[this.findDropdownIndexByKey('droppoint-to')];
        if (dropdownComponent) {
          // Find the full droppoint data from the current droppoint data to get the type
          const fullDroppointData = this.droppointData.find(dp => dp.id === selectedValue.id);
          const droppointType = fullDroppointData?.type || selectedValue.type;
          
          // Directly set values without triggering dropdown open
          dropdownComponent.selectedValue = { id: selectedValue.id, name: selectedValue.name, type: droppointType };
          dropdownComponent.isSelectionEmpty = false;
          dropdownComponent.isOpen = false; // Ensure dropdown is closed
          if (dropdownComponent.setArrowIcon) {
            dropdownComponent.setArrowIcon();
          }
        }
        
        // Find the full droppoint data from the current droppoint data to get the type
        const fullDroppointData = this.droppointData.find(dp => dp.id === selectedValue.id);
        if (fullDroppointData) {
          // Create a complete droppoint object with all necessary properties
          const completeDroppointValue = {
            id: selectedValue.id,
            name: selectedValue.name,
            type: fullDroppointData.type
          };
          // Also call the proper selection handler to update internal state
          this.handleDropOffSelection(completeDroppointValue, 'droppoint');
        }
      }
    },
    findDropdownIndexByKey(key) {
      if (key === 'droppoint-from') {
        return this.pickupItems.findIndex((item) => item.name === key);
      } else if (key === 'droppoint-to') {
        return this.dropoffItems.findIndex((item) => item.name === key);
      }
    },
    async handlePickupSelection(value: any, type: string) {
      if (type === 'city') {
        // Reset pickup droppoint when city changes
        this.$emit('update:pickupDroppointId', -1);
        this.$emit('update:pickupDroppointName', '');
        this.selectedPickupDroppoint = '';
        this.selectedDroppointType = null;
        
        // Clear the pickup droppoint dropdown
        const dropdownComponent = this.$refs.dropdownPickup[this.findDropdownIndexByKey('droppoint-from')];
        if (dropdownComponent) {
          dropdownComponent.setSelectedValue({ id: '', name: '' });
        }
        
        this.$emit('update:pickupCityId', value.id);
        this.$emit('update:pickupCityName', value.name);
        await this.store.dispatch('fetchDroppointsByCity', { cityId: value.id, type: 'pickup' });
        // Show all droppoints on map when city is selected
        const droppointData = this.store.getters.getPickupDroppointsByCity;
        this.droppointData = droppointData;
        this.isPickupCitySelected = true;
      } else if (type === 'droppoint') {
        console.log('Pickup droppoint selected:', value);
        console.log('Value object:', value);
        console.log('Value type:', value.type);
        
        this.$emit('update:pickupDroppointId', value.id);
        this.$emit('update:pickupDroppointName', value.name);
        this.selectedPickupDroppoint = value.name;
        
        // Don't set droppoint type for pickup - pricing button should only show for drop-off
        console.log('Pickup droppoint selected - not setting pricing type');
        
        // Keep all droppoints on map but mark the selected one
        const allDropPoints = this.store.getters.getPickupDroppointsByCity;
        this.droppointData = allDropPoints.map(dp => ({
          ...dp,
          isSelected: dp.id === value.id
        }));
        console.log('Map data updated with selection:', this.droppointData);
      }
    },

    async handleDropOffSelection(value: any, type: string) {
      if (type === 'city') {
        // Reset drop-off droppoint when city changes
        this.$emit('update:dropOffDroppointId', -1);
        this.$emit('update:dropOffDroppointName', '');
        this.selectedDropOffDroppoint = '';
        this.selectedDroppointType = null;
        
        // Emit reset droppoint type to parent component
        this.$emit('update:droppointType', {
          index: this.arrayIndex,
          value: null
        });
        
        // Clear the drop-off droppoint dropdown
        const dropdownComponent = this.$refs.dropdownDropOff[this.findDropdownIndexByKey('droppoint-to')];
        if (dropdownComponent) {
          dropdownComponent.setSelectedValue({ id: '', name: '' });
        }
        
        this.$emit('update:deliveryCityId', value.id);
        this.$emit('update:deliveryCityName', value.name);
        
        // Fetch droppoints for this specific shipment and store in per-shipment cache
        await this.store.dispatch('fetchDroppointsByCity', { cityId: value.id, type: 'drop_off' });
        const droppointData = this.store.getters.getDeliveryDroppointsByCity;
        
        // Store droppoints in per-shipment cache with unique key
        const shipmentKey = `deliveryDroppoints_${this.arrayIndex}`;
        this.shipmentDroppointsCache[shipmentKey] = droppointData;
        
        this.droppointData = droppointData;
        this.isDropOffCitySelected = true;
      } else if (type === 'droppoint') {
        console.log('Drop-off droppoint selected:', value);
        console.log('Value object:', value);
        console.log('Value type:', value.type);
        
        this.$emit('update:dropOffDroppointId', value.id);
        this.$emit('update:dropOffDroppointName', value.name);
        this.selectedDropOffDroppoint = value.name;
        
        // Set the droppoint type for pricing
        this.selectedDroppointType = value.type;
        console.log('Selected droppoint type set to:', this.selectedDroppointType);
        console.log('Can show pricing button:', this.canShowPricingButton);
        
        // Emit the droppoint type to parent component
        this.$emit('update:droppointType', {
          index: this.arrayIndex,
          value: value.type
        });
        
        // Keep all droppoints on map but mark the selected one
        const shipmentKey = `deliveryDroppoints_${this.arrayIndex}`;
        const allDropPoints = this.shipmentDroppointsCache[shipmentKey] || [];
        console.log('All drop points from shipment cache:', allDropPoints);
        
        this.droppointData = allDropPoints.map(dp => ({
          ...dp,
          isSelected: dp.id === value.id
        }));
        console.log('Map data updated with selection:', this.droppointData);
        console.log('droppointData length:', this.droppointData.length);
        console.log('droppointData structure:', JSON.stringify(this.droppointData, null, 2));
      }
    },

    handleDroppointsMapOpen(type) {
      this.currentDropdownType = type;
      
      // Ensure droppointData is set before opening map
      if (type === 'pickup') {
        // For pickup, get droppoints from store
        if (this.isPickupCitySelected && this.pickupDroppoints.length > 0) {
          this.droppointData = this.pickupDroppoints.map(dp => ({
            ...dp,
            isSelected: dp.id === this.pickupDroppointId
          }));
        }
      } else if (type === 'dropoff') {
        // For dropoff, get from shipment cache
        const shipmentKey = `deliveryDroppoints_${this.arrayIndex}`;
        const cachedDroppoints = this.shipmentDroppointsCache[shipmentKey] || [];
        
        if (this.isDropOffCitySelected && cachedDroppoints.length > 0) {
          this.droppointData = cachedDroppoints.map(dp => ({
            ...dp,
            isSelected: dp.id === this.dropOffDroppointId
          }));
        } else if (this.isDropOffCitySelected) {
          // If cache is empty but city is selected, fetch from store
          const storeDroppoints = this.store.getters.getDeliveryDroppointsByCity || [];
          this.droppointData = storeDroppoints.map(dp => ({
            ...dp,
            isSelected: dp.id === this.dropOffDroppointId
          }));
        }
      }
      
      console.log('Opening map with type:', type);
      console.log('droppointData length:', this.droppointData.length);
      console.log('droppointData:', this.droppointData);
      
      this.isDroppointsMapOpen = true;
    },
    handleDroppointsMapClose() {
      this.isDroppointsMapOpen = false;
    },

    handlePricingModalOpen() {
      this.isPricingModalOpen = true;
    },

    handlePricingModalClose() {
      this.isPricingModalOpen = false;
    },

    getPricingButtonText() {
      if (this.selectedDroppointType === 'udrop') {
        return this.$t('view_udrop_prices');
      } else if (this.selectedDroppointType === 'drop_point') {
        return this.$t('view_droppoint_prices');
      }
      return this.$t('view_prices');
    },
    validateOnFormSubmit() {
      let isPickupValid = true;

      // For both delivery types, pickupDroppointId is required
      if (this.pickupCityId === -1 || this.pickupDroppointId === -1) {
        isPickupValid = false;
      }
      
      // Only validate dropOffDroppointId for drop point delivery
      if (this.deliveryType !== 'address' && this.dropOffDroppointId === -1) {
        isPickupValid = false;
      }
      
      let isDropOffValid = true;
      if (this.deliveryType === 'address') {
        // For address delivery, validate address field
        const addressNotEmpty = this.dropOffAddress && this.dropOffAddress.trim().length > 0;
        
        // Safely validate addressInformation if ref exists
        if (this.$refs.addressInformation && Array.isArray(this.$refs.addressInformation)) {
          try {
            this.$refs.addressInformation.forEach((addressInfo) => {
              if (addressInfo && typeof addressInfo.handleFormSubmit === 'function') {
                if (!addressInfo.handleFormSubmit()) {
                  isDropOffValid = false;
                }
              }
            });
          } catch (error) {
            console.error('Address validation error:', error);
            isDropOffValid = false;
          }
        }
        
        isDropOffValid = isDropOffValid && addressNotEmpty;
      } else {
        // For drop point delivery, validate dropdowns safely
        if (this.$refs.dropdownPickup && Array.isArray(this.$refs.dropdownPickup)) {
          try {
            this.$refs.dropdownPickup.forEach((dropdown) => {
              if (dropdown && typeof dropdown.isValueSelected === 'function') {
                if (!dropdown.isValueSelected()) {
                  isDropOffValid = false;
                }
              }
            });
          } catch (error) {
            console.error('Pickup dropdown validation error:', error);
            isDropOffValid = false;
          }
        }
        
        if (this.$refs.dropdownDropOff && Array.isArray(this.$refs.dropdownDropOff)) {
          try {
            this.$refs.dropdownDropOff.forEach((dropoffDropdown) => {
              if (dropoffDropdown && typeof dropoffDropdown.isValueSelected === 'function') {
                if (!dropoffDropdown.isValueSelected()) {
                  isDropOffValid = false;
                }
              }
            });
          } catch (error) {
            console.error('Dropoff dropdown validation error:', error);
            isDropOffValid = false;
          }
        }
      }
      
      return isPickupValid && isDropOffValid;
    },
  },
  watch: {
    pickupCityName(newVal) {
      this.selectedPickupCity = newVal || '';
    },
    deliveryCityName(newVal) {
      this.selectedDeliveryCity = newVal || '';
    },
    pickupDroppointName(newVal) {
      this.selectedPickupDroppoint = newVal || '';
    },
    pickupDroppointId(newVal) {
      // Clear pickup droppoint display when ID is reset to null
      if (newVal === null || newVal === undefined) {
        this.selectedPickupDroppoint = '';
      } else if (newVal !== -1 && newVal !== null) {
        // Clear validation error when valid value is selected
        if (this.$refs.dropdownPickup && Array.isArray(this.$refs.dropdownPickup)) {
          this.$refs.dropdownPickup.forEach((dropdown) => {
            if (dropdown && typeof dropdown.clearValidationError === 'function') {
              dropdown.clearValidationError();
            }
          });
        }
      }
    },
    dropOffDroppointId(newVal, oldVal) {
      if (newVal !== oldVal) {
        if (newVal === null || newVal === undefined) {
          // Clear drop-off droppoint display when ID is reset to null
          this.selectedDropOffDroppoint = '';
        } else if (newVal && this.dropOffDroppointName) {
          this.selectedDropOffDroppoint = this.dropOffDroppointName;
          // Clear validation error when valid value is selected
          if (this.$refs.dropdownDropOff && Array.isArray(this.$refs.dropdownDropOff)) {
            this.$refs.dropdownDropOff.forEach((dropdown) => {
              if (dropdown && typeof dropdown.clearValidationError === 'function') {
                dropdown.clearValidationError();
              }
            });
          }
        }
      }
    },
    dropOffDroppointName(newVal, oldVal) {
      if (newVal !== oldVal && newVal) {
        this.selectedDropOffDroppoint = newVal;
      } else if (!newVal) {
        this.selectedDropOffDroppoint = '';
      }
    },
    deliveryType(newVal, oldVal) {
      // Clear shipment weight and price when delivery type changes
      if (newVal !== oldVal) {
        this.$emit('clearShipmentData', { index: this.arrayIndex });
      }
    }
  },
});
</script>
