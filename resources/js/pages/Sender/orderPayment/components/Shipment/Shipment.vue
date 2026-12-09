<template>
  <CardComponent class="second-shipment-information-card">
    <template #cardContent>
      <div class="shipment-information-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('shipment') }}</p>
        </div>
        <div class="flex-container">
          <div class="shipment-image-wrapper">
            <img :src="shipmentImage ? readImageFile(shipmentImage) : '/images/empty-image.svg'" />
          </div>
          <div class="main-shipment-content">
            <div class="data-title-wrapper">
              <p class="data-title">{{ $t('shipment_pickup_city') }}:</p>
            </div>
            <div class="data-subtitle-wrapper">
              <p class="data-subtitle">
                {{ pickupCityName }}
                <span class="span-wrapper">{{ pickupDroppointName }}</span>
              </p>
            </div>
            <div class="data-title-wrapper">
              <p class="data-title">{{ $t('shipment_delivery_city') }}:</p>
            </div>
            <div class="data-subtitle-wrapper">
              <p class="data-subtitle">
                <span class="span-wrapper">{{
                  deliveryAddress ? deliveryAddress : deliveryDroppointName
                  }}</span>
                <span v-if="deliveryApartment" class="span-wrapper"> Butas {{ deliveryApartment }}</span>
                {{ deliveryCityName }}
                <span v-if="deliveryZipCode" class="span-wrapper"> {{ deliveryZipCode }}</span>
              </p>
            </div>
            <div class="price-input-wrapper">
              <p class="price-input-title"><b>{{ $t('enter_shipping_cost') }}:</b></p>
              <b>{{ shipmentPrice }} Eur</b>
              <!-- <InputComponent v-for="(item, index) in form.inputs" :key="index" :name-input="item.name"
                :data-type="item.dataType" v-model:data="item.value" :isIconRight="true"
                :iconSrc="'/icons/small-icons/icon-small-eur.svg'" @input="handlePriceInput($event)"
                :msg="item.validation" :translation="''" /> -->
            </div>
          </div>
        </div>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import { defineComponent, ref, watch, computed } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import { IForm } from '../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';
import FormValidationService from '../../../../../services/formValidationService';
import { minimumShipmentCost } from '../../../../../services/priceService';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'Shipment',
  components: {
    CardComponent,
    InputComponent,
  },
  props: {
    pickupCityName: {
      type: String,
    },
    pickupDroppointName: {
      type: String,
    },
    deliveryCityName: {
      type: String,
    },
    deliveryDroppointName: {
      type: String,
    },
    shipmentImage: {
      type: File,
    },
    shipmentPrice: {
      type: String,
    },
    deliveryAddress: {
      type: String,
    },
    deliveryApartment: {
      type: String,
    },
    deliveryZipCode: {
      type: String,
    },
  },
  emits: ['update:shipmentPrice', 'isPriceInputValid'],
  setup(_, { emit }) {
    const priceInputValue = ref(null);
    const store = useStore();
    const orderData = computed(() => {
      return store.getters.getSenderOrderData;
    });

    const form = ref({
      inputs: <IInput[]>[
        <IInput>{
          key: 'price',
          name: 'price',
          dataType: InputDataTypes.NUMBER,
          value: '',
          validation: {
            state: true,
            message: '',
            rules: {
              required: { message: 'required_field' },
              minimumCost: { message: 'minimum_shipment_cost', value: minimumShipmentCost },
            },
          },
        },
      ],
    });

    const validatePrice = () => {
      let allPricesSet = true;

      orderData.value.forEach(order => {
        if (order.price === undefined || order.price === null || order.price === 0) {
          allPricesSet = false;
        }
      });

      return allPricesSet;

      // const input = form.value.inputs.find((input) => input.name === 'price');
      // if (!priceInputValue.value) {
      //   input.validation.state = false;
      //   input.validation.message = 'required_field';
      //   emit('isPriceInputValid', false);
      //   return false;
      // } else if (parseFloat(priceInputValue.value) < minimumShipmentCost) {
      //   input.validation.state = false;
      //   input.validation.message = 'minimum_shipment_cost';
      //   emit('isPriceInputValid', false);
      //   return false;
      // } else {
      //   input.validation.state = true;
      //   input.validation.message = '';
      //   emit('isPriceInputValid', true);
      //   return true;
      // }
    };

    const handlePriceInput = (event: Event) => {
      const inputElement = event.target as HTMLInputElement;
      priceInputValue.value = inputElement.value;
      validatePrice();
      emit('update:shipmentPrice', priceInputValue.value);
    };

    return { form, minimumShipmentCost, handlePriceInput, priceInputValue, validatePrice };
  },
  methods: {
    readImageFile(image) {
      if (image instanceof File) {
        return URL.createObjectURL(image);
      } else if (typeof image === 'string') {
        return image;
      } else {
        return '/images/empty-image.svg';
      }
    },
    onFormSubmit() {
      const isValid = FormValidationService.validate(this.form.inputs);
      return isValid;
    },
  },
});
</script>
