<template>
  <div class="dropdowns-container" ref="container">
    <div
      v-for="input in addressInputs.inputs"
      :key="input.name"
      :class="{ 'apartment-field': input.name === 'apartment' }"
    >
      <InputComponent
        v-if="input.name !== 'address'"
        :disabled="input.disabled || false"
        class=""
        :name-input="input.name"
        :data-type="input.dataType"
        :placeholder="$t(input.placeholder)"
        v-model:data="input.value"
        :msg="input.validation"
        :translation="$t(input.name)"
      />
      <GoogleAddressInput
        v-if="input.name === 'address'"
        :placeholder="$t(input.placeholder)"
        :translation="$t(input.name)"
        :msg="input.validation"
        :uniqueId="uniqueId"
        @updateAddressData="handleAddressData"
        :initialAddress="initialAddress"
        @addressSelected="handleAddressSelection"
        @updateValidationMessage="handleValidationMessage(input.name, $event)"
      >
      </GoogleAddressInput>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, onMounted, reactive, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import GoogleAddressInput from '../../../../../../../components/GoogleInput/GoogleAddressInput.vue';
import InputComponent from '../../../../../../../components/input/InputComponent.vue';
import FormValidationService from '../../../../../../../services/formValidationService';
import { isAddressDeliveryCity } from '../../../../../../../helpers/deliveryCities';
import { useStore } from 'vuex';
import data from './data';
import './styles.scss';

export default defineComponent({
  name: 'AddressInformation',
  components: {
    GoogleAddressInput,
    InputComponent,
  },
  props: {
    uniqueId: {
      type: String,
      required: true,
    },
    initialAddress: {
      type: String,
      default: '',
    },
    initialApartment: {
      type: String,
      default: '',
    },
    initialCity: {
      type: String,
      default: '',
    },
    initialZipCode: {
      type: String,
      default: '',
    },
  },
  emits: ['updateAddressInfo', 'addressSelectionChanged'],
  setup(props, { emit }) {
    const store = useStore();
    const addressInputs = reactive(data.data()).addressInputs;
    const isAddressSelected = ref(false);
    const route = useRoute();
    const container = ref<HTMLElement | null>(null);

    // Atėjus iš punktų paieškos su jau įrašytu adresu, parodome buto numerio lauką.
    onMounted(() => {
      if (route.query.focus !== 'apartment') {
        return;
      }
      setTimeout(() => {
        const field = container.value?.querySelector<HTMLInputElement>('.apartment-field input');
        if (!field) {
          return;
        }
        field.scrollIntoView({ block: 'center', behavior: 'smooth' });
        field.focus({ preventScroll: true });
      }, 700);
    });

    if (props.initialAddress) {
      const addressInput = addressInputs.inputs.find((input) => input.name === 'address');
      if (addressInput) addressInput.value = props.initialAddress;
    }

    if (props.initialCity) {
      const cityInput = addressInputs.inputs.find((input) => input.name === 'city');
      if (cityInput) cityInput.value = props.initialCity;
    }

    if (props.initialApartment) {
      const apartmentInput = addressInputs.inputs.find((input) => input.name === 'apartment');
      if (apartmentInput) apartmentInput.value = props.initialApartment;
    }

    if (props.initialZipCode) {
      const zipCodeInput = addressInputs.inputs.find((input) => input.name === 'zip_code');
      if (zipCodeInput) zipCodeInput.value = props.initialZipCode;
    }

    // Watch for manual changes to city and zip_code inputs
    watch(() => addressInputs.inputs.find(input => input.name === 'city')?.value, (newCity) => {
      if (newCity !== undefined) {
        emit('updateAddressInfo', {
          address: addressInputs.inputs.find(input => input.name === 'address')?.value || '',
          apartment: addressInputs.inputs.find(input => input.name === 'apartment')?.value || '',
          city: newCity,
          zip_code: addressInputs.inputs.find(input => input.name === 'zip_code')?.value || ''
        });
      }
    });

    watch(() => addressInputs.inputs.find(input => input.name === 'apartment')?.value, (newApartment) => {
      if (newApartment !== undefined) {
        emit('updateAddressInfo', {
          address: addressInputs.inputs.find(input => input.name === 'address')?.value || '',
          apartment: newApartment || '',
          city: addressInputs.inputs.find(input => input.name === 'city')?.value || '',
          zip_code: addressInputs.inputs.find(input => input.name === 'zip_code')?.value || ''
        });
      }
    });

    watch(() => addressInputs.inputs.find(input => input.name === 'zip_code')?.value, (newZipCode) => {
      if (newZipCode !== undefined) {
        emit('updateAddressInfo', {
          address: addressInputs.inputs.find(input => input.name === 'address')?.value || '',
          apartment: addressInputs.inputs.find(input => input.name === 'apartment')?.value || '',
          city: addressInputs.inputs.find(input => input.name === 'city')?.value || '',
          zip_code: newZipCode
        });
      }
    });

    const handleAddressSelection = (selected) => {
      isAddressSelected.value = selected;
      emit('addressSelectionChanged', selected);
    };

    const handleAddressData = (addressData) => {
      addressInputs.inputs.forEach((input) => {
        if (input.name === 'address') {
          input.value = addressData.address;
        } else if (input.name === 'apartment') {
          input.value = addressData.apartment || input.value || '';
        } else if (input.name === 'city') {
          input.value = addressData.city;
        } else if (input.name === 'zip_code') {
          input.value = addressData.zip_code;
        }
      });

      emit('updateAddressInfo', { 
        address: addressData.address, 
        apartment: addressData.apartment || addressInputs.inputs.find(input => input.name === 'apartment')?.value || '',
        city: addressData.city, 
        zip_code: addressData.zip_code 
      });
    };

    // Pristatymas adresu galimas tik Vilniuje, Kaune ir Klaipėdoje
    const isCityAllowed = () => {
      const city = addressInputs.inputs.find((input) => input.name === 'city')?.value;
      return !city || isAddressDeliveryCity(String(city));
    };

    const showCityError = () => {
      const input = addressInputs.inputs.find((input) => input.name === 'address');
      if (input) {
        input.validation.state = false;
        input.validation.message = 'dp_loc_cities_only';
      }
    };

    const handleValidationMessage = (fieldName, { state, message }) => {
      const input = addressInputs.inputs.find((input) => input.name === fieldName);
      if (input) {
        input.validation.state = state;
        input.validation.message = message;
      }
      if (fieldName === 'address' && state && !isCityAllowed()) {
        showCityError();
      }
    };

    const handleFormSubmit = () => {
      const isValid = FormValidationService.validate(addressInputs.inputs);
      if (!isValid) {
        return false;
      }
      if (!isCityAllowed()) {
        showCityError();
        return false;
      }

      return true;
    };

    return { container, addressInputs, handleAddressData, handleFormSubmit, handleAddressSelection, handleValidationMessage };
  },
});
</script>
