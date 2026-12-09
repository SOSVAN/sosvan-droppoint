<template>
  <h2 class="dropPoint-title">{{ $t('drop_point') }}</h2>
  <div class="register-form-container">
    <div id="drop-point-register-form">
      <div id="register-form-header" class="register-form-containers">
        <h3>{{ $t('register') }}</h3>
      </div>
      
      <!-- Drop Point Type Selection -->
      <div class="drop-point-type-selection">
        <h4>{{ $t('select_drop_point_type') }}</h4>
        <div class="radio-group">
          <div 
            v-for="type in dropPointTypes" 
            :key="type.value" 
            class="radio-option"
          >
            <input
              type="radio"
              :id="type.value"
              :value="type.value"
              :checked="selectedDropPointType === type.value"
              @change="handleTypeSelection(type.value)"
            />
            <label :for="type.value">{{ $t(type.label) }}</label>
          </div>
        </div>
      </div>
      
      <div class="dropPoint-register-inputs-container">
        <div id="drop-point-register-form-inputs" v-for="input in form.inputs" :key="input.name">
          <InputComponent
            v-if="
              input.dataType !== InputDataTypes.HIDDEN &&
              input.name !== 'address' &&
              input.name !== 'phone'
            "
            class="register-form-input"
            :disabled="input.disabled"
            :name-input="input.name"
            :data-type="input.dataType"
            :placeholder="$t(input.placeholder)"
            v-model:data="input.value"
            :msg="input.validation"
            :translation="$t(input.name)"
            @toggle-password="toggle"
            :prefix="input.prefix"
          />
          <GoogleAddressInput
            v-if="input.name === 'address'"
            :placeholder="$t(input.placeholder)"
            :translation="$t(input.name)"
            :msg="input.validation"
            @updateAddressData="handleAddressData"
            @updateValidationMessage="handleValidationMessage(input.name, $event)"
          >
          </GoogleAddressInput>

          <PhoneInputComponent
            v-if="input.name === 'phone'"
            :translation="$t(input.name)"
            :msg="input.validation"
            @update:phone="(fullNumber) => (input.value = fullNumber)"
          />
        </div>
      </div>
      <div class="register-form-containers register-form-checkbox">
        <check-box-component
          @on-click="marketingAgreementToggle"
          :state="marketingAgreement"
          :id="'marketingAgreement'"
          class="checkbox-component"
        >
          <template #checkbox-text>
            <p class="register-form-checkbox-text">
              {{ $t('agree_oersonal_data_using') }}
            </p>
          </template>
        </check-box-component>
      </div>
      <div class="register-form-containers register-form-checkbox terms-of-use-container">
        <check-box-component
          @on-click="licenseAndAgreementToggle"
          :state="licenseAndAgreement"
          :id="'licenseAndAgreement'"
          class="checkbox-component"
        >
          <template #checkbox-text>
            <p class="register-form-checkbox-text">
              {{ $t('have_read_an_agree') }}
              <a @click="showModal = true">{{ $t('terms_of_use') }}</a> {{ $t('and') }}
              <a @click="showPrivacyPoliceModal = true">{{ $t('privacy_policy') }}.</a>
            </p>
          </template>
        </check-box-component>
      </div>
      <div class="register-form-containers register-form-button">
        <ButtonComponent
          id="register-button"
          class="typeSubmitButton"
          v-on:click="register"
          :isLoading="isButtonLoading"
          :disabled="isButtonLoading"
        >
          <template #btnContent>{{ $t('register') }}</template>
        </ButtonComponent>
      </div>
      <div class="register-form-containers">
        <span
          >{{ $t('have_account') }}?
          <router-link to="/drop-point/login">{{ $t('login') }}</router-link></span
        >
      </div>
    </div>
  </div>
  <PrivacyPoliceModal
    :showPrivacyPoliceModal="showPrivacyPoliceModal"
    @closeModal="showPrivacyPoliceModal = false"
  />
  <TermsOfUseModal :showModal="showModal" @closeModal="showModal = false" />
