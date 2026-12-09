<template>
  <div class="address-information">

    <!-- Loading state for office address -->
    <div v-if="isOfficeAddress && isLoadingWarehouses" class="loading-section">
      <div class="loading-spinner">
        <div class="spinner"></div>
      </div>
    </div>

    <!-- Radio buttons section (only show if this is office address and user has warehouses) -->
    <div v-else-if="isOfficeAddress && hasWarehouses" class="radio-section">
      <div class="radio-group">
        <label class="radio-label">
          <input 
            type="radio" 
            :name="`office-address-${uniqueId}`"
            value="new"
            v-model="selectedOption"
            @change="handleOptionChange"
          />
          <span class="radio-text">{{ $t('enter_new_address') }}</span>
        </label>
        
        <label class="radio-label">
          <input 
            type="radio" 
            :name="`office-address-${uniqueId}`"
            value="existing"
            v-model="selectedOption"
            @change="handleOptionChange"
          />
          <span class="radio-text">{{ $t('select_from_warehouses') }}</span>
        </label>
      </div>
    </div>

    <!-- New address input section -->
    <div v-if="!isOfficeAddress || (!hasWarehouses && !isLoadingWarehouses) || selectedOption === 'new'" class="address-inputs">
      <div class="input-group">
        <GoogleAddressInput 
          :placeholder="$t('enter_delivery_address')"
          :translation="$t('address')"
          :msg="getAddressValidationMessage()"
          :uniqueId="uniqueId"
          @updateAddressData="handleAddressData"
          :initialAddress="initialAddress"
          @addressSelected="handleAddressSelection"
          @updateValidationMessage="handleValidationMessage"
        />
      </div>

      <div v-if="shouldShowApartmentInput" class="input-group apartment-field">
        <label class="input-label apartment-field__label">{{ $t('apartment') }}</label>
        <InputComponent
          name-input="apartment"
          data-type="text"
          :placeholder="$t('enter_apartment')"
          v-model:data="addressData.apartment"
          @input="updateAddressInfo"
        />
      </div>
      
      <div class="input-row">
        <div class="input-group">
          <label class="input-label">{{ $t('city') }}</label>
          <InputComponent 
            ref="cityInput"
            name-input="city"
            data-type="text"
            :placeholder="$t('enter_city')"
            v-model:data="addressData.city"
            @input="updateAddressInfo"
            :msg="getCityValidationMessage()"
          />
        </div>
        
        <div class="input-group">
          <label class="input-label">{{ $t('zip_code') }}</label>
          <InputComponent 
            name-input="zipCode"
            data-type="text"
            :placeholder="$t('enter_zip_code')"
            v-model:data="addressData.zipCode"
            @input="updateAddressInfo"
            :msg="getZipCodeValidationMessage()"
          />
        </div>
      </div>
      
      <!-- Save button (only show if this is office address, user is entering new address, and address is valid) -->
      <div v-if="isOfficeAddress && selectedOption === 'new' && isAddressValid && !isAddressFromWarehouse" class="save-button-section">
        <ButtonComponent 
          @click="saveWarehouseAddress"
          :btnTitle="isCurrentAddressSaved ? $t('saved_to_warehouses') : $t('save_to_warehouses')"
          :btnWidth="'12rem'"
          :btnHeight="'2.5rem'"
          :disabled="!canSaveAddress || isSaving"
          :isLoading="isSaving"
          :class="['save-button', { 'saved': isCurrentAddressSaved }]"
        />
      </div>
    </div>

    <!-- Existing warehouses select section -->
    <div v-if="isOfficeAddress && hasWarehouses && selectedOption === 'existing'" class="existing-warehouses-section">
      <div class="warehouse-select-wrapper">
        <DropdownComponent 
          ref="warehouseDropdown"
          :title="$t('choose_warehouse')"
          :data="warehouseOptions" 
          :type="'select'"
          :loading="isLoadingWarehouses"
          :error="warehouseError"
          @selectedValue="handleWarehouseSelection" 
          :activeItem="selectedWarehouse ? warehouseOptions.find(opt => opt.value.id === selectedWarehouse.id)?.name : null"
        />
      </div>
      
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useI18n } from 'vue-i18n'
import InputComponent from '../../../../../../../../../components/input/InputComponent.vue'
import GoogleAddressInput from '../../../../../../../../../components/GoogleInput/GoogleAddressInput.vue'
import DropdownComponent from '../../../../../../../../../components/Dropdown2/DropdownComponent.vue'
import ButtonComponent from '../../../../../../../../../components/button/ButtonComponent.vue'
import apiService from '../../../../../../../../../services/apiService'

const { t } = useI18n()

const props = defineProps<{
  uniqueId: string
  initialAddress: string
  initialApartment?: string
  initialCity: string
  initialZipCode: string
  hasValidationError?: boolean
  deliveryType?: string
}>()

const emit = defineEmits<{
  'updateAddressInfo': [value: { address: string; apartment: string; city: string; zipCode: string; latitude: number | null; longitude: number | null }]
  'addressSelectionChanged': [value: boolean]
}>()

