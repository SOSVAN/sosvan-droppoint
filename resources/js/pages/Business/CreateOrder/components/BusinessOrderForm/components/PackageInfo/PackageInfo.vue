<template>
  <div class="package-info-card">
    <div class="card-package-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('shipment_contents') }}</p>
        </div>
        
        <div class="flex-container">
          <div class="input-wrapper" v-for="(item, index) in formData.form.inputs" :key="index">
            <div class="data-title-wrapper">
              <p class="data-title">{{ $t(item.name === 'weight' && isUdropSelected ? 'select_shipment_size' : item.title) }}</p>
            </div>
            <div class="data-subtitle-wrapper">
              <p class="data-subtitle">{{ $t(item.name === 'weight' && isUdropSelected ? 'select_shipment_size' : item.subtitle) }}:</p>
            </div>
            <div>

              <!-- Show udrop size select when udrop is selected and this is weight field -->
              <div v-if="item.name === 'weight' && isUdropSelected" class="udrop-size-select">
                <select 
                  v-model="selectedUdropSize" 
                  class="udrop-select"
                  @change="handleUdropSizeChange"
                >
                  <option value="">{{ t('select_size') }}</option>
                  <option 
                    v-for="size in udropSizes" 
                    :key="size.id" 
                    :value="size.id"
                  >
                    {{ size.label }} ({{ size.description }}) - {{ size.price }}€
                  </option>
                </select>
              </div>

              <!-- Show weight input when NOT udrop -->
              <InputComponent 
                v-else-if="item.name === 'weight' && !isUdropSelected" 
                :name-input="item.name" 
                :data-type="item.dataType"
                :placeholder="t('enter_weight_kg') + '...'" 
                v-model:data="item.value" 
                @input="handleInputChange(item.key, $event)"
                :msg="getInputValidationMessage(item.key)" 
                @click="setInputType(item.type)" 
              />

              <!-- Show other inputs normally -->
              <InputComponent 
                v-else-if="item.name !== 'weight' && item.type !== 'description'" 
                :name-input="item.name" 
                :data-type="item.dataType"
                :placeholder="t(item.placeholder) + '...'" 
                v-model:data="item.value" 
                @input="handleInputChange(item.key, $event)"
                :msg="getInputValidationMessage(item.key)" 
                @click="setInputType(item.type)" 
              />

              <!-- Show TextArea for description -->
              <TextAreaComponent 
                v-else-if="item.type === 'description'" 
                :name="item.name"
                v-model:data="item.value" 
                @input="handleInputChange(item.key, $event)" 
                :placeholder="t(item.placeholder)" 
                :msg="getInputValidationMessage(item.key)"
              />

              <!-- Show calculated shipping price -->
              <div class="weight-price-cal" v-if="item.name === 'weight' && props.shipmentPrice > 0">
                <b>Pervežimo kaina:</b> {{ Number(props.shipmentPrice).toFixed(2) }} €
              </div>

            </div>
          </div>
        </div>
        
        <div class="fragile-shipment-wrapper">
          <FragileShipment 
            @isChecked="setIsFragileShipment" 
            :initialCheckedState="isShipmentFragile" 
          />
        </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { defineComponent, ref, watchEffect, computed, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
import InputComponent from '../../../../../../../components/input/InputComponent.vue'
import TextAreaComponent from '../../../../../../../components/TextArea/TextArea.vue'
import FragileShipment from './components/FragileShipment/FragileShipment.vue'
// import data from './data'

const { t } = useI18n()

const props = defineProps<{
  shipmentSize: string
  shipmentWorth: string
  shipmentDescription: string
  udropSize: string | null
  isShipmentFragile: boolean
  isUdropSelected: boolean
  pickupPreference: string
  deliveryType: string
  droppointType: string | null
  shipmentPrice: number
  hasValidationError?: boolean
}>()

const emit = defineEmits<{
  'update:shipmentSize': [value: string]
  'update:shipmentWorth': [value: string]
  'update:shipmentDescription': [value: string]
  'update:udropSize': [value: string | null]
  'update:isShipmentFragile': [value: boolean]
}>()

// State
const formData = ref({
  form: {
    inputs: [
      {
        key: 'weight',
        name: 'weight',
        title: 'shipment_weight',
        subtitle: 'enter_shipment_weight',
        placeholder: 'enter_weight',
        dataType: 'number',
        type: 'weight',
        icon: '',
        validation: '',
        value: ''
      },
      {
        key: 'worth',
        name: 'worth',
        title: 'shipment_worth',
        subtitle: 'enter_shipment_worth',
        placeholder: 'enter_worth_euro',
        dataType: 'number',
        type: 'worth',
        icon: '',
        validation: '',
        value: ''
      },
      {
        key: 'description',
        name: 'description',
        title: 'shipment_description',
        subtitle: 'enter_shipment_description',
        placeholder: 'enter_description',
        dataType: 'text',
        type: 'description',
        icon: '',
        validation: '',
        value: ''
      }
    ]
  }
})
const selectedUdropSize = ref<string | null>(null)
const udropSizes = ref([])

// Computed properties
const isShipmentFragile = computed(() => props.isShipmentFragile)

// Methods
const handleInputChange = (key: string, event: any) => {
  let value = event.target.value
  
  // Format numeric inputs (weight and worth)
  if (key === 'weight' || key === 'worth') {
    // Remove all non-digit characters except decimal point
    value = value.replace(/[^\d.]/g, '')
    
    // Ensure only one decimal point
    const parts = value.split('.')
    if (parts.length > 2) {
      value = parts[0] + '.' + parts.slice(1).join('')
    }
    
    // Limit decimal places to 2
    if (parts.length === 2 && parts[1].length > 2) {
      value = parts[0] + '.' + parts[1].substring(0, 2)
    }
    
    // Prevent negative numbers
    if (value.startsWith('-')) {
      value = value.substring(1)
    }
  }
  
  // Update form data
  const updatedInputs = formData.value.form.inputs.map(input => {
    if (input.key === key) {
      return { ...input, value }
    }
    return input
  })
  
  formData.value = {
    ...formData.value,
    form: {
      ...formData.value.form,
      inputs: updatedInputs
    }
  }
  
  // Emit changes to parent
  switch (key) {
    case 'weight':
      emit('update:shipmentSize', value)
      break
    case 'worth':
      emit('update:shipmentWorth', value)
      break
    case 'description':
      emit('update:shipmentDescription', value)
      break
  }
}

const handleUdropSizeChange = () => {
  emit('update:udropSize', selectedUdropSize.value)
}


const setIsFragileShipment = (isFragile: boolean) => {
  emit('update:isShipmentFragile', isFragile)
}

const setInputType = (type: string) => {
  // Handle input type changes if needed
}

const getInputValidationMessage = (key: string) => {
  if (!props.hasValidationError) {
    return { state: true, message: '' }
  }
  
  // Get the current value for the field
  const input = formData.value.form.inputs.find(input => input.key === key)
  const value = input?.value || ''
  
  // Validate based on field type
  switch (key) {
    case 'weight':
      if (!value || parseFloat(value) <= 0) {
        return { state: false, message: t('please_enter_shipment_weight') }
      }
      break
    case 'worth':
      if (!value || parseFloat(value) <= 0) {
        return { state: false, message: t('please_enter_shipment_value') }
      }
      break
    case 'description':
      if (!value || value.trim().length === 0) {
        return { state: false, message: t('please_enter_shipment_description') }
      }
      break
    default:
      if (!value || value.trim().length === 0) {
        return { state: false, message: t('this_field_is_required') }
      }
  }
  
  // If validation passes, return no error
  return { state: true, message: '' }
}

const loadUdropSizes = async () => {
  try {
    // Determine route type based on pickup preference
    const routeType = props.pickupPreference === 'office' ? 'office_to_udrop' : 'droppoint_to_udrop'
    
    // Load udrop sizes from business pricing API
    const response = await fetch(`/api/business/pricing/size/udrop?route_type=${routeType}`)
    const sizePricing = await response.json()
    
    // Transform pricing data to match the expected format
    udropSizes.value = sizePricing.map(pricing => ({
      id: pricing.id.toString(), // Convert to string to match what we store in database
      label: pricing.label,
      description: pricing.description,
      price: pricing.price
    }))
  } catch (error) {
    console.error('Error loading udrop sizes:', error)
    // Fallback to empty array if API fails
    udropSizes.value = []
  }
}


// Watch for prop changes and update form data
watchEffect(() => {
  const updatedInputs = formData.value.form.inputs.map(input => {
    switch (input.key) {
      case 'weight':
        return { ...input, value: props.shipmentSize }
      case 'worth':
        return { ...input, value: props.shipmentWorth }
      case 'description':
        return { ...input, value: props.shipmentDescription }
      default:
        return input
    }
  })
  
  formData.value = {
    ...formData.value,
    form: {
      ...formData.value.form,
      inputs: updatedInputs
    }
  }
  
  // Update udrop size
  if (props.udropSize) {
    selectedUdropSize.value = props.udropSize
  }
})

// Watch for pickup preference changes to reload udrop sizes
watchEffect(() => {
  if (props.isUdropSelected) {
    loadUdropSizes()
  }
})


// Load udrop sizes on mount
onMounted(() => {
  loadUdropSizes()
})
</script>

<style scoped>
.udrop-select {
  width: 100%;
  padding: 0.75rem 1rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 1rem;
  color: #374151;
  background-color: #ffffff;
  transition: all 0.2s ease;
  cursor: pointer;
  font-weight: 400;
  font-family: inherit;
}

.udrop-select:focus {
  outline: none;
  border-color: #6b7280;
  box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.1);
}

.udrop-select:hover {
  border-color: #9ca3af;
}

.udrop-select:disabled {
  background-color: #f9fafb;
  color: #9ca3af;
  cursor: not-allowed;
  border-color: #e5e7eb;
}
</style>