</template>
<script lang="ts">
import { defineComponent, computed, onMounted, ref } from 'vue';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import InputComponent from '../../../../components/input/InputComponent.vue';
import { IInput } from '../../../../interfaces/IInput.interface';
import './dropPointRegistration.scss';
import CheckBoxComponent from '../../../../components/checkBox/CheckBoxComponent.vue';
import { useStore } from 'vuex';
import FormValidationService from '../../../../services/formValidationService';
import ModalComponent from '../../../../components/modal/Modal.vue';
import { useRouter } from 'vue-router';
import DropdownComponent from '../../../../components/dropdown/DropdownComponent.vue';
import data from './data';
import TermsOfUseModal from './TermsOfUseModal/TermsOfUseModal.vue';
import PrivacyPoliceModal from './PrivacyPoliceModal/PrivacyPoliceModal.vue';
import { InputDataTypes } from '../../../../interfaces/enums/InputDataTypes.enum';
import { handleRequestSuccess } from '../../../../helpers/handleRequest';
import { useI18n } from 'vue-i18n';
import GoogleAddressInput from '../../../../components/GoogleInput/GoogleAddressInput.vue';
import PhoneInputComponent from '../../../../components/PhoneInput/PhoneInputComponent.vue';

export default defineComponent({
  name: 'RegistrationComponent',
  components: {
    ButtonComponent,
    InputComponent,
    CheckBoxComponent,
    ModalComponent,
    DropdownComponent,
    TermsOfUseModal,
    PrivacyPoliceModal,
    GoogleAddressInput,
    PhoneInputComponent,
  },
  props: {
    marketingAgreement: {
      type: Boolean,
    },
    licenseAndAgreement: {
      type: Boolean,
    },
    password: {
      type: String,
    },
    password_confirmation: {
      type: String,
    },
  },
  data() {
    return {
      ...data.data(),
      dropPointTypes: [
        { value: 'drop_point', label: 'drop_point' },
        { value: 'udrop', label: 'udrop' }
      ],
      selectedDropPointType: 'drop_point', // Default value
    };
  },
  setup() {
    const router = useRouter();
    const store = useStore();
    const { t } = useI18n();
    const isButtonLoading = computed(() => {
      return store.getters.isDroppointButtonLoading;
    });

    return {
      InputDataTypes,
      store,
      t,
      isButtonLoading,
      coordinates: {
        latitude: null,
        longitude: null,
      },
    };
  },
  methods: {
    handleTypeSelection(value: string) {
      this.selectedDropPointType = value;
    },
    handleValidationMessage(fieldName, { state, message }) {
      const input = this.form.inputs.find((input) => input.name === fieldName);
      if (input) {
        input.validation.state = state;
        input.validation.message = message;
      }
    },
    handleAddressData(addressData) {
      this.form.inputs.forEach((input) => {
        if (input.name === 'address') {
          input.value = addressData.address;
        } else if (input.name === 'city') {
          input.value = addressData.city;
        } else if (input.name === 'zip_code') {
          input.value = addressData.zip_code;
          // Jei zip_code gražinamas - užrakinti lauką, jei ne - leisti įrašyti rankomis
          input.disabled = !!addressData.zip_code;
        }
        this.coordinates.latitude = addressData.lat;
        this.coordinates.longitude = addressData.lng;
      });
    },
    async register() {
      const isValid = FormValidationService.validate(this.form.inputs);

      let data: any = {};

      this.form.inputs.map((input: IInput) => {
        return Object.assign(data, { [input.key]: input.value });
      });

      data.coordinates = this.coordinates;
      // Add drop point type to the data
      data.type = this.selectedDropPointType;

      if (isValid) {
        try {
          await this.store.dispatch('dropPointRegister', { payload: data, translate: this.t });
          this.$router.push('/drop-point/login');
        } catch (error) {
          const errorMessage =
            "Sorry, we couldn't complete your registration. Please try again later.";
          console.error('Error during registration:', errorMessage);
        }
      }
    },
    toggle(key: string) {
      let fieldName = this.form.inputs.find((input) => input.name == key);

      if (fieldName.dataType == 'password') return (fieldName.dataType = 'text');
      if (fieldName.dataType == 'text') return (fieldName.dataType = 'password');
    },
    marketingAgreementToggle(event: any) {
      return (this.marketingAgreement = event.target.checked);
    },
    licenseAndAgreementToggle(event: any) {
      return (this.licenseAndAgreement = event.target.checked);
    },
  },
});
</script>
