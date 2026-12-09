<template>
  <CardComponent class="package-info-card" :id="`packageInfo${arrayIndex}`" :cardHeight="597" :isToggleBtn="true">
    <template #cardContent>
      <div class="card-package-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('shipment_contents') }}</p>
        </div>
        <div class="flex-container">
          <div class="input-wrapper" v-for="(item, index) in formData.form.inputs" :key="index">
            <!-- Show title and subtitle for all fields, including weight when udrop is selected -->
            <div class="data-title-wrapper">
              <p class="data-title">{{ $t(getTitle(item)) }}</p>
            </div>
            <div class="data-subtitle-wrapper">
              <p class="data-subtitle">{{ $t(getSubtitle(item)) }}:</p>
            </div>
            <div>
              <!-- Show weight field only when NOT udrop -->
              <InputComponent 
                v-if="item.name === 'weight' && !isUdropSelected" 
                :name-input="item.name" 
                :data-type="item.dataType"
                :placeholder="t(item.placeholder) + '...'" 
                v-model:data="item.value" 
                @input="handleInputChange(item.key, $event)"
                :msg="item.validation" 
                @click="setInputType(item.type)" 
              />

              <!-- Show udrop pricing select when udrop is selected -->
              <div v-if="item.name === 'weight' && isUdropSelected" class="udrop-pricing-select">
                <select 
                  v-model="selectedUdropSize" 
                  class="udrop-select"
                  :class="{ 'error': !udropSizeValidation.state }"
                  @change="handleUdropSizeChange"
                >
                  <option value="">{{ t('select_size') }}</option>
                  <option 
                    v-for="pricing in udropPricing" 
                    :key="pricing.id" 
                    :value="pricing.id"
                  >
                    {{ pricing.label }} ({{ pricing.description }}) - {{ pricing.price }}€
                  </option>
                </select>
                <div v-if="!udropSizeValidation.state" class="validation-error">
                  {{ udropSizeValidation.message }}
                </div>
              </div>

              <!-- Show other inputs normally -->
              <InputComponent 
                v-if="item.name !== 'weight' && item.type !== 'description'" 
                :name-input="item.name" 
                :data-type="item.dataType"
                :placeholder="t(item.placeholder) + '...'" 
                v-model:data="item.value" 
                @input="handleInputChange(item.key, $event)"
                :msg="item.validation" 
                @click="setInputType(item.type)" 
              />

              <!-- Show TextArea for description -->
              <TextAreaComponent 
                v-if="item.type === 'description'" 
                :name-input="item.type" 
                :data-type="item.dataType"
                v-model:data="item.value" 
                @input="handleInputChange(item.key, $event)" 
                :placeholder="t(item.placeholder) + '...'" 
                :msg="item.validation"
                @click="setInputType(item.type)" 
              />

              <div class="weight-price-cal" v-if="item.name === 'weight' && senderOrderData[arrayIndex].price !== null && senderOrderData[arrayIndex].price !== undefined && senderOrderData[arrayIndex].price !== ''">
                <b>Pervežimo kaina:</b> {{ senderOrderData[arrayIndex].price }} €
              </div>
            </div>
          </div>
        </div>
        <div class="fragile-shipment-wrapper">
          <FragileShipment @isChecked="setIsFragileShipment" :arrayIndex="arrayIndex"
            :initialCheckedState="isShipmentFragile" />
        </div>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import { defineComponent, ref, watchEffect, computed, onMounted } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import TextAreaComponent from '../../../../../components/TextArea/TextArea.vue';