// State
const addressData = ref({
  address: props.initialAddress || '',
  apartment: props.initialApartment || '',
  city: props.initialCity || '',
  zipCode: props.initialZipCode || '',
  latitude: null as number | null,
  longitude: null as number | null
})

// Warehouse functionality state
const selectedOption = ref<'new' | 'existing'>('new')
const warehouses = ref<any[]>([])
const isLoadingWarehouses = ref(false)
const warehouseError = ref('')
const selectedWarehouse = ref<any>(null)
const isSaving = ref(false)
const savedAddressCache = ref<string>('')
const isAddressSaved = ref(false)

// Computed properties
const isOfficeAddress = computed(() => {
  return props.uniqueId.includes('office-address')
})

const hasWarehouses = computed(() => warehouses.value.length > 0)

const shouldShowApartmentInput = computed(() => {
  return !isOfficeAddress.value && props.deliveryType === 'address'
})

const warehouseOptions = computed(() => {
  return warehouses.value.map(warehouse => ({
    id: warehouse.id,
    name: `${warehouse.address}, ${warehouse.city} ${warehouse.zip_code}`,
    value: warehouse
  }))
})

const isAddressValid = computed(() => {
  return addressData.value.address.trim() !== '' && 
         addressData.value.city.trim() !== '' && 
         addressData.value.zipCode.trim() !== ''
})

const isAddressFromWarehouse = computed(() => {
  if (!selectedWarehouse.value) return false
  
  return addressData.value.address === selectedWarehouse.value.address &&
         addressData.value.city === selectedWarehouse.value.city &&
         addressData.value.zipCode === selectedWarehouse.value.zip_code
})

const currentAddressString = computed(() => {
  return `${addressData.value.address}|${addressData.value.city}|${addressData.value.zipCode}`
})

const isCurrentAddressSaved = computed(() => {
  return savedAddressCache.value === currentAddressString.value && isAddressSaved.value
})

const canSaveAddress = computed(() => {
  return isAddressValid.value && !isCurrentAddressSaved.value && !isAddressFromWarehouse.value
})

// Methods
const updateAddressInfo = () => {
  emit('updateAddressInfo', { ...addressData.value })
  emit('addressSelectionChanged', !!addressData.value.address && !!addressData.value.city)
}

const handleAddressData = (data: any) => {
  addressData.value.address = data.address
  addressData.value.apartment = data.apartment || addressData.value.apartment || ''
  addressData.value.city = data.city
  addressData.value.zipCode = data.zip_code
  addressData.value.latitude = data.latitude ?? data.lat ?? null
  addressData.value.longitude = data.longitude ?? data.lng ?? null
  updateAddressInfo()
}

const handleAddressSelection = (isSelected: boolean) => {
  emit('addressSelectionChanged', isSelected)
}

const handleValidationMessage = (message: any) => {
  // Handle validation messages if needed
  console.log('Validation message:', message)
}

// Warehouse methods
const loadWarehouses = async () => {
  if (!isOfficeAddress.value) return
  
  try {
    console.log('Loading warehouses from API...')
    isLoadingWarehouses.value = true
    warehouseError.value = ''
    
    const response = await apiService.get('/business-sender/warehouses')
    console.log('Warehouses API response:', response.data)
    
    if (response.data.success) {
      warehouses.value = response.data.data
      console.log('Warehouses loaded:', warehouses.value.length)
      
      // If user has warehouses, default to 'existing' option
      if (warehouses.value.length > 0) {
        selectedOption.value = 'existing'
        // Auto-select first warehouse if none selected
        if (!selectedWarehouse.value) {
          selectedWarehouse.value = warehouses.value[0]
          updateAddressWithWarehouse(warehouses.value[0])
        }
      } else {
        console.log('No warehouses found, defaulting to new address option')
        selectedOption.value = 'new'
        selectedWarehouse.value = null // Clear any selected warehouse
      }
    } else {
      warehouseError.value = response.data.message || 'Failed to load warehouses'
      console.error('Failed to load warehouses:', response.data.message)
    }
  } catch (error: any) {
    console.error('Error loading warehouses:', error)
    warehouseError.value = error.response?.data?.message || 'Error loading warehouses'
  } finally {
    isLoadingWarehouses.value = false
  }
}

const saveWarehouseAddress = async () => {
  try {
    isSaving.value = true
    
    const response = await apiService.post('/business-sender/warehouses', {
      address: addressData.value.address,
      city: addressData.value.city,
      zip_code: addressData.value.zipCode,
      latitude: addressData.value.latitude,
      longitude: addressData.value.longitude
    })
    
    if (response.data.success) {
      // Cache the saved address
      savedAddressCache.value = currentAddressString.value
      isAddressSaved.value = true
      
      // Reload warehouses to include the new one
      await loadWarehouses()
      
      // Switch to existing warehouses option and select the new warehouse
      selectedOption.value = 'existing'
      selectedWarehouse.value = response.data.data
      
      // Show success message (could be a toast notification)
      console.log('Warehouse address saved successfully')
    } else {
      warehouseError.value = response.data.message || 'Failed to save warehouse address'
    }
  } catch (error: any) {
    console.error('Error saving warehouse address:', error)
    warehouseError.value = error.response?.data?.message || 'Error saving warehouse address'
  } finally {
    isSaving.value = false
  }
}

