<template>
  <div class="business-register-container">
    <div class="business-register-card">
      <div class="business-register-header">
        <h3>{{ $t('create_business_account') }}</h3>
      </div>

      <!-- Steps Navigation -->
      <div class="steps-navigation">
        <div 
          v-for="(step, index) in steps" 
          :key="String(index)"
          :class="['step-item', { active: currentStep === Number(index), completed: Number(index) < currentStep }]"
          @click="goToStep(Number(index))"
        >
          <div class="step-number">{{ Number(index) + 1 }}</div>
          <span class="step-title">{{ $t(step.title) }}</span>
        </div>
      </div>

      <form @submit.prevent="handleRegister" class="business-register-form">
        <!-- Step 1: Personal Information -->
        <div v-if="currentStep === 0" class="step-content">
          
          <div class="form-row">
            <div class="form-group">
              <InputComponent
                name="name"
                data-type="text"
                :placeholder="$t('enter_name')"
                v-model:data="formData.name"
                :msg="validationErrors.name"
                :translation="$t('name') + ' *'"
                class="form-input"
                maxlength="50"
              />
            </div>
            <div class="form-group">
              <InputComponent
                name="surname"
                data-type="text"
                :placeholder="$t('enter_surname')"
                v-model:data="formData.surname"
                :msg="validationErrors.surname"
                :translation="$t('surname') + ' *'"
                class="form-input"
                maxlength="50"
              />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <InputComponent
                name="email"
                data-type="email"
                :placeholder="$t('enter_email')"
                v-model:data="formData.email"
                :msg="validationErrors.email"
                :translation="$t('email') + ' *'"
                class="form-input"
                maxlength="100"
              />
            </div>
            <div class="form-group">
              <InputComponent
                name="phone"
                data-type="text"
                :placeholder="$t('enter_phone')"
                v-model:data="formData.phone"
                :msg="validationErrors.phone"
                :translation="$t('phone') + ' *'"
                class="form-input"
                maxlength="20"
              />
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <InputComponent
                name="password"
                :dataType="passwordFieldType"
                :placeholder="$t('enter_password')"
                v-model:data="formData.password"
                :msg="validationErrors.password"
                :translation="$t('password') + ' *'"
                class="form-input"
                maxlength="50"
                @input="checkPasswordMatch"
                @toggle-password="togglePassword"
              />
            </div>
            <div class="form-group">
              <InputComponent
                name="password_confirmation"
                :dataType="passwordConfirmationFieldType"
                :placeholder="$t('confirm_password')"
                v-model:data="formData.password_confirmation"
                :msg="validationErrors.password_confirmation"
                :translation="$t('password_confirmation') + ' *'"
                class="form-input"
                maxlength="50"
                @input="checkPasswordMatch"
                @toggle-password="togglePassword"
              />
            </div>
          </div>
        </div>

        <!-- Step 2: Business Information -->
        <div v-if="currentStep === 1" class="step-content">
          
          <div class="form-group">
            <InputComponent
              name="business_name"
              data-type="text"
              :placeholder="$t('enter_business_name')"
              v-model:data="formData.business_name"
              :msg="validationErrors.business_name"
              :translation="$t('business_name') + ' *'"
              class="form-input"
              maxlength="100"
            />
          </div>

          <div class="form-group">
            <InputComponent
              name="business_code"
              data-type="text"
              :placeholder="$t('enter_business_code')"
              v-model:data="formData.business_code"
              :msg="validationErrors.business_code"
              :translation="$t('business_code') + ' *'"
              class="form-input"
              maxlength="20"
            />
          </div>

          <div class="form-group">
            <GoogleAddressInput
              :placeholder="$t('enter_business_address')"
              :translation="$t('business_address') + ' *'"
              :msg="validationErrors.business_address"
              :uniqueId="'business-address'"
              :initialAddress="formData.business_address"
              @updateAddressData="handleAddressData"
              class="form-input"
            />
          </div>

          <div class="form-row">
            <div class="form-group">
              <InputComponent
                name="business_city"
                data-type="text"
                :placeholder="$t('enter_business_city')"
                v-model:data="formData.business_city"
                :msg="validationErrors.business_city"
                :translation="$t('business_city') + ' *'"
                class="form-input"
                maxlength="50"
                :disabled="true"
              />
            </div>
            <div class="form-group">
              <InputComponent
                name="business_zip_code"
                data-type="text"
                :placeholder="$t('enter_business_zip_code')"
                v-model:data="formData.business_zip_code"
                :msg="validationErrors.business_zip_code"
                :translation="$t('business_zip_code')"
                class="form-input"
                maxlength="10"
                :disabled="!isZipCodeEnabled"
              />
            </div>
          </div>

          <div class="form-group">
            <InputComponent
              name="vat_number"
              data-type="text"
              :placeholder="$t('enter_vat_number')"
              v-model:data="formData.vat_number"
              :msg="validationErrors.vat_number"
              :translation="$t('vat_number')"
              class="form-input"
              maxlength="20"
            />
          </div>
        </div>

        <!-- Step 3: Agreements -->
        <div v-if="currentStep === 2" class="step-content">
          
          <div class="agreements">
            <Agreements />
          </div>
        </div>

        <!-- Step Navigation Buttons -->
        <div class="step-navigation-buttons">
          <button 
            v-if="currentStep > 0" 
            type="button" 
            @click="previousStep" 
            class="step-button step-button-secondary"
          >
            {{ $t('previous') }}
          </button>
          
          <button 
            v-if="currentStep < steps.length - 1" 
            type="button" 
            @click="nextStep" 
            class="step-button step-button-primary"
          >
            {{ $t('next') }}
          </button>
          
          <button 
            v-if="currentStep === steps.length - 1" 
            type="submit" 
            class="step-button step-button-primary"
            :disabled="isLoading"
          >
            {{ isLoading ? $t('creating_account') : $t('create_account') }}
          </button>
        </div>
      </form>

      <div class="form-divider">
        <div class="divider-line"></div>
        <span>{{ $t('or') }}</span>
        <div class="divider-line"></div>
      </div>

      <div class="form-footer">
        <span>{{ $t('already_have_business_account') }}</span>
        <router-link to="/business-login" class="login-link">
          {{ $t('login') }}
        </router-link>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, reactive, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import TextAreaComponent from '../../../../../components/TextArea/TextArea.vue';