import FormValidationService from '../../../../../services/formValidationService';
import FragileShipment from './components/FragileShipment/FragileShipment.vue';
import { useState } from '../../../../../hooks/useState';
import data from './data';
import './styles.scss';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'PackageInfo',
  components: {
    CardComponent,
    InputComponent,
    FragileShipment,
    TextAreaComponent,
  },
  props: {
    shipmentWeight: {
      type: String,
    },
    udropSize: {
      type: String,
    },
    shipmentWorth: {
      type: String,
    },
    shipmentDescription: {
      type: String,
    },
    arrayIndex: {
      type: Number,
    },
    isShipmentFragile: Boolean,
    // Add prop to detect if udrop is selected
    isUdropSelected: {
      type: Boolean,
      default: false,
    },
  },
  setup(props, { emit }) {
    const store = useStore();
    const { t } = useI18n();
    const [inputType, setInputType] = useState(undefined);
    const formData = ref(data.data());
    const senderOrderData = computed(() => {
      return store.getters.getSenderOrderData;
    });

    // Add state for udrop pricing
    const udropPricing = ref([]);
    const selectedUdropSize = ref('');
    const udropSizeValidation = ref({ state: true, message: null });

    // Load udrop pricing data
        const loadUdropPricing = async () => {
          try {
            // Load udrop pricing from API directly
            const response = await fetch('/api/pricing/size/udrop?route_type=droppoint_to_udrop');
            const pricing = await response.json();
            udropPricing.value = pricing;
          } catch (error) {
            console.error('Error loading udrop pricing:', error);
          }
        };

    onMounted(() => {
      loadUdropPricing();
    });

    watchEffect(() => {
      formData.value.form.inputs.forEach((input) => {
        if (input.key === 'shipmentWeight') {
          input.value = props.shipmentWeight;
        } else if (input.key === 'shipmentWorth') {
          input.value = props.shipmentWorth;
        } else if (input.key === 'shipmentDescription') {
          input.value = props.shipmentDescription;
        }
      });
    });

    // Watch for udrop size changes from props
    watchEffect(() => {
      console.log('PackageInfo watchEffect - isUdropSelected:', props.isUdropSelected, 'udropSize:', props.udropSize);
      if (props.isUdropSelected && props.udropSize) {
        // If udrop is selected and we have a udrop size value, set it
        console.log('Setting selectedUdropSize to:', props.udropSize);
        selectedUdropSize.value = props.udropSize;
      }
    });

      return {
        inputType,
        setInputType,
        formData,
        senderOrderData,
        udropPricing,
        selectedUdropSize,
        udropSizeValidation,
        t,
        emit,
      };
  },
  data() {
    return data.data();
  },
  emits: [
    'update:shipmentWeight',
    'update:shipmentWorth',
    'update:shipmentDescription',
    'update:isShipmentFragile',
    'update:udropSize', // Add new emit for udrop size selection
    'updatePrice', // Add emit for price update
  ],
  methods: {
    getTitle(item: any) {
      // If this is the weight field and UDrop is selected, show size title
      if (item.name === 'weight' && this.isUdropSelected) {
        return 'shipment_size';
      }
      // Otherwise return the original title
      return item.title;
    },
    getSubtitle(item: any) {
      // If this is the weight field and UDrop is selected, show size subtitle
      if (item.name === 'weight' && this.isUdropSelected) {
        return 'enter_shipment_size';
      }
      // Otherwise return the original subtitle
      return item.subtitle;
    },
    setIsFragileShipment(index: number, value: boolean) {
      this.$emit('update:isShipmentFragile', { index: index, value: value ? 1 : 0 });
    },
    onFormSubmit() {
      console.log('=== PackageInfo onFormSubmit DEBUG ===');
      console.log('isUdropSelected:', this.isUdropSelected);
      console.log('selectedUdropSize:', this.selectedUdropSize);
      console.log('formData inputs:', this.formData.form.inputs);
      
      let isValid = true;
      
      // For udrop, check if size is selected. For regular delivery, check weight
      if (this.isUdropSelected) {
        // Check if udrop size is selected
        console.log('Checking udrop size validation...');
        if (!this.selectedUdropSize) {
          console.log('Udrop size not selected - validation failed');
          this.udropSizeValidation.state = false;
          this.udropSizeValidation.message = this.t('required_field');
          isValid = false;
        } else {
          this.udropSizeValidation.state = true;
          this.udropSizeValidation.message = null;
        }
      } else {
        // Check if weight is entered
        console.log('Checking weight validation...');
        const weightInput = this.formData.form.inputs.find(input => input.name === 'weight');
        console.log('Weight input found:', weightInput);
        if (!weightInput || !weightInput.value) {
          console.log('Weight not entered - validation failed');
          this.showValidationError('weight', 'required_field');
          isValid = false;
        } else {
          this.clearValidationError('weight');
        }
      }
      
      // Check if item price is entered
      console.log('Checking item price validation...');
      const priceInput = this.formData.form.inputs.find(input => input.name === 'price');
      console.log('Price input found:', priceInput);
      if (!priceInput || !priceInput.value) {
        console.log('Item price not entered - validation failed');
        this.showValidationError('price', 'required_field');
        isValid = false;
      } else {
        this.clearValidationError('price');
      }
      
      // Check description field
      console.log('Checking description validation...');
      const descriptionInput = this.formData.form.inputs.find(input => input.type === 'description');
      console.log('Description input found:', descriptionInput);
      if (!descriptionInput || !descriptionInput.value) {
        console.log('Description not entered - validation failed');
        this.showValidationError('description', 'required_field');
        isValid = false;
      } else {
        this.clearValidationError('description');
      }
      
      // All validations passed
      if (isValid) {
        console.log('All validations passed!');
        this.clearAllValidationErrors();
      }
      
      return isValid;
    },
    
    // Show validation error for specific field
    showValidationError(fieldName: string, messageKey: string) {
      const input = this.formData.form.inputs.find(input => 
        input.name === fieldName || input.type === fieldName
      );
      if (input && this.t) {
        input.validation.state = false;
        input.validation.message = this.t(messageKey);
      }
    },
    
    // Clear validation error for specific field
    clearValidationError(fieldName: string) {
      const input = this.formData.form.inputs.find(input => 
        input.name === fieldName || input.type === fieldName
      );
      if (input) {
        input.validation.state = true;
        input.validation.message = null;
      }
    },
    
    // Clear all validation errors
    clearAllValidationErrors() {
      this.formData.form.inputs.forEach(input => {
        input.validation.state = true;
        input.validation.message = null;
      });
    },
    
    // Handle input changes for all input types
    handleInputChange(key: string, event: Event) {
      const target = event.target as HTMLInputElement;
      const value = target.value;
      
      // Clear validation error when user starts typing
      if (key === 'shipmentWeight') {
        this.clearValidationError('weight');
        
        // Validate weight: only numbers, min 1, max 9999
        if (value && !/^\d+$/.test(value)) {
          return; // Don't emit if not a valid number
        }
        
        const numValue = parseFloat(value);
        if (value && (numValue < 1 || numValue > 9999)) {
          return; // Don't emit if out of range
        }
        
        // Emit weight change immediately - debounce is handled in Vuex
        this.$emit('update:shipmentWeight', {
          index: this.arrayIndex,
          value: value,
        });
      } else if (key === 'shipmentWorth') {
        this.clearValidationError('price');
        this.$emit('update:shipmentWorth', {
          index: this.arrayIndex,
          value: value,
        });
      } else if (key === 'shipmentDescription') {
        this.clearValidationError('description');
        this.$emit('update:shipmentDescription', {
          index: this.arrayIndex,
          value: value,
        });
      }
    },
    
    // Handle udrop size selection
    handleUdropSizeChange() {
      console.log('handleUdropSizeChange called with selectedUdropSize:', this.selectedUdropSize);
      
      // Clear validation error when user selects a size
      this.udropSizeValidation.state = true;
      this.udropSizeValidation.message = null;
      
      if (this.selectedUdropSize) {
        // Find the selected pricing to get the price
        const selectedPricing = this.udropPricing.find(p => p.id == this.selectedUdropSize);
        if (selectedPricing) {
          console.log('Selected udrop pricing:', selectedPricing);
          
          // Emit the selected size
          this.$emit('update:udropSize', {
            index: this.arrayIndex,
            value: this.selectedUdropSize
          });
          
          // Emit the price update (same as weight-based pricing)
          this.$emit('updatePrice', {
            index: this.arrayIndex,
            price: selectedPricing.price
          });
        }
      }
    },
  },
});
</script>
