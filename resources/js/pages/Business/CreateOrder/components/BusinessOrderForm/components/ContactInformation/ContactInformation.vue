<template>
  <div class="contact-information-card">
    <div class="card-contact-information-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('contact_information') }}</p>
        </div>
        
        <div class="flex-container">
          <div class="input-wrapper" v-for="(item, index) in formData.form.inputs" :key="index">
            <div class="data-title-wrapper">
              <p class="data-title">{{ $t(item.title) }}</p>
            </div>
            <div class="data-subtitle-wrapper">
              <p class="data-subtitle">{{ $t(item.subtitle) }}:</p>
            </div>
            <div>
              <InputComponent 
                :name-input="item.name" 
                :data-type="item.dataType"
                :placeholder="t(item.placeholder) + '...'" 
                v-model:data="item.value" 
                @input="handleInputChange(item.key, $event)"
                :msg="getInputValidationMessage(item.key)" 
                :isIconRight="true" 
                :iconSrc="item.icon"
                @click="setInputType(item.type)" 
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
// import data from './data'

const { t } = useI18n()

const props = defineProps<{
  senderPhone: string
  recipientPhone: string
  hasValidationError?: boolean
}>()

const emit = defineEmits<{
  'update:senderPhone': [value: string]
  'update:recipientPhone': [value: string]
}>()

// State
const formData = ref({
  form: {
    inputs: [
      {
        key: 'senderPhone',
        name: 'sender_phone',
        title: 'sender_phone',
        subtitle: 'enter_sender_phone',
        placeholder: 'enter_phone_number',
        dataType: 'text',
        type: 'phone',
        icon: '/icons/small-icons/phone-small.svg',
        validation: '',
        value: ''
      },
      {
        key: 'recipientPhone',
        name: 'recipient_phone',
        title: 'recipient_phone',
        subtitle: 'enter_recipient_phone',
        placeholder: 'enter_phone_number',
        dataType: 'text',
        type: 'phone',
        icon: '/icons/small-icons/phone-small.svg',
        validation: '',
        value: ''
      },
    ]
  }
})

// Methods
const handleInputChange = (key: string, event: any) => {
  let value = event.target.value
  
  // Format phone numbers
  if (key === 'senderPhone' || key === 'recipientPhone') {
    // Remove all non-digit characters except +
    value = value.replace(/[^\d+]/g, '')
    
    // Auto-add +370 if user starts typing without +
    if (value && !value.startsWith('+')) {
      if (value.startsWith('370')) {
        value = '+' + value
      } else if (value.length <= 8) {
        value = '+370' + value
      }
    }
    
    // Limit length to +370xxxxxxxxx (12 characters)
    if (value.length > 12) {
      value = value.substring(0, 12)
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
    case 'senderPhone':
      emit('update:senderPhone', value)
      break
    case 'recipientPhone':
      emit('update:recipientPhone', value)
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
  
  // Validate phone numbers
  if (key === 'senderPhone' || key === 'recipientPhone') {
    const phoneRegex = /^\+370[0-9]{8}$/
    if (!value || !phoneRegex.test(value)) {
      return { state: false, message: 'Prašome įvesti telefono numerį formatu +370xxxxxxxxx' }
    }
  }
  
  // If validation passes, return no error
  return { state: true, message: '' }
}

// Watch for prop changes and update form data
watchEffect(() => {
  const updatedInputs = formData.value.form.inputs.map(input => {
    switch (input.key) {
      case 'senderPhone':
        return { ...input, value: props.senderPhone }
      case 'recipientPhone':
        return { ...input, value: props.recipientPhone }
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
