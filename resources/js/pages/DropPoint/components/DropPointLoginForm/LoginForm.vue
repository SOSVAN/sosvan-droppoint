<template>
  <div class="login-form-container">
    <h2 class="dropPoint-title">{{ $t('drop_point') }}</h2>
    <div id="login-form">
      <div id="login-form-header" class="login-form-containers">
        <h3>{{ $t('login') }}</h3>
      </div>
      <div id="login-form-inputs">
        <InputComponent
          v-for="(input, index) in formInputs.form.inputs"
          :key="index"
          class="login-form-input"
          :name-input="input.name"
          :data-type="input.dataType"
          :placeholder="$t(input.placeholder)"
          v-model:data="input.value"
          :msg="input.validation"
          :translation="$t(input.name)"
          @toggle-password="toggle"
        >
        </InputComponent>
      </div>
      <div class="login-form-containers" id="login-form-password-reminder">
        <check-box-component
          @on-click="rememberMeToggle"
          :state="rememberMe"
          :id="'rememberMe'"
          color="red"
          class="checkbox-component"
        >
          <template #checkbox-text>{{ $t('remember') }}</template>
        </check-box-component>
        <button @click="handleForgotPassword">{{ $t('forget_password') }}?</button>
      </div>
      <div class="login-form-containers login-form-button">
        <ButtonComponent
          id="login-button"
          class="typeSubmitButton"
          v-on:click="login"
          :isLoading="isButtonLoading"
          :disabled="isButtonLoading"
        >
          <template #btnContent>{{ $t('login') }}</template>
        </ButtonComponent>
      </div>
      <div class="login-form-footer">
        <span>{{ $t('not_registered') }}</span>
        <a href="https://app.sosvan.com/register" class="register">{{ $t('register') }}</a>
      </div>
    </div>
  </div>
</template>
<script lang="ts">
import { computed, defineComponent, ref } from 'vue';
import { useStore } from 'vuex';
import InputComponent from '../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import CheckBoxComponent from '../../../../components/checkBox/CheckBoxComponent.vue';
import { IInput } from '../../../../interfaces/IInput.interface';
import data from './data';
import './styles.scss';
import { useRoute, useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import FormValidationService from '../../../../services/formValidationService';
import { routesConst } from '../../../../routes';

export default defineComponent({
  name: 'LoginComponent',
  components: {
    CheckBoxComponent,
    ButtonComponent,
    InputComponent,
  },
  props: {},
  setup() {
    const store = useStore();
    const router = useRouter();
    const route = useRoute();
    const { t } = useI18n();
    const userType = computed(() => store.getters.getUserType);
    const formInputs = ref(data.data());
    const rememberMe = ref(0);
    const isButtonLoading = computed(() => {
      return store.getters.isUserButtonLoading;
    });

    const login = async () => {
      const isValid = FormValidationService.validate(formInputs.value.form.inputs);
      if (isValid) {
        let loginData = {};
        formInputs.value.form.inputs.forEach((input: IInput) => {
          loginData[input.key] = input.value;
        });

        Object.assign(loginData, { remember_me: rememberMe.value });

        try {
          await store.dispatch('login', { data: loginData, translate: t }).then(() => {
            if (store.state.is_authorized) {
              router.push('/drop-point');
            }
          });
        } catch (error) {}
      }
    };

    const handleForgotPassword = () => {
      store.dispatch('setUnauthorizedUser', true);
      router.push({ name: routesConst.ForgotPassword });
    };

    const toggle = (key: string) => {
      let passwordInput = formInputs.value.form.inputs.find((input: IInput) => input.name == key);
      if (passwordInput) {
        passwordInput.dataType = passwordInput.dataType === 'password' ? 'text' : 'password';
      }
    };

    const rememberMeToggle = (isChecked) => {
      rememberMe.value = isChecked ? 1 : 0;
    };

    return {
      store,
      userType,
      formInputs,
      rememberMe,
      login,
      toggle,
      rememberMeToggle,
      handleForgotPassword,
      t,
      route,
      isButtonLoading
    };
  },
});
</script>