const handleOptionChange = () => {
  if (selectedOption.value === 'existing' && warehouses.value.length > 0) {
    // Auto-select first warehouse if none selected
    if (!selectedWarehouse.value) {
      selectedWarehouse.value = warehouses.value[0]
      updateAddressWithWarehouse(warehouses.value[0])
    }
  }
}

const handleWarehouseSelection = (warehouse: any) => {
  selectedWarehouse.value = warehouse.value
  updateAddressWithWarehouse(warehouse.value)
}

const updateAddressWithWarehouse = (warehouse: any) => {
  // Update address data with selected warehouse info
  addressData.value = {
    address: warehouse.address,
    apartment: '',
    city: warehouse.city,
    zipCode: warehouse.zip_code,
    latitude: warehouse.latitude,
    longitude: warehouse.longitude
  }
  updateAddressInfo()
}

// Validation functions
const getAddressValidationMessage = () => {
  // Show validation errors if hasValidationError is true
  if (!props.hasValidationError) {
    return { state: true, message: '' }
  }
  
  if (!addressData.value.address) {
    return { state: false, message: 'Prašome įvesti adresą' }
  }
  
  return { state: true, message: '' }
}

const getCityValidationMessage = () => {
  // Show validation errors if hasValidationError is true
  if (!props.hasValidationError) {
    return { state: true, message: '' }
  }
  
  if (!addressData.value.city) {
    return { state: false, message: 'Prašome įvesti miestą' }
  }
  
  return { state: true, message: '' }
}

const getZipCodeValidationMessage = () => {
  // Show validation errors if hasValidationError is true
  if (!props.hasValidationError) {
    return { state: true, message: '' }
  }
  
  if (!addressData.value.zipCode) {
    return { state: false, message: 'Prašome įvesti pašto kodą' }
  }
  
  return { state: true, message: '' }
}

// Watch for prop changes
watch(() => [props.initialAddress, props.initialApartment, props.initialCity, props.initialZipCode], () => {
  addressData.value = {
    address: props.initialAddress || '',
    apartment: props.initialApartment || '',
    city: props.initialCity || '',
    zipCode: props.initialZipCode || '',
    latitude: null,
    longitude: null
  }
}, { immediate: true })

// Watch for changes in selected warehouse
watch(selectedWarehouse, (newWarehouse) => {
  if (newWarehouse) {
    // Update address data with selected warehouse info
    addressData.value = {
      address: newWarehouse.address,
      apartment: '',
      city: newWarehouse.city,
      zipCode: newWarehouse.zip_code,
      latitude: newWarehouse.latitude,
      longitude: newWarehouse.longitude
    }
    updateAddressInfo()
  }
})

// Watch for address changes to reset cache
watch(currentAddressString, (newAddressString) => {
  if (newAddressString !== savedAddressCache.value) {
    isAddressSaved.value = false
  }
})

// Lifecycle
onMounted(() => {
  console.log('AddressInformation mounted, uniqueId:', props.uniqueId)
  console.log('isOfficeAddress:', isOfficeAddress.value)
  if (isOfficeAddress.value) {
    console.log('Loading warehouses...')
    loadWarehouses()
  }
})
</script>

<style lang="scss" scoped>
.address-information {
  width: 100%;
}

.loading-section {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 1rem;
  
  .loading-spinner {
    display: flex;
    justify-content: center;
    align-items: center;
    
    .spinner {
      width: 24px;
      height: 24px;
      border: 2px solid #e5e7eb;
      border-top: 2px solid #3b82f6;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
  }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.radio-section {
  margin-bottom: 1.5rem;
  
  .radio-group {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    
    .radio-label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
      
      input[type="radio"] {
        margin: 0;
      }
      
      .radio-text {
        font-size: 0.9rem;
        color: #333;
      }
    }
  }
}

.address-inputs {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.input-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-bottom: 1rem;
}

.input-row {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 1rem;
}

.input-row .input-group {
  margin-bottom: 0;
}

.input-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
}

.apartment-field {
  .apartment-field__label {
    color: #374151;
  }

  :deep(.form-input input::placeholder) {
    color: #c4262d;
    opacity: 1;
  }
}

.save-button-section {
  margin-top: 1rem;
  display: flex;
  justify-content: flex-end;
  
  .save-button {
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 0.9rem;
    
    &:hover:not(:disabled) {
      background-color: #c82333;
    }
    
    &:disabled {
      background-color: #6c757d;
      cursor: not-allowed;
    }
    
    &.saved {
      background-color: #28a745;
      
      &:hover:not(:disabled) {
        background-color: #218838;
      }
    }
  }
}

.existing-warehouses-section {
  .warehouse-select-wrapper {
    margin-bottom: 1rem;
    
    .select-label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: #333;
    }
  }
  
}

@media (max-width: 768px) {
  .input-row {
    grid-template-columns: 1fr;
  }
}
</style>
