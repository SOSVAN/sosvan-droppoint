<template>
  <div class="fragile-shipment-wrapper">
    <div class="fragile-checkbox">
      <input 
        type="checkbox" 
        :id="`fragile-${uniqueId}`"
        :checked="isChecked"
        @change="handleCheckboxChange"
      />
      <label :for="`fragile-${uniqueId}`" class="fragile-label">
        <span class="checkbox-custom"></span>
        <span class="label-text">{{ $t('fragile_shipment') }}</span>
      </label>
    </div>
    <p class="fragile-description">{{ $t('fragile_shipment_description') }}</p>
  </div>
</template>

<script setup lang="ts">
import { defineComponent, ref, watchEffect } from 'vue'

const props = defineProps<{
  initialCheckedState: boolean
}>()

const emit = defineEmits<{
  'isChecked': [value: boolean]
}>()

// State
const isChecked = ref(props.initialCheckedState)
const uniqueId = ref(Math.random().toString(36).substr(2, 9))

// Methods
const handleCheckboxChange = (event: Event) => {
  const target = event.target as HTMLInputElement
  isChecked.value = target.checked
  emit('isChecked', isChecked.value)
}

// Watch for prop changes
watchEffect(() => {
  isChecked.value = props.initialCheckedState
})
</script>

<style lang="scss" scoped>
.fragile-shipment-wrapper {
  margin-top: 1.5rem;
  padding: 1rem;
  background: #ffe5e5;
  border-radius: 0.5rem;
  border: 1px solid #e9ecef;
}

.fragile-checkbox {
  display: flex;
  align-items: center;
  margin-bottom: 0.5rem;
}

.fragile-checkbox input[type="checkbox"] {
  display: none;
}

.checkbox-custom {
  width: 20px;
  height: 20px;
  border: 2px solid #ced4da;
  border-radius: 4px;
  margin-right: 0.75rem;
  position: relative;
  transition: all 0.2s ease;
}

.fragile-checkbox input[type="checkbox"]:checked + .fragile-label .checkbox-custom {
  background: #007bff;
  border-color: #007bff;
}

.fragile-checkbox input[type="checkbox"]:checked + .fragile-label .checkbox-custom::after {
  content: '✓';
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: white;
  font-size: 12px;
  font-weight: bold;
}

.fragile-label {
  display: flex;
  align-items: center;
  cursor: pointer;
  user-select: none;
}

.label-text {
  font-weight: 500;
  color: #495057;
}

.fragile-description {
  font-size: 0.875rem;
  color: #6c757d;
  margin: 0;
  line-height: 1.4;
}
</style>
