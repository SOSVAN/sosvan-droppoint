<template>
  <div class="forgotPassword-selected-user-type-wrapper">
    <h3>{{ userType ? $t(userType) : $t('drop_point') }}</h3>
  </div>
  <div class="forgotPassword-form-container">
    <div id="forgotPassword-form">
      <div id="forgotPassword-form-header" class="forgotPassword-form-containers">
        <h3>{{ $t('Remind_password') }}</h3>
      </div>
      <div id="forgotPassword-form-inputs">
        <InputComponent
          v-for="(input, index) in formInputs.form.inputs"
          :key="index"
          class="forgotPassword-form-input"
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
      <div class="forgotPassword-button-wrapper">
        <ButtonComponent
          v-on:click="sendPasswordResetLink"
          :btnTitle="$t('Remind_password')"
          :btnWidth="'26.25rem'"
          :btnHeight="'2.813rem'"
          :disabled="isButonLoading"
          :isLoading="isButonLoading"
        />
      </div>
    </div>
  </div>
</template>
<script lang="ts">
import { computed, defineComponent, ref } from 'vue';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';
import InputComponent from '../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import { IInput } from '../../../../interfaces/IInput.interface';
import { routesConst } from '../../../../routes';
import data from './data';
import './styles.scss';
import { useRoute, useRouter } from 'vue-router';
import FormValidationService from '../../../../services/formValidationService';

export default defineComponent({
  name: 'PasswordFormComponent',
  components: {
    ButtonComponent,
    InputComponent,
  },
  data() {
    return data.data();
  },
  setup() {
    const store = useStore();
    const route = useRoute();
    const router = useRouter();
    const { t } = useI18n();
    const userType = computed(() => {
      return store.getters.getUserType;
    });
    const isButonLoading = computed(() => {
      return store.getters.isUserButtonLoading;
    });
    const formInputs = ref(data.data());
    const rememberMe = ref(0);

    const sendPasswordResetLink = async () => {
      const isValid = FormValidationService.validate(formInputs.value.form.inputs);
      if (isValid) {
        let forgotPasswordData = {};
        formInputs.value.form.inputs.forEach((input: IInput) => {
          forgotPasswordData[input.key] = input.value;
        });

        Object.assign(forgotPasswordData, { remember_me: rememberMe.value });

        try {
          await store
            .dispatch('sendPasswordResetLink', { data: forgotPasswordData, translate: t })
            .then((res) => {
              router.push('/login');
            });
        } catch (error) {}
      }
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
      route,
      rememberMe,
      sendPasswordResetLink,
      toggle,
      rememberMeToggle,
      isButonLoading
    };
  },
});
</script>
