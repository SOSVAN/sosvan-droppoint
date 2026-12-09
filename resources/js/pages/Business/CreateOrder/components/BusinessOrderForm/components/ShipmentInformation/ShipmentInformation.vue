<template>
  <div class="business-shipment-info-wrapper">
    <div class="business-shipment-info-card">
      <div class="business-shipment-info-content">
        <div class="business-title-wrapper">
          <p class="title">{{ $t('shipment_transportation_info') }}</p>
          
          <button 
            v-if="canShowPricingButton"
            @click="handlePricingModalOpen"
            class="pricing-button"
          >
            {{ getPricingButtonText() }}
          </button>
        </div>
        
        <div class="business-flex-container">
          <!-- Pickup selects section -->
          <div class="pickup-section" style="flex: 1">
            <!-- Show pickup city and droppoint selection when pickup preference is drop_point -->
            <div v-if="pickupPreference === 'drop_point'" class="pickup-dropdowns">
              <div class="business-input-wrapper" v-for="(item, index) in pickupItems" :key="`pickup-${index}`" style="flex: 1">
                <!-- <div class="business-data-title-wrapper">
                  <p class="data-title">{{  }}</p>
                </div> -->
                <DropdownComponent 
                  ref="dropdownPickup" 
                  :disable="item.key === 'droppoints' && !isPickupCitySelected"
                  :title="$t(item.subtitle)"
                  :data="item.key === 'cities' ? cities : pickupDroppoints"
                  :loading="item.key === 'droppoints' && isLoadingPickupDroppoints"
                  :error="getDropdownErrorMessage(item.key, 'pickup')"
                  @selectedValue="(value) => handleDropdownSelection(value, item, index)" 
                  @click="setDropdownIndex(index)"
                  :activeItem="item.key === 'cities' ? selectedPickupCity : selectedPickupDroppoint" 
                />
                <div class="map-button-wrapper" v-if="item.key === 'droppoints' && pickupDroppoints.length > 0 && isPickupCitySelected && !isLoadingPickupDroppoints">
                  <img src="/icons/small-icons/location-small.svg" />
                  <span class="droppoints-map-opener" @click="handleDroppointsMapOpen('pickup')">
                    {{ $t('see_the_map') }}
                  </span>
                </div>
              </div>
            </div>
            
            <!-- Show office pickup info when pickup preference is office -->
            <div v-else-if="pickupPreference === 'office'" class="office-pickup-info">
              
            <AddressInformation 
              ref="officeAddressInformation"
              :uniqueId="`office-address-business-${props.shipmentIndex || 0}`" 
              :initialAddress="officeAddress" 
              :initialCity="officeAddressCity"
              :initialZipCode="officeAddressZipCode" 
              :hasValidationError="props.hasValidationError"
              :deliveryType="props.deliveryType"
              @updateAddressInfo="handleUpdateOfficeAddressInfo" 
              @addressSelectionChanged="isOfficeAddressSelected = $event" 
            />
            </div>
          </div>

          <!-- Drop Off selects section for drop_point delivery -->
          <div class="dropoff-section" style="flex: 1" v-if="deliveryType === 'drop_point'">
            <div class="business-input-wrapper" v-for="(item, index) in dropoffItems" :key="`dropoff-${index}`">
              
              <DropdownComponent 
                ref="dropdownDropOff" 
                :disable="item.key === 'droppoints' && !isDropOffCitySelected"
                :title="$t(item.subtitle)"
                :data="item.key === 'cities' ? deliveryCities : deliveryDroppoints" 
                :type="item.type"
                :loading="item.key === 'droppoints' && isLoadingDeliveryDroppoints"
                :error="getDropdownErrorMessage(item.key, 'delivery')"
                @selectedValue="(value) => handleDropdownSelection(value, item, index)" 
                @click="setDropdownIndex(index)"
                :activeItem="item.key === 'cities' ? selectedDeliveryCity : selectedDropOffDroppoint" 
              />
              <div class="map-button-wrapper" v-if="item.key === 'droppoints' && deliveryDroppoints.length > 0 && isDropOffCitySelected && !isLoadingDeliveryDroppoints">
                <img src="/icons/small-icons/location-small.svg" />
                <span class="droppoints-map-opener" @click="handleDroppointsMapOpen('dropoff')">
                  {{ $t('see_the_map') }}
                </span>
              </div>
            </div>
          </div>

          <!-- Address delivery section for address delivery -->
          <div class="dropoff-section" v-if="deliveryType === 'address'">
            <div class="data-title-wrapper">
              <p class="data-title">{{ $t('shipment_delivery_city') }}</p>
            </div>
            <AddressInformation 
              ref="addressInformation"
              :uniqueId="`address-business-${props.shipmentIndex || 0}`" 
              :initialAddress="dropOffAddress" 
              :initialApartment="dropOffApartment"
              :initialCity="dropOffAddressCity"
              :initialZipCode="dropOffZipCode" 
              :hasValidationError="props.hasValidationError"
              :deliveryType="props.deliveryType"
              @updateAddressInfo="handleUpdateAddressInfo" 
              @addressSelectionChanged="isAddressSelected = $event" 
            />
          </div>

          <!-- UDrop delivery section for udrop delivery -->
          <div class="dropoff-section" style="flex: 1" v-if="deliveryType === 'udrop'">
            <div class="business-input-wrapper" v-for="(item, index) in udropItems" :key="`udrop-${index}`">
              
              <DropdownComponent 
                ref="dropdownUDrop" 
                :disable="item.key === 'udrops' && !isUDropCitySelected"
                :title="$t(item.subtitle)"
                :data="item.key === 'cities' ? deliveryCities : deliveryDroppoints" 
                :type="item.type"
                :loading="item.key === 'udrops' && isLoadingUdropDroppoints"
                :error="getDropdownErrorMessage(item.key, 'udrop')"
                @selectedValue="(value) => handleDropdownSelection(value, item, index)" 
                @click="setDropdownIndex(index)"
                :activeItem="item.key === 'cities' ? selectedDeliveryCity : selectedUDropDroppoint" 
              />
              <div class="map-button-wrapper" v-if="item.key === 'udrops' && deliveryDroppoints.length > 0 && isUDropCitySelected && !isLoadingUdropDroppoints">
                <img src="/icons/small-icons/location-small.svg" />
                <span class="droppoints-map-opener" @click="handleDroppointsMapOpen('udrop')">
                  {{ $t('see_the_map') }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  
  <DroppointsMap 
    :isDroppointsMapOpen="isDroppointsMapOpen" 
    :droppointData="droppointData" 
    :key="droppointData.length > 0 ? droppointData[0].id : 'empty'"
    @closeModal="handleDroppointsMapClose" 
    @selectDropPoint="handleSelectDropPoint" 
  />
  
  <!-- Pricing Modal -->
  <PricingModal 
    :isModalShowing="isPricingModalOpen"
    :droppointType="selectedDroppointType"
    :deliveryType="deliveryType"
    :pickupPreference="pickupPreference"
    @closeModal="handlePricingModalClose"
  />
  </div>
</template>

<script setup lang="ts">
import { computed, defineComponent, onMounted, ref, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import { useStore } from 'vuex'
import DropdownComponent from '../../../../../../../components/Dropdown2/DropdownComponent.vue'
import AddressInformation from './components/AddressInformation/AddressInformation.vue'
import DroppointsMap from '../../../../../../../pages/Sender/newOrder/components/DroppointsMap/DroppointsMap.vue'
import PricingModal from '../../../../../../../components/PricingModal/PricingModal.vue'
import './styles.scss'
// import data from './data'

const { t } = useI18n()
const store = useStore()

// Get business office address from store
const businessOfficeAddress = computed(() => {
  // TODO: Get from store or API
  return ''
})

const props = defineProps<{
  pickupPreference: string
  deliveryType: string
  pickupCityId: number
  pickupCityName: string
  deliveryCityId: number
  deliveryCityName: string
  pickupDroppointId: number
  pickupDroppointName: string
  dropOffDroppointId: number
  dropOffDroppointName: string
  dropOffAddress: string
  dropOffApartment: string
  dropOffAddressCity: string
  dropOffZipCode: string
  droppointType: string | null
  officeAddress: string
  officeAddressCity: string
  officeAddressZipCode: string
  shipmentIndex?: number
  hasValidationError?: boolean
}>()

const emit = defineEmits<{
  'update:pickupCityId': [value: number]
  'update:pickupCityName': [value: string]
  'update:deliveryCityId': [value: number]
  'update:deliveryCityName': [value: string]
  'update:pickupDroppointId': [value: number]
  'update:pickupDroppointName': [value: string]
  'update:dropOffDroppointId': [value: number]
  'update:dropOffDroppointName': [value: string]
  'update:dropOffAddress': [value: string]
  'update:dropOffApartment': [value: string]
  'update:dropOffAddressCity': [value: string]
  'update:dropOffZipCode': [value: string]
  'update:droppointType': [value: any]
  'update:officeAddress': [value: string]
  'update:officeAddressCity': [value: string]
  'update:officeAddressZipCode': [value: string]
}>()

// State
const isDroppointsMapOpen = ref(false)
const droppointData = ref([])
const isAddressSelected = ref(false)
const isOfficeAddressSelected = ref(false)
const dropdownIndex = ref(0)
const isPricingModalOpen = ref(false)
const selectedDroppointType = ref(null)
const currentMapType = ref('pickup') // Track which map type is currently open

// Loading states
const isLoadingPickupDroppoints = ref(false)
const isLoadingDeliveryDroppoints = ref(false)
const isLoadingUdropDroppoints = ref(false)

// Refs for dropdown components
const dropdownPickup = ref()
const dropdownDropOff = ref()
const dropdownUDrop = ref()

// Computed properties
const cities = computed(() => {
  return store.getters.getAllCities || []
})

// Cities based on delivery type - filter cities that have appropriate drop points
const deliveryCities = computed(() => {
  const allCities = store.getters.getAllCities || []
  
  if (props.deliveryType === 'drop_point') {
    // For drop_point delivery - show only cities that have regular drop points
    return store.getters.getCitiesWithDropPoints || []
  } else if (props.deliveryType === 'udrop') {
    // For udrop delivery - show only cities that have UDrop drop points
    return store.getters.getCitiesWithUdrop || []
  } else {
    // For address delivery - show all cities
    return allCities
  }
})

const deliveryType = computed(() => {
  return props.deliveryType
})

const pickupDroppoints = computed(() => {
  return store.getters.getPickupDroppointsByCity || []
})

// Droppoints based on delivery type
const deliveryDroppoints = computed(() => {
  if (props.deliveryType === 'drop_point') {
    const allDroppoints = store.getters.getDeliveryDroppointsByCity || []
    return allDroppoints.filter(droppoint => droppoint.type === 'drop_point')
  } else if (props.deliveryType === 'udrop') {
    return store.getters.getUdropDroppointsByCity || []
  } else {
    return []
  }
})

const selectedPickupCity = computed(() => {
  const city = cities.value.find(city => city.id === props.pickupCityId)
  return city ? city.name : null
})

const selectedPickupDroppoint = computed(() => {
  const droppoint = pickupDroppoints.value.find(droppoint => droppoint.id === props.pickupDroppointId)
  return droppoint ? droppoint.name : null
})

const selectedDeliveryCity = computed(() => {
  const city = cities.value.find(city => city.id === props.deliveryCityId)
  return city ? city.name : null
})

const selectedDropOffDroppoint = computed(() => {
  const droppoint = deliveryDroppoints.value.find(droppoint => droppoint.id === props.dropOffDroppointId)
  return droppoint ? droppoint.name : null
})

const selectedUDropDroppoint = computed(() => {
  const droppoint = deliveryDroppoints.value.find(droppoint => droppoint.id === props.dropOffDroppointId)
  return droppoint ? droppoint.name : null
})

const isPickupCitySelected = computed(() => {
  return props.pickupCityId !== -1 && props.pickupCityId !== null
})

const isDropOffCitySelected = computed(() => {
  return props.deliveryCityId !== -1 && props.deliveryCityId !== null
})

const isUDropCitySelected = computed(() => {
  return props.deliveryCityId !== -1 && props.deliveryCityId !== null
})

// Pricing computed properties
const canShowPricingButton = computed(() => {
  // Show pricing button when delivery type is selected
  return props.deliveryType && props.deliveryType !== '';
})

const getPricingButtonText = () => {
  if (props.deliveryType === 'address') {
    return t('address_pricing')
  } else if (props.deliveryType === 'udrop') {
    return t('udrop_pricing')
  } else if (props.deliveryType === 'drop_point') {
    return t('droppoint_pricing')
  }
  return t('our_shipping_prices')
}

const pickupItems = computed(() => {
  return [
    {
      title: 'pickup_city',
      subtitle: 'select_pickup_city',
      key: 'cities',
      type: 'pickup'
    },
    {
      title: 'pickup_droppoint',
      subtitle: 'select_pickup_droppoint',
      key: 'droppoints',
      type: 'pickup'
    }
  ]
})

const dropoffItems = computed(() => {
  return [
    {
      title: 'delivery_city',
      subtitle: 'select_delivery_city',
      key: 'cities',
      type: 'delivery'
    },
    {
      title: 'delivery_droppoint',
      subtitle: 'select_delivery_droppoint',
      key: 'droppoints',
      type: 'delivery'
    }
  ]
})

const udropItems = computed(() => {
  return [
    {
      title: 'delivery_city',
      subtitle: 'select_delivery_city',
      key: 'cities',
      type: 'delivery'
    },
    {
      title: 'udrop_delivery',
      subtitle: 'select_udrop_droppoint',
      key: 'udrops',
      type: 'udrop'
    }
  ]
})

// Methods
const handleDropdownSelection = async (value: any, item: any, index: number) => {
  setDropdownIndex(index)
  
  if (item.key === 'cities') {
    if (item.type === 'pickup') {
      emit('update:pickupCityId', value.id)
      emit('update:pickupCityName', value.name)
      // Reset pickup droppoint when city changes
      emit('update:pickupDroppointId', -1)
      emit('update:pickupDroppointName', '')
      
      // Load pickup droppoints for selected city
      isLoadingPickupDroppoints.value = true
      try {
        await store.dispatch('fetchDroppointsByCity', { cityId: value.id, type: 'pickup' })
        console.log('Pickup droppoints loaded for city:', value.name)
      } catch (error) {
        console.error('Error loading pickup droppoints:', error)
      } finally {
        isLoadingPickupDroppoints.value = false
      }
    } else if (item.type === 'delivery') {
      // Check if this is for udrop section
      const isUdropSection = props.deliveryType === 'udrop'
      
      emit('update:deliveryCityId', value.id)
      emit('update:deliveryCityName', value.name)
      // Reset delivery droppoint when city changes
      emit('update:dropOffDroppointId', -1)
      emit('update:dropOffDroppointName', '')
      
      // Load delivery droppoints for selected city
      if (isUdropSection) {
        isLoadingUdropDroppoints.value = true
      } else {
        isLoadingDeliveryDroppoints.value = true
      }
      
      try {
        if (isUdropSection) {
          // Load udrop droppoints for udrop section
          await store.dispatch('fetchUdropDroppointsByCity', { cityId: value.id })
          console.log('Udrop droppoints loaded for city:', value.name)
        } else {
          // Load drop_point droppoints for regular delivery
          await store.dispatch('fetchDroppointsByCity', { cityId: value.id, type: 'drop_off' })
          console.log('Delivery droppoints loaded for city:', value.name)
        }
      } catch (error) {
        console.error('Error loading delivery droppoints:', error)
      } finally {
        if (isUdropSection) {
          isLoadingUdropDroppoints.value = false
        } else {
          isLoadingDeliveryDroppoints.value = false
        }
      }
    }
  } else if (item.key === 'droppoints') {
    if (item.type === 'pickup') {
      emit('update:pickupDroppointId', value.id)
      emit('update:pickupDroppointName', value.name)
    } else {
      emit('update:dropOffDroppointId', value.id)
      emit('update:dropOffDroppointName', value.name)
      
      // Set droppoint type for pricing
      selectedDroppointType.value = value.type
      emit('update:droppointType', { value: value.type })
    }
  } else if (item.key === 'udrops') {
    emit('update:dropOffDroppointId', value.id)
    emit('update:dropOffDroppointName', value.name)
    
    // Set droppoint type for pricing
    selectedDroppointType.value = value.type
    emit('update:droppointType', { value: value.type })
  }
}

const setDropdownIndex = (index: number) => {
  dropdownIndex.value = index
}

const handleDroppointsMapOpen = async (type: 'pickup' | 'dropoff' | 'udrop') => {
  currentMapType.value = type // Track which map type is open
  let droppoints = []
  
  if (type === 'pickup') {
    // Check if city is selected and droppoints are loaded
    if (!isPickupCitySelected.value) {
      console.warn('Cannot open map: pickup city not selected')
      return
    }
    
    droppoints = pickupDroppoints.value || []
    
    // If no droppoints, try to load them
    if (droppoints.length === 0 && props.pickupCityId > 0) {
      isLoadingPickupDroppoints.value = true
      try {
        await store.dispatch('fetchDroppointsByCity', { cityId: props.pickupCityId, type: 'pickup' })
        droppoints = store.getters.getPickupDroppointsByCity || []
      } catch (error) {
        console.error('Error loading pickup droppoints:', error)
      } finally {
        isLoadingPickupDroppoints.value = false
      }
    }
    
    // Mark selected pickup droppoint
    droppointData.value = droppoints.map(dp => ({
      ...dp,
      isSelected: dp.id === props.pickupDroppointId
    }))
  } else if (type === 'dropoff') {
    // Check if city is selected
    if (!isDropOffCitySelected.value) {
      console.warn('Cannot open map: delivery city not selected')
      return
    }
    
    droppoints = deliveryDroppoints.value || []
    
    // If no droppoints, try to load them
    if (droppoints.length === 0 && props.deliveryCityId > 0) {
      isLoadingDeliveryDroppoints.value = true
      try {
        await store.dispatch('fetchDroppointsByCity', { cityId: props.deliveryCityId, type: 'drop_off' })
        droppoints = store.getters.getDeliveryDroppointsByCity || []
        // Filter only drop_point type for dropoff
        droppoints = droppoints.filter(dp => dp.type === 'drop_point')
      } catch (error) {
        console.error('Error loading delivery droppoints:', error)
      } finally {
        isLoadingDeliveryDroppoints.value = false
      }
    }
    
    // Mark selected dropoff droppoint
    droppointData.value = droppoints.map(dp => ({
      ...dp,
      isSelected: dp.id === props.dropOffDroppointId
    }))
  } else if (type === 'udrop') {
    // Check if city is selected
    if (!isUDropCitySelected.value) {
      console.warn('Cannot open map: udrop city not selected')
      return
    }
    
    droppoints = deliveryDroppoints.value || []
    
    // If no droppoints, try to load them
    if (droppoints.length === 0 && props.deliveryCityId > 0) {
      isLoadingUdropDroppoints.value = true
      try {
        await store.dispatch('fetchUdropDroppointsByCity', { cityId: props.deliveryCityId })
        droppoints = store.getters.getUdropDroppointsByCity || []
      } catch (error) {
        console.error('Error loading udrop droppoints:', error)
      } finally {
        isLoadingUdropDroppoints.value = false
      }
    }
    
    // Mark selected udrop droppoint
    droppointData.value = droppoints.map(dp => ({
      ...dp,
      isSelected: dp.id === props.dropOffDroppointId
    }))
  } else {
    droppointData.value = []
  }
  
  console.log('=== BUSINESS MAP OPEN DEBUG ===')
  console.log('Map type:', type)
  console.log('Current map type set to:', currentMapType.value)
  console.log('Droppoints count:', droppoints.length)
  console.log('DroppointData length:', droppointData.value.length)
  console.log('DroppointData sample:', droppointData.value.slice(0, 2))
  console.log('Selected ID (pickup):', props.pickupDroppointId)
  console.log('Selected ID (dropoff):', props.dropOffDroppointId)
  console.log('City ID (delivery):', props.deliveryCityId)
  
  isDroppointsMapOpen.value = true
}

const handleDroppointsMapClose = () => {
  isDroppointsMapOpen.value = false
}

const handleSelectDropPoint = (droppoint: any) => {
  console.log('=== BUSINESS MAP SELECTION DEBUG ===')
  console.log('Current map type:', currentMapType.value)
  console.log('Selected droppoint:', droppoint)
  
  if (currentMapType.value === 'pickup') {
    // Pickup droppoint
    emit('update:pickupDroppointId', droppoint.id)
    emit('update:pickupDroppointName', droppoint.name)
    
    // Update dropdown component
    updateDropdownSelection(droppoint, 'pickup')
  } else if (currentMapType.value === 'dropoff' || currentMapType.value === 'udrop') {
    // Delivery droppoint or UDrop
    emit('update:dropOffDroppointId', droppoint.id)
    emit('update:dropOffDroppointName', droppoint.name)
    
    // Set droppoint type for pricing
    if (droppoint.type) {
      emit('update:droppointType', { value: droppoint.type })
    }
    
    // Update dropdown component
    updateDropdownSelection(droppoint, 'dropoff')
  }
  handleDroppointsMapClose()
}

const updateDropdownSelection = (selectedValue: any, type: string) => {
  // Find the full droppoint data to get the type
  const fullDroppointData = droppointData.value.find(dp => dp.id === selectedValue.id)
  const droppointType = fullDroppointData?.type || selectedValue.type || null
  
  console.log('=== BUSINESS MAP SELECTION DEBUG ===')
  console.log('selectedValue:', selectedValue)
  console.log('fullDroppointData:', fullDroppointData)
  console.log('droppointType:', droppointType)
  console.log('type:', type)
  
  if (type === 'pickup') {
    const dropdownComponent = dropdownPickup.value?.[1] // Index 1 is droppoint dropdown
    if (dropdownComponent) {
      // Directly set the selected value without triggering events
      dropdownComponent.selectedValue = { id: selectedValue.id, name: selectedValue.name, type: droppointType }
      dropdownComponent.isSelectionEmpty = false
      console.log('Updated pickup dropdown:', dropdownComponent.selectedValue)
    }
  } else if (type === 'dropoff') {
    // For dropoff, we need to determine which dropdown to update based on delivery type
    let dropdownComponent
    if (props.deliveryType === 'drop_point') {
      dropdownComponent = dropdownDropOff.value?.[1] // Index 1 is droppoint dropdown
    } else if (props.deliveryType === 'udrop') {
      dropdownComponent = dropdownUDrop.value?.[1] // Index 1 is udrop dropdown
    }
    
    if (dropdownComponent) {
      // Directly set the selected value without triggering events
      dropdownComponent.selectedValue = { id: selectedValue.id, name: selectedValue.name, type: droppointType }
      dropdownComponent.isSelectionEmpty = false
      console.log('Updated dropoff dropdown:', dropdownComponent.selectedValue)
    }
  }
}

const handleUpdateAddressInfo = (addressInfo: any) => {
  emit('update:dropOffAddress', addressInfo.address)
  emit('update:dropOffApartment', addressInfo.apartment || '')
  emit('update:dropOffAddressCity', addressInfo.city)
  emit('update:dropOffZipCode', addressInfo.zipCode)
  isAddressSelected.value = !!addressInfo.address && !!addressInfo.city
}

const handleUpdateOfficeAddressInfo = (addressInfo: any) => {
  emit('update:officeAddress', addressInfo.address)
  emit('update:officeAddressCity', addressInfo.city)
  emit('update:officeAddressZipCode', addressInfo.zipCode)
  isOfficeAddressSelected.value = !!addressInfo.address && !!addressInfo.city
}

// Pricing modal methods
const handlePricingModalOpen = () => {
  // Set droppoint type based on delivery type
  if (props.deliveryType === 'udrop') {
    selectedDroppointType.value = 'udrop'
  } else if (props.deliveryType === 'drop_point') {
    selectedDroppointType.value = 'drop_point'
  } else {
    selectedDroppointType.value = null
  }
  
  isPricingModalOpen.value = true
}

const handlePricingModalClose = () => {
  isPricingModalOpen.value = false
}

// Watch for delivery type changes and clear selections
watch(() => props.deliveryType, (newType, oldType) => {
  if (newType !== oldType && oldType) {
    console.log('Delivery type changed from', oldType, 'to', newType, '- clearing selections')
    
    // Clear delivery city and droppoint selections
    emit('update:deliveryCityId', -1)
    emit('update:deliveryCityName', '')
    emit('update:dropOffDroppointId', -1)
    emit('update:dropOffDroppointName', '')
    emit('update:dropOffAddress', '')
    emit('update:dropOffApartment', '')
    emit('update:dropOffZipCode', '')
    emit('update:droppointType', { value: null })
  }
})

// Load data on mount
onMounted(async () => {
  try {
    // Load tik aktyvių drop point miestų sąrašą, kad neatvaizduotų tuščių miestų
    await store.dispatch('getCities', { showAll: false })
    await store.dispatch('fetchAllDropPointsByType')
    console.log('Cities and drop points loaded for filtering')
  } catch (error) {
    console.error('Error loading data:', error)
  }
})

// Watch for hasValidationError prop changes
watch(() => props.hasValidationError, (newValue) => {
  // Re-render component when validation state changes
}, { immediate: true })

const getDropdownErrorMessage = (key: string, type: 'pickup' | 'delivery' | 'udrop') => {
  // Only show errors if hasValidationError is true (form was submitted)
  if (!props.hasValidationError) {
    return ''
  }
  
  // Smart logic - only validate fields that should be filled based on selected options
  switch (key) {
    case 'cities':
      if (type === 'pickup') {
        // Only validate pickup city if pickup preference is drop_point
        if (props.pickupPreference === 'drop_point' && props.pickupCityId === -1) {
          console.log('Returning pickup city error')
          return 'Prašome pasirinkti paėmimo miestą'
        }
      } else if (type === 'delivery' || type === 'udrop') {
        // Only validate delivery city if delivery type is drop_point or udrop
        if ((props.deliveryType === 'drop_point' || props.deliveryType === 'udrop') && props.deliveryCityId === -1) {
          console.log('Returning delivery city error')
          return 'Prašome pasirinkti pristatymo miestą'
        }
      }
      break
    case 'droppoints':
      if (type === 'pickup') {
        // Only validate pickup droppoint if pickup preference is drop_point
        if (props.pickupPreference === 'drop_point' && props.pickupDroppointId === -1) {
          console.log('Returning pickup droppoint error')
          return 'Prašome pasirinkti paėmimo punktą'
        }
      } else if (type === 'delivery') {
        // Only validate delivery droppoint if delivery type is drop_point
        if (props.deliveryType === 'drop_point' && props.dropOffDroppointId === -1) {
          console.log('Returning delivery droppoint error')
          return 'Prašome pasirinkti pristatymo punktą'
        }
      }
      break
    case 'udrops':
      if (type === 'udrop') {
        // Only validate udrop if delivery type is udrop
        if (props.deliveryType === 'udrop' && props.dropOffDroppointId === -1) {
          console.log('Returning udrop error')
          return 'Prašome pasirinkti UDrop punktą'
        }
      }
      break
  }
  
  // console.log('No error for key:', key, 'type:', type)
  return ''
}

</script>

<style scoped>
.office-pickup-info {
  display: flex;
  flex-direction: column;
  height: 100%;
}

.office-pickup-info .data-title-wrapper {
  margin-bottom: 1rem;
}

.dropoff-section {
  display: flex;
  flex-direction: column;
  height: 100%;
}

.dropoff-section .data-title-wrapper {
  margin-bottom: 1rem;
}

/* Ensure both sections have the same vertical alignment */
.flex-container {
  display: flex;
  align-items: flex-start;
}

.pickup-section,
.dropoff-section {
  display: flex;
  flex-direction: column;
  align-items: stretch;
}
</style>
