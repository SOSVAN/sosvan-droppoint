<template>
  <div class="business-login-container">
    <div class="business-login-card">
      <div class="business-login-header">
        <div style="font-size: 1.5rem; font-weight: 600;">{{ $t('business_login') }}</div>
      </div>

      <!-- Email unique info box -->
      <div class="email-unique-info-box">
        <div class="info-icon">ℹ️</div>
        <div class="info-text">
          {{ $t('email_already_exists_info') }}
          <a href="https://app.sosvan.com/register" target="_blank" class="register-external-link">
            {{ $t('register_now') }}
          </a>
        </div>
      </div>

      <form @submit.prevent="handleLogin" class="business-login-form">
        <div class="form-group">
          <InputComponent
            name="email"
            data-type="email"
            :placeholder="$t('enter_email')"
            v-model:data="formData.email"
            :msg="validationErrors.email"
            :translation="$t('email') + ' *'"
            class="form-input"
          />
        </div>

        <div class="form-group">
          <InputComponent
            name="password"
            :dataType="passwordFieldType"
            :placeholder="$t('enter_password')"
            v-model:data="formData.password"
            :msg="validationErrors.password"
            :translation="$t('password') + ' *'"
            class="form-input"
            @toggle-password="togglePassword"
          />
        </div>

        <div class="form-options">
          <button type="button" @click="handleForgotPassword" class="forgot-password-link">
            {{ $t('forgot_password') }}?
          </button>
        </div>

        <div class="form-actions">
          <ButtonComponent
            @clicked="handleLogin"
            :btnTitle="$t('login')"
            :btnWidth="'100%'"
            :btnHeight="'3rem'"
            :isLoading="isLoading"
            :disabled="isLoading"
            class="login-button"
          />
        </div>

        <div class="form-divider">
          <div class="divider-line"></div>
          <span>{{ $t('or') }}</span>
          <div class="divider-line"></div>
        </div>

        <div class="form-footer">
          <span>{{ $t('dont_have_business_account') }}</span>
          <router-link to="/business-register" class="register-link">
            {{ $t('create_business_account') }}
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, reactive, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import businessPushNotificationService from '../../../../../services/businessPushNotificationService';
import './BusinessLoginForm.scss';

export default defineComponent({
  name: 'BusinessLoginForm',
  components: {
    InputComponent,
    ButtonComponent,
  },
  setup() {
    const router = useRouter();
    const route = useRoute();
    const store = useStore();
    const { t } = useI18n();

    const formData = reactive({
      email: '',
      password: '',
    });

    const validationErrors = reactive({
      email: { state: true, message: '' },
      password: { state: true, message: '' },
    });

    const isLoading = ref(false);
    const showEmailUniqueInfo = ref(false);
    const passwordFieldType = ref('password');

    // Check for URL parameter on component mount
    onMounted(() => {
      showEmailUniqueInfo.value = route.query.show_email_unique_info === 'true';
    });


    const validateForm = () => {
      let isValid = true;
      
      if (!formData.email) {
        validationErrors.email = { state: false, message: 'email_required' };
        isValid = false;
      } else if (!/\S+@\S+\.\S+/.test(formData.email)) {
        validationErrors.email = { state: false, message: 'email_invalid' };
        isValid = false;
      } else {
        validationErrors.email = { state: true, message: '' };
      }

      if (!formData.password) {
        validationErrors.password = { state: false, message: 'password_required' };
        isValid = false;
      } else {
        validationErrors.password = { state: true, message: '' };
      }

      return isValid;
    };

    const checkAndRequestNotifications = async (loginResponse: any) => {
      try {
        // Tikrinti ar notifications enabled DB
        if (loginResponse.notifications_enabled) {
          // Tikrinti ar naršyklė palaiko
          if (!businessPushNotificationService.isSupported()) {
            // console.log('Push notifications not supported in this browser');
            return;
          }

          // Tikrinti dabartinį permission statusą
          const currentPermission = businessPushNotificationService.getPermissionStatus();
          
          if (currentPermission === 'default') {
            // Dar neklausė - klausiam dabar
            const result = await businessPushNotificationService.enableNotifications();
            
            if (result.success) {
              console.log('Push notifications enabled successfully');
            }
          } else if (currentPermission === 'granted') {
            // Jau turi permission - patikrinti ar subscribed
            const isSubscribed = await businessPushNotificationService.isSubscribed();
            if (!isSubscribed) {
              // Nėra subscription - subscribe
              await businessPushNotificationService.subscribe();
            }
          }
          // Jei 'denied' - nieko nedarom, user blokavo
        }
      } catch (error) {
        // Tyliai praleisti - nesustabdyti login proceso
        console.error('Error checking notifications:', error);
      }
    };

    const handleLogin = async () => {
      if (!validateForm()) return;

      isLoading.value = true;
      try {
        // Use store action instead of direct fetch (same pattern as regular login)
        const response = await store.dispatch('businessSenderLogin', {
          data: {
            email: formData.email,
            password: formData.password,
          },
          translate: t
        });

        if (response && response.has_business) {
          // User has business profile
          
          // Tikrinti push notifications jei verified
          if (response.business_verified) {
            // Tikrinti ar reikia paklausti notifications permission
            await checkAndRequestNotifications(response);
            
            router.push('/business-dashboard');
          } else {
            router.push('/pending-verification');
          }
        } else {
          // No business profile yet – send to create profile form
          router.push('/business-create-profile');
        }
      } catch (error) {
        console.error('Login error:', error);
        // Show specific error message from backend
        const { useToast } = await import('vue-toast-notification');
        const $toast = useToast();
        
        // Check if error has specific message
        if (error.response?.data?.message) {
          $toast.error(error.response.data.message, { position: 'top', duration: 10000 });
        } else {
          $toast.error(t('login_error'), { position: 'top', duration: 10000 });
        }
      } finally {
        isLoading.value = false;
      }
    };

    const handleForgotPassword = () => {
      router.push('/forgot-password');
    };

    const togglePassword = (fieldName: string) => {
      if (fieldName === 'password') {
        passwordFieldType.value = passwordFieldType.value === 'password' ? 'text' : 'password';
      }
    };

    return {
      formData,
      validationErrors,
      isLoading,
      showEmailUniqueInfo,
      passwordFieldType,
      handleLogin,
      handleForgotPassword,
      togglePassword,
    };
  },
});
</script>
