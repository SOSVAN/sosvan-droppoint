<template>
  <div class="register-selected-user-type-wrapper">
    <h3>{{ $t(userType) }}</h3>
  </div>
  <div class="register-form-container">
    <div id="register-form">
      <div id="register-form-header" class="register-form-containers">
        <h3>{{ $t('reset_password') }}</h3>
      </div>
      <div id="register-form-inputs">
        <InputComponent
          v-for="(input, index) in formInputs.form.inputs"
          :key="index"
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
      </div>
      <div class="register-form-containers register-form-button">
        <ButtonComponent
          v-on:click="resetPassword"
          :btnTitle="$t('reset_password')"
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
import { computed, defineComponent, ref, watch } from 'vue';
import { useStore } from 'vuex';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import InputComponent from '../../../../components/input/InputComponent.vue';
import { IInput } from '../../../../interfaces/IInput.interface';
import FormValidationService from '../../../../services/formValidationService';
import { routesConst } from '../../../../routes';
import data from './data';
import './styles.scss';
import { useRoute, useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'ResetPasswordForm',
  components: {
    ButtonComponent,
    InputComponent,
  },
  props: {
    password: {
      type: String,
    },
    password_confirmation: {
      type: String,
    },
    token: {
      type: String,
    },
  },
  setup() {
    const store = useStore();
    const { t } = useI18n();
    const router = useRouter();
    const route = useRoute();
    if (store.getters.getUserType === null) {
      store.dispatch('setUserType', 'sender');
    }
    const userType = computed(() => store.getters.getUserType);
    const formInputs = ref(data.data(userType.value));
    const token = route.query.token;
    const email = route.query.email;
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
      token,
      email,
      isButonLoading
    };
  },
  data() {
    return data.data(this.userType);
  },
  methods: {
    async resetPassword() {
      const isValid = FormValidationService.validate(this.formInputs.form.inputs);

      let data = {};
      const translate = this.t;
      this.formInputs.form.inputs.map((input: IInput) => {
        return Object.assign(data, { [input.key]: input.value });
      });
      Object.assign(data, { resetToken: this.token, email: this.email });

      if (isValid) {
        try {
          await this.store.dispatch('resetPassword', { data, translate: translate }).then((res) => {
            if (res && res.data) {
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
  },
});
</script>
