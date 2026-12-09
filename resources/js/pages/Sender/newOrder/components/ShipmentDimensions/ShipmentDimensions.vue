<template>
  <CardComponent class="dimensions-card" :id="`dimensions${arrayIndex}`" :cardHeight="530" :isToggleBtn="true">
    <template #cardContent>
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
                @input="handleInputChange('shipmentLength', $event)"
                :msg="formData.form.inputs.find(i => i.name === 'length').validation" 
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
                @input="handleInputChange('shipmentWidth', $event)"
                :msg="formData.form.inputs.find(i => i.name === 'width').validation" 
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
                @input="handleInputChange('shipmentHeight', $event)"
                :msg="formData.form.inputs.find(i => i.name === 'height').validation" 
                @click="setInputType('height')" 
              />
            </div>
          </div>
        </div>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import { defineComponent, ref, watchEffect } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import { useState } from '../../../../../hooks/useState';
import data from './data';
import './styles.scss';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'ShipmentDimensions',
  components: {
    CardComponent,
    InputComponent,
  },
  props: {
    shipmentLength: {
      type: String,
    },
    shipmentWidth: {
      type: String,
    },
    shipmentHeight: {
      type: String,
    },
    arrayIndex: {
      type: Number,
    },
  },
  emits: [
    'update:shipmentLength',
    'update:shipmentWidth',
    'update:shipmentHeight',
  ],
  setup(props, { emit }) {
    const { t } = useI18n();
    const [inputType, setInputType] = useState(undefined);
    const formData = ref(data.data());

    watchEffect(() => {
      formData.value.form.inputs.forEach((input) => {
        if (input.key === 'shipmentLength') {
          input.value = props.shipmentLength;
        } else if (input.key === 'shipmentWidth') {
          input.value = props.shipmentWidth;
        } else if (input.key === 'shipmentHeight') {
          input.value = props.shipmentHeight;
        }
      });
    });

    return {
      inputType,
      setInputType,
      formData,
      t,
      emit,
    };
  },
  data() {
    return data.data();
  },
  methods: {
    handleInputChange(key: string, event: Event) {
      const target = event.target as HTMLInputElement;
      const value = target.value;
      
      // Clear validation error when user starts typing
      if (key === 'shipmentLength') {
        this.clearValidationError('length');
        
        // Validate: only numbers
        if (value && !/^\d+$/.test(value)) {
          return;
        }
        
        this.$emit('update:shipmentLength', {
          index: this.arrayIndex,
          value: value,
        });
      } else if (key === 'shipmentWidth') {
        this.clearValidationError('width');
        
        // Validate: only numbers
        if (value && !/^\d+$/.test(value)) {
          return;
        }
        
        this.$emit('update:shipmentWidth', {
          index: this.arrayIndex,
          value: value,
        });
      } else if (key === 'shipmentHeight') {
        this.clearValidationError('height');
        
        // Validate: only numbers
        if (value && !/^\d+$/.test(value)) {
          return;
        }
        
        this.$emit('update:shipmentHeight', {
          index: this.arrayIndex,
          value: value,
        });
      }
    },
    
    clearValidationError(fieldName: string) {
      const input = this.formData.form.inputs.find(input => 
        input.name === fieldName
      );
      if (input) {
        input.validation.state = true;
        input.validation.message = null;
      }
    },
    
    // Validation method
    validateDimensions() {
      let isValid = true;
      
      // Check length
      const fields = [
        { name: 'length', maxError: 'length_max_error' },
        { name: 'width', maxError: 'width_max_error' },
        { name: 'height', maxError: 'height_max_error' },
      ];

      fields.forEach(({ name, maxError }) => {
        const input = this.formData.form.inputs.find(field => field.name === name);
        if (!input) {
          return;
        }

        const value = input.value;

        if (!value) {
          input.validation.state = true;
          input.validation.message = null;
          return;
        }

        const numValue = parseInt(value, 10);

        if (numValue >= 9999) {
          input.validation.state = false;
          input.validation.message = this.t(maxError);
          isValid = false;
          return;
        }

        input.validation.state = true;
        input.validation.message = null;
      });

      return isValid;
    },
  },
});
</script>