import Agreements from '../../../Register/components/Agreements/Agreements.vue';
import GoogleAddressInput from '../../../../../components/GoogleInput/GoogleAddressInput.vue';
import './BusinessRegisterForm.scss';

export default defineComponent({
  name: 'BusinessRegisterForm',
  components: {
    InputComponent,
    ButtonComponent,
    TextAreaComponent,
    Agreements,
    GoogleAddressInput,
  },
  setup() {
    const router = useRouter();
    const store = useStore();
    const { t } = useI18n();

    const steps = [
      { title: 'personal_information' },
      { title: 'business_information' },
      { title: 'agreements' },
    ];
    const currentStep = ref(0);

    const formData = reactive({
      // Personal Information
      name: '',
      surname: '',
      email: '',
      phone: '',
      password: '',
      password_confirmation: '',
      
      // Business Information
      business_name: '',
      business_code: '',
      business_address: '',
      business_city: '',
      business_zip_code: '',
      vat_number: '',
      business_description: '',
      business_type: '',
    });

    const validationErrors = reactive({
      name: { state: true, message: '' },
      surname: { state: true, message: '' },
      email: { state: true, message: '' },
      phone: { state: true, message: '' },
      password: { state: true, message: '' },
      password_confirmation: { state: true, message: '' },
      business_name: { state: true, message: '' },
      business_code: { state: true, message: '' },
      business_address: { state: true, message: '' },
      business_city: { state: true, message: '' },
      business_zip_code: { state: true, message: '' },
      vat_number: { state: true, message: '' },
      business_description: { state: true, message: '' },
      business_type: { state: true, message: '' },
    });

    const isLoading = ref(false);
    const isZipCodeEnabled = ref(false);
    const passwordFieldType = ref('password');
    const passwordConfirmationFieldType = ref('password');

    // Watch for input changes to clear validation errors
    watch(() => formData.name, () => {
      if (validationErrors.name && !validationErrors.name.state) {
        validationErrors.name = { state: true, message: '' };
      }
    });

    watch(() => formData.surname, () => {
      if (validationErrors.surname && !validationErrors.surname.state) {
        validationErrors.surname = { state: true, message: '' };
      }
    });

    watch(() => formData.email, () => {
      if (validationErrors.email && !validationErrors.email.state) {
        validationErrors.email = { state: true, message: '' };
      }
    });

    watch(() => formData.phone, () => {
      if (validationErrors.phone && !validationErrors.phone.state) {
        validationErrors.phone = { state: true, message: '' };
      }
    });

    watch(() => formData.password, () => {
      if (validationErrors.password && !validationErrors.password.state) {
        validationErrors.password = { state: true, message: '' };
      }
    });

    watch(() => formData.password_confirmation, () => {
      if (validationErrors.password_confirmation && !validationErrors.password_confirmation.state) {
        validationErrors.password_confirmation = { state: true, message: '' };
      }
    });

    watch(() => formData.business_name, () => {
      if (validationErrors.business_name && !validationErrors.business_name.state) {
        validationErrors.business_name = { state: true, message: '' };
      }
    });

    watch(() => formData.business_code, () => {
      if (validationErrors.business_code && !validationErrors.business_code.state) {
        validationErrors.business_code = { state: true, message: '' };
      }
    });

    watch(() => formData.business_address, () => {
      if (validationErrors.business_address && !validationErrors.business_address.state) {
        validationErrors.business_address = { state: true, message: '' };
      }
    });

    watch(() => formData.business_city, () => {
      if (validationErrors.business_city && !validationErrors.business_city.state) {
        validationErrors.business_city = { state: true, message: '' };
      }
    });

    watch(() => formData.business_zip_code, () => {
      if (validationErrors.business_zip_code && !validationErrors.business_zip_code.state) {
        validationErrors.business_zip_code = { state: true, message: '' };
      }
    });

    watch(() => formData.vat_number, () => {
      if (validationErrors.vat_number && !validationErrors.vat_number.state) {
        validationErrors.vat_number = { state: true, message: '' };
      }
    });

    watch(() => formData.business_description, () => {
      if (validationErrors.business_description && !validationErrors.business_description.state) {
        validationErrors.business_description = { state: true, message: '' };
      }
    });

    watch(() => formData.business_type, () => {
      if (validationErrors.business_type && !validationErrors.business_type.state) {
        validationErrors.business_type = { state: true, message: '' };
      }
    });

    const checkPasswordMatch = () => {
      if (formData.password && formData.password_confirmation) {
        if (formData.password !== formData.password_confirmation) {
          validationErrors.password_confirmation = { 
            state: false, 
            message: 'passwords_not_match' 
          };
        } else {
          validationErrors.password_confirmation = { 
            state: true, 
            message: '' 
          };
        }
      }
    };

    const handleAddressData = (addressData: any) => {
      formData.business_address = addressData.address;
      formData.business_city = addressData.city;
      formData.business_zip_code = addressData.zip_code;
      
      // If Google didn't return zip code, enable manual input
      if (!addressData.zip_code || addressData.zip_code.trim() === '') {
        isZipCodeEnabled.value = true;
      } else {
        isZipCodeEnabled.value = false;
      }
    };

    const validateForm = () => {
      let isValid = true;
      let firstErrorStep = 0;
      
      // Reset all errors
      Object.keys(validationErrors).forEach(key => {
        validationErrors[key as keyof typeof validationErrors] = { state: true, message: '' };
      });

      // Personal Information Validation
      if (!formData.name) {
        validationErrors.name = { state: false, message: 'name_required' };
        isValid = false;
        firstErrorStep = 0;
      }

      if (!formData.surname) {
        validationErrors.surname = { state: false, message: 'surname_required' };
        isValid = false;
        firstErrorStep = 0;
      }

      if (!formData.email) {
        validationErrors.email = { state: false, message: 'email_required' };
        isValid = false;
        firstErrorStep = 0;
      } else if (!/\S+@\S+\.\S+/.test(formData.email)) {
        validationErrors.email = { state: false, message: 'email_invalid' };
        isValid = false;
        firstErrorStep = 0;
      }

      if (!formData.phone) {
        validationErrors.phone = { state: false, message: 'phone_required' };
        isValid = false;
        firstErrorStep = 0;
      } else if (!/^[0-9+]+$/.test(formData.phone)) {
        validationErrors.phone = { state: false, message: 'phone_invalid_characters' };
        isValid = false;
        firstErrorStep = 0;
      } else if (formData.phone.length > 20) {
        validationErrors.phone = { state: false, message: 'phone_too_long' };
        isValid = false;
        firstErrorStep = 0;
      }

      if (!formData.password) {
        validationErrors.password = { state: false, message: 'password_required' };
        isValid = false;
        firstErrorStep = 0;
      } else if (formData.password.length < 8) {
        validationErrors.password = { state: false, message: 'password_min_length' };
        isValid = false;
        firstErrorStep = 0;
      }

      if (!formData.password_confirmation) {
        validationErrors.password_confirmation = { state: false, message: 'password_confirmation_required' };
        isValid = false;
        firstErrorStep = 0;
      } else if (formData.password !== formData.password_confirmation) {
        validationErrors.password_confirmation = { state: false, message: 'passwords_not_match' };
        isValid = false;
        firstErrorStep = 0;
      }

      // Business Information Validation
      if (!formData.business_name) {
        validationErrors.business_name = { state: false, message: 'business_name_required' };
        isValid = false;
        if (firstErrorStep === 0) firstErrorStep = 1;
      }

      if (!formData.business_code) {
        validationErrors.business_code = { state: false, message: 'business_code_required' };
        isValid = false;
        if (firstErrorStep === 0) firstErrorStep = 1;
      }


      if (!formData.business_address) {
        validationErrors.business_address = { state: false, message: 'business_address_required' };
        isValid = false;
        if (firstErrorStep === 0) firstErrorStep = 1;
      }

      if (!formData.business_city) {
        validationErrors.business_city = { state: false, message: 'business_city_required' };
        isValid = false;
        if (firstErrorStep === 0) firstErrorStep = 1;
      }

      // business_zip_code validation - only if input is enabled
      if (isZipCodeEnabled.value && !formData.business_zip_code) {
        validationErrors.business_zip_code = { state: false, message: 'business_zip_code_required' };
        isValid = false;
        if (firstErrorStep === 0) firstErrorStep = 1;
      }

      // If there are errors, navigate to the first step with errors
      if (!isValid) {
        currentStep.value = firstErrorStep;
      }

      return isValid;
    };

    const handleRegister = async () => {
      if (!validateForm()) return;

      isLoading.value = true;
      try {
        // Use store action instead of fetch
        const userData = await store.dispatch('businessSenderRegister', { 
          data: formData, 
          translate: t 
        });
        
        // After successful registration, automatically login the user
        const loginData = {
          email: formData.email,
          password: formData.password
        };
        
        // Login the user automatically
        const loginResponse = await store.dispatch('businessSenderLogin', { 
          data: loginData, 
          translate: t 
        });
        
        // After successful login, check verification status
        if (loginResponse.roles && loginResponse.roles.includes('BusinessSender')) {
          // Check business verification status from response
          if (loginResponse.business_verified && loginResponse.business_active) {
            router.push('/business-dashboard');
          } else {
            router.push('/pending-verification');
          }
        } else {
          router.push('/');
        }
      } catch (error) {
        console.error('Registration error:', error);
        
        // Handle validation errors from server - don't show toast for these
        if (error.response?.data?.errors) {
          // Check if email already exists error
          if (error.response.data.errors.email && 
              error.response.data.errors.email.some((msg: string) => 
                msg.includes('unique') || msg.includes('already been taken') || msg.includes('email_unique')
              )) {
            // Redirect to login page with parameter
            router.push('/business-login?show_email_unique_info=true');
            return;
          }
          
          const normalizeKey = (val: string) => {
            if (typeof val !== 'string') return '';
            return val.startsWith('frontend.') ? val.replace(/^frontend\./, '') : val;
          };
          Object.keys(error.response.data.errors).forEach(key => {
            if (validationErrors.hasOwnProperty(key)) {
              const raw = error.response.data.errors[key][0];
              validationErrors[key as keyof typeof validationErrors] = { state: false, message: normalizeKey(raw) };
            }
          });
          
          // Find the first step with errors and navigate to it
          let firstErrorStep = 0;
          if (error.response.data.errors.name || error.response.data.errors.surname || error.response.data.errors.email || error.response.data.errors.phone || error.response.data.errors.password || error.response.data.errors.password_confirmation) {
            firstErrorStep = 0; // Personal Information step
          } else if (error.response.data.errors.business_name || error.response.data.errors.business_code || error.response.data.errors.business_address || error.response.data.errors.business_city || error.response.data.errors.business_zip_code) {
            firstErrorStep = 1; // Business Information step
          }
          
          // Navigate to the step with errors
          currentStep.value = firstErrorStep;
        } else {
          // Only show toast for non-validation errors
          const { useToast } = await import('vue-toast-notification');
          const $toast = useToast();
          const errorMessage = error.response?.data?.message || error.message || 'something_is_wrong';
          $toast.error(t(errorMessage.replace(/^frontend\./, '')));
        }
      } finally {
        isLoading.value = false;
      }
    };

    const goToStep = (index: number) => {
      currentStep.value = index;
    };

    const nextStep = () => {
      if (currentStep.value < steps.length - 1) {
        currentStep.value++;
      }
    };

    const previousStep = () => {
      if (currentStep.value > 0) {
        currentStep.value--;
      }
    };

    const togglePassword = (fieldName: string) => {
      if (fieldName === 'password') {
        passwordFieldType.value = passwordFieldType.value === 'password' ? 'text' : 'password';
      } else if (fieldName === 'password_confirmation') {
        passwordConfirmationFieldType.value = passwordConfirmationFieldType.value === 'password' ? 'text' : 'password';
      }
    };

    return {
      steps,
      currentStep,
      formData,
      validationErrors,
      isLoading,
      isZipCodeEnabled,
      passwordFieldType,
      passwordConfirmationFieldType,
      handleRegister,
      goToStep,
      nextStep,
      previousStep,
      checkPasswordMatch,
      handleAddressData,
      togglePassword,
    };
  },
});
</script>
