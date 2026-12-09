<template>
  <div class="login-selected-user-type-wrapper">
    <h3>{{ userType ? $t(userType) : $t('admin') }}</h3>
  </div>
  <div class="login-form-container">
    <div id="login-form">
      <div id="login-form-header" class="login-form-containers">
        <h3>{{ $t('login') }}</h3>
        </div>
      <div id="login-form-inputs">
        <InputComponent v-for="(input, index) in formInputs.form.inputs" :key="index" class="login-form-input"
          :name-input="input.name" :data-type="input.dataType" :placeholder="$t(input.placeholder)"
          v-model:data="input.value" :msg="input.validation" :translation="$t(input.name)" @toggle-password="toggle">
        </InputComponent>
      </div>
      <div class="login-form-containers" id="login-form-password-reminder">
        <check-box-component @on-click="rememberMeToggle" :state="rememberMe === 1" :id="'rememberMe'"
          class="checkbox-component">
          <template #checkbox-text>{{ $t('remember') }}</template>
        </check-box-component>
        <button @click="handleForgotPassword">{{ $t('forget_password') }}?</button>
      </div>
      <div class="login-button-wrapper">
        <ButtonComponent v-on:click="login" :btnTitle="$t('login')" :btnWidth="'26.25rem'" :btnHeight="'2.813rem'"
          :isLoading="isButonLoading" :disabled="isButonLoading" />
      </div>
      <div v-if="isSender">
        <div class="divider">
          <div class="divider-border"></div>
          <span>{{ $t('or') }}</span>
          <div class="divider-border"></div>
        </div>
        <div class="login-form-containers login-form-button">
          <ButtonComponent v-on:click="handleUnauthorizedUser" :btnTitle="$t('send_without_registration')"
            :btnWidth="'26.25rem'" :btnHeight="'2.813rem'" />
        </div>
        <div class="login-form-footer">
          <span>{{ $t('not_registered') }}</span>
          <a href="https://app.sosvan.com/register" class="register">{{ $t('register') }}</a>
        </div>
      </div>
      <div v-else>
        <div class="login-form-footer">
          <span>{{ $t('not_registered') }}</span>
          <a href="https://app.sosvan.com/register" class="register">{{ $t('register') }}</a>
        </div>
      </div>
      <!--      <div v-if="isDriverOrDropPoint">-->
      <!--        <div class="login-form-footer">-->
      <!--          <span>{{ $t('not_registered') }}</span>-->
      <!--          <router-link to="/register" class="register">{{ $t('register') }}</router-link>-->
      <!--        </div>-->
      <!--      </div>-->
    </div>
  </div>
</template>
<script lang="ts">
import { computed, defineComponent, ref } from 'vue';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import CheckBoxComponent from '../../../../../components/checkBox/CheckBoxComponent.vue';
import { IInput } from '../../../../../interfaces/IInput.interface';
import { routesConst } from '../../../../../routes';
import data from './data';
import './styles.scss';
import { useRoute, useRouter } from 'vue-router';
import FormValidationService from '../../../../../services/formValidationService';

export default defineComponent({
  name: 'LoginComponent',
  components: {
    CheckBoxComponent,
    ButtonComponent,
    InputComponent,
  },
  setup() {
    const store = useStore();
    const router = useRouter();
    const route = useRoute();
    const { t } = useI18n();
    const formInputs = ref(data.data());
    const rememberMe = ref(0);

    const isAdminRoute = computed(() => route.path === '/login/admin');

    const userType = computed(() => {
      if (isAdminRoute.value) {
        return 'admin';
      }
      return store.getters.getUserType;
    });

    const isSender = computed(() => {
      return userType.value === 'sender' && route.fullPath !== '/login/admin';
    });

    const isDriverOrDropPoint = computed(() => {
      return userType.value === 'driver' || route.fullPath === '/drop-point/login';
    });
    const isButonLoading = computed(() => {
      return store.getters.isUserButtonLoading;
    });

    const login = async () => {
      const isValid = FormValidationService.validate(formInputs.value.form.inputs);
      if (isValid) {
        let loginData = {};
        formInputs.value.form.inputs.forEach((input: IInput) => {
          loginData[input.key] = input.value;
        });

        Object.assign(loginData, { 
          remember_me: rememberMe.value,
          user_type: userType.value
        });

        try {
          await store.dispatch('login', { data: loginData, translate: t }).then((res) => {
            // console.log('Login response:', res);
            // console.log('User type from store:', userType.value);
            
            // Redirect based on user_type from frontend, not backend roles
            if (userType.value === 'sender') {
              console.log('Redirecting to sender panel');
              router.push('/sender');
            } else if (userType.value === 'driver') {
              console.log('Redirecting to driver panel');
              router.push('/driver');
            } else if (userType.value === 'admin') {
              console.log('Redirecting to admin panel');
              router.push('/shipment-administration');
            } else {
              // Fallback to backend roles if user_type is not set
              if (res && res.roles && res.roles[0]) {
                switch (res.roles[0]) {
                  case 'Driver':
                    router.push('/driver');
                    break;
                  case 'Sender':
                    router.push('/sender');
                    break;
                  case 'Admin':
                    router.push('/shipment-administration');
                    break;
                }
              }
            }
          });
        } catch (error) { 
          console.error('Login error:', error);
        }
      }
    };

    const handleUnauthorizedUser = () => {
      store.dispatch('setUnauthorizedUser', true);
      router.push({ name: routesConst.SenderUnauthorized });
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
      handleUnauthorizedUser,
      isSender,
      isDriverOrDropPoint,
      isButonLoading
    };
  },
});
</script>
