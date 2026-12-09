<template>
  <div class="business-shipment-dimensions-card">
    <div class="card-dimensions-content">
      <div class="title-wrapper">
        <p class="title">{{ $t('shipment_dimensions') }}</p>
      </div>
      
      <div class="flex-container dimensions-row">
        <!-- Length field -->
        <div class="input-wrapper">
          <div class="data-title-wrapper">
            <p class="data-title">{{ $t('shipment_length') }}</p>
          </div>
          <div class="data-subtitle-wrapper">
            <p class="data-subtitle">{{ $t('enter_shipment_length') }}:</p>
          </div>
          <div>
            <InputComponent 
              name-input="length" 
              data-type="number"
              :placeholder="t('enter') + '...'" 
              v-model:data="formData.form.inputs.find(i => i.name === 'length').value" 
              @input="handleInputChange('length', $event)"
              :msg="getInputValidationMessage('length')" 
              @click="setInputType('length')" 
            />
          </div>
        </div>

        <!-- Width field -->
        <div class="input-wrapper">
          <div class="data-title-wrapper">
            <p class="data-title">{{ $t('shipment_width') }}</p>
          </div>
          <div class="data-subtitle-wrapper">
            <p class="data-subtitle">{{ $t('enter_shipment_width') }}:</p>
          </div>
          <div>
            <InputComponent 
              name-input="width" 
              data-type="number"
              :placeholder="t('enter') + '...'" 
              v-model:data="formData.form.inputs.find(i => i.name === 'width').value" 
              @input="handleInputChange('width', $event)"
              :msg="getInputValidationMessage('width')" 
              @click="setInputType('width')" 
            />
          </div>
        </div>

        <!-- Height field -->
        <div class="input-wrapper">
          <div class="data-title-wrapper">
            <p class="data-title">{{ $t('shipment_height') }}</p>
          </div>
          <div class="data-subtitle-wrapper">
            <p class="data-subtitle">{{ $t('enter_shipment_height') }}:</p>
          </div>
          <div>
            <InputComponent 
              name-input="height" 
              data-type="number"
              :placeholder="t('enter') + '...'" 
              v-model:data="formData.form.inputs.find(i => i.name === 'height').value" 
              @input="handleInputChange('height', $event)"
              :msg="getInputValidationMessage('height')" 
              @click="setInputType('height')" 
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { defineComponent, ref, watchEffect } from 'vue'
import { useI18n } from 'vue-i18n'
import InputComponent from '../../../../../../../components/input/InputComponent.vue'
import './styles.scss'

const { t } = useI18n()

const props = defineProps<{
  shipmentLength: string
  shipmentWidth: string
  shipmentHeight: string
  hasValidationError?: boolean
}>()

const emit = defineEmits<{
  'update:shipmentLength': [value: string]
  'update:shipmentWidth': [value: string]
  'update:shipmentHeight': [value: string]
}>()

// State
const formData = ref({
  form: {
    inputs: [
      {
        key: 'length',
        name: 'length',
        title: 'shipment_length',
        subtitle: 'enter_shipment_length',
        placeholder: 'enter',
        dataType: 'number',
        type: 'length',
        icon: '',
        validation: '',
        value: ''
      },
      {
        key: 'width',
        name: 'width',
        title: 'shipment_width',
        subtitle: 'enter_shipment_width',
        placeholder: 'enter',
        dataType: 'number',
        type: 'width',
        icon: '',
        validation: '',
        value: ''
      },
      {
        key: 'height',
        name: 'height',
        title: 'shipment_height',
        subtitle: 'enter_shipment_height',
        placeholder: 'enter',
        dataType: 'number',
        type: 'height',
        icon: '',
        validation: '',
        value: ''
      }
    ]
  }
})

// Methods
const handleInputChange = (key: string, event: any) => {
  let value = event.target.value
  
  // Format numeric inputs - only allow integers
  value = value.replace(/[^\d]/g, '')
  
  // Prevent negative numbers
  if (value.startsWith('-')) {
    value = value.substring(1)
  }
  
  // Prevent values greater than 9999
  const numValue = Number(value)
  if (!isNaN(numValue) && numValue > 9999) {
    value = '9999'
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
    case 'length':
      emit('update:shipmentLength', value)
      break
    case 'width':
      emit('update:shipmentWidth', value)
      break
    case 'height':
      emit('update:shipmentHeight', value)
      break
  }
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
  const numValue = parseInt(value)
  
  // Validate based on field type
  switch (key) {
    case 'length':
      // if (!value || isNaN(numValue)) {
      //   return { state: false, message: t('required_field') }
      // }
      if(numValue <= 0){
        return { state: false, message: t('min_value_error') }
      }
      if (numValue >= 9999) {
        return { state: false, message: t('length_max_error') }
      }
      break
    case 'width':
      // if (!value || isNaN(numValue)) {
      //   return { state: false, message: t('required_field') }
      // }
      if(numValue <= 0){
        return { state: false, message: t('min_value_error') }
      }
      if (numValue >= 9999) {
        return { state: false, message: t('width_max_error') }
      }
      break
    case 'height':
      // if (!value || isNaN(numValue)) {
      //   return { state: false, message: t('required_field') }
      // }
      if(numValue <= 0){
        return { state: false, message: t('min_value_error') }
      }
      if (numValue >= 9999) {
        return { state: false, message: t('height_max_error') }
      }
      break
    default:
      // if (!value || value.trim().length === 0) {
      //   return { state: false, message: t('required_field') }
      // }
  }
  
  // If validation passes, return no error
  return { state: true, message: '' }
}

// Watch for prop changes and update form data
watchEffect(() => {
  const updatedInputs = formData.value.form.inputs.map(input => {
    switch (input.key) {
      case 'length':
        return { ...input, value: props.shipmentLength }
      case 'width':
        return { ...input, value: props.shipmentWidth }
      case 'height':
        return { ...input, value: props.shipmentHeight }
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
})
</script>
