<template>
  <div class="register-selected-user-type-wrapper">
    <h3>{{ $t(userType) }}</h3>
  </div>
  <div class="register-form-container">
    <div id="register-form">
      <div id="register-form-header" class="register-form-containers">
        <h3>{{ $t('register') }}</h3>
      </div>
      <div class="register-form-inputs-container">
        <div
          id="register-form-inputs"
          v-for="(input, index) in formInputs.form.inputs"
          :key="index"
        >
          <InputComponent
            v-if="input.name !== 'phone'"
            class="register-form-input"
            :name-input="input.name"
            :data-type="input.dataType"
            :placeholder="$t(input.placeholder)"
            v-model:data="input.value"
            :msg="input.validation"
            :translation="$t(input.name)"
            @toggle-password="toggle"
            :prefix="input.prefix"
          >
          </InputComponent>
          <PhoneInputComponent
            v-if="input.name === 'phone'"
            :translation="$t(input.name)"
            :msg="input.validation"
            @update:phone="(fullNumber) => (input.value = fullNumber)"
          />
        </div>
      </div>
      <div class="agreements">
        <Agreements />
      </div>
      <div class="register-form-containers register-form-button">
        <ButtonComponent
          v-on:click="register"
          :btnTitle="$t('register')"
          :btnWidth="'26.25rem'"
          :btnHeight="'2.813rem'"
          :isLoading="isButonLoading"
          :disabled="isButonLoading"
        />
      </div>
      <div class="divider">
        <div class="divider-border"></div>
        <span>{{ $t('or') }}</span>
        <div class="divider-border"></div>
      </div>
      <div class="register-form-containers register-form-button">
        <ButtonComponent
          v-on:click="handleUnauthorizedUser"
          :btnTitle="$t('send_without_registration')"
          :btnWidth="'26.25rem'"
          :btnHeight="'2.813rem'"
        />
      </div>
      <div class="register-form-footer">
        <span class="dont-have-account">{{ $t('have_account') }}?</span>
        <router-link class="login" to="/login">{{ $t('login') }}</router-link>
      </div>
    </div>
  </div>
</template>
<script lang="ts">
import { computed, defineComponent, ref, watch } from 'vue';
import { useStore } from 'vuex';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import { IInput } from '../../../../../interfaces/IInput.interface';
import Agreements from '../Agreements/Agreements.vue';
import FormValidationService from '../../../../../services/formValidationService';
import { routesConst } from '../../../../../routes';
import data from './data';
import './styles.scss';
import { useI18n } from 'vue-i18n';
import PhoneInputComponent from '../../../../../components/PhoneInput/PhoneInputComponent.vue';

export default defineComponent({
  name: 'RegisterForm',
  components: {
    ButtonComponent,
    InputComponent,
    Agreements,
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
  setup() {
    const store = useStore();
    const { t } = useI18n();
    const userType = computed(() => store.getters.getUserType);
    const formInputs = ref(data.data(userType.value));
    const isButonLoading = computed(() => {
      return store.getters.isUserButtonLoading;
    });

    watch(userType, (newUserType) => {
      // Update the formInputs ref when userType changes
      formInputs.value = data.data(newUserType);
    });
    return {
      store,
      userType,
      formInputs,
      t,
      isButonLoading
    };
  },
  data() {
    // @ts-ignore
    return data.data(this.userType);
  },
  methods: {
    async register() {
      const isValid = FormValidationService.validate(this.formInputs.form.inputs);

      let data = {};
      const translate = this.t;
      this.formInputs.form.inputs.map((input: IInput) => {
        return Object.assign(data, { [input.key]: input.value });
      });
      Object.assign(data, { registration_type: this.store.state.user.user_type });

      if (isValid) {
        try {
          await this.store.dispatch('register', { data, translate: translate }).then((res) => {
            if (res && res.success) {
              this.$router.push('/login');
            }
          });
        } catch (error) {}
      }
    },
    toggle(key: string) {
      let fieldName = this.formInputs.form.inputs.find((input) => input.name == key);

      if (fieldName.dataType == 'password') return (fieldName.dataType = 'text');
      if (fieldName.dataType == 'text') return (fieldName.dataType = 'password');
    },
    handleUnauthorizedUser() {
      this.store.dispatch('setUnauthorizedUser', true);
      this.$router.push({ name: routesConst.SenderUnauthorized });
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
