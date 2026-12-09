<template>
  <div class="business-create-profile-container">
    <div class="business-create-profile-card">
      <div class="business-create-profile-header">
        <h3>{{ $t('create_business_account') }}</h3>
      </div>

      <form @submit.prevent="handleSubmit" class="business-create-profile-form">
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

        <div class="form-row">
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
            <InputComponent
              name="business_phone"
              data-type="text"
              :placeholder="$t('enter_business_phone')"
              v-model:data="formData.business_phone"
              :msg="validationErrors.business_phone"
              :translation="$t('business_phone') + ' *'"
              class="form-input"
              maxlength="20"
              @input="validateBusinessPhoneInput"
            />
          </div>
        </div>

        <div class="form-group">
          <GoogleAddressInput
            :placeholder="$t('enter_business_address')"
            :translation="$t('business_address') + ' *'"
            :msg="validationErrors.business_address"
            :uniqueId="'business-address-create'"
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
              :placeholder="$t('business_city_auto_filled')"
              v-model:data="formData.business_city"
              :msg="validationErrors.business_city"
              :translation="$t('business_city') + ' *'"
              class="form-input"
              maxlength="50"
              disabled
            />
          </div>
          <div class="form-group">
            <InputComponent
              name="business_zip_code"
              data-type="text"
              :placeholder="$t('business_zip_code_auto_filled')"
              v-model:data="formData.business_zip_code"
              :msg="validationErrors.business_zip_code"
              :translation="$t('business_zip_code') + ' *'"
              class="form-input"
              maxlength="10"
              disabled
            />
          </div>
        </div>

        <div class="form-row">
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

        <div class="form-actions">
          <ButtonComponent
            @clicked="handleSubmit"
            :btnTitle="$t('create_account')"
            :btnWidth="'100%'"
            :btnHeight="'3rem'"
            :isLoading="isLoading"
            :disabled="isLoading"
          />
        </div>
      </form>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';
import InputComponent from '../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../components/button/ButtonComponent.vue';
import GoogleAddressInput from '../../../components/GoogleInput/GoogleAddressInput.vue';

export default defineComponent({
  name: 'BusinessCreateProfile',
  components: { InputComponent, ButtonComponent, GoogleAddressInput },
  setup() {
    const router = useRouter();
    const store = useStore();
    const { t } = useI18n();

    const formData = reactive({
      business_name: '',
      business_code: '',
      business_phone: '',
      business_address: '',
      business_city: '',
      business_zip_code: '',
      vat_number: '',
      business_description: '',
      business_type: '',
    });

    const validationErrors = reactive({
      business_name: { state: true, message: '' },
      business_code: { state: true, message: '' },
      business_phone: { state: true, message: '' },
      business_address: { state: true, message: '' },
      business_city: { state: true, message: '' },
      business_zip_code: { state: true, message: '' },
      vat_number: { state: true, message: '' },
    });

    const isLoading = ref(false);

    const handleAddressData = (addressData: any) => {
      formData.business_address = addressData.address;
      formData.business_city = addressData.city;
      formData.business_zip_code = addressData.zip_code;
    };

    const validateBusinessPhoneInput = (event: Event) => {
      const target = event.target as HTMLInputElement;
      const value = target.value;
      const cleanedValue = value.replace(/[^0-9+]/g, '');
      const limitedValue = cleanedValue.substring(0, 20);
      if (value !== limitedValue) {
        formData.business_phone = limitedValue;
        target.value = limitedValue;
      }
    };

    const validateForm = () => {
      let isValid = true;
      if (!formData.business_name) { validationErrors.business_name = { state: false, message: 'business_name_required' }; isValid = false; }
      if (!formData.business_code) { validationErrors.business_code = { state: false, message: 'business_code_required' }; isValid = false; }
      if (!formData.business_phone) { validationErrors.business_phone = { state: false, message: 'business_phone_required' }; isValid = false; }
      if (!formData.business_address) { validationErrors.business_address = { state: false, message: 'business_address_required' }; isValid = false; }
      if (!formData.business_city) { validationErrors.business_city = { state: false, message: 'business_city_required' }; isValid = false; }
      if (!formData.business_zip_code) { validationErrors.business_zip_code = { state: false, message: 'business_zip_code_required' }; isValid = false; }
      return isValid;
    };

    const handleSubmit = async () => {
      if (!validateForm()) return;
      isLoading.value = true;
      try {
        const res = await fetch('/api/business-sender/create-profile', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': `Bearer ${store.state.token}`,
          },
          body: JSON.stringify(formData),
        });
        if (!res.ok) {
          const err = await res.json().catch(() => ({}));
          if (res.status === 422 && err?.errors) {
            // Map backend validation errors to local field errors
            Object.keys(err.errors).forEach((key) => {
              if (key in validationErrors) {
                // Expecting translation keys like 'frontend.business_code_unique'
                const firstMsg = Array.isArray(err.errors[key]) ? err.errors[key][0] : err.errors[key];
                // Strip optional 'frontend.' prefix for consistency with existing forms
                const messageKey = typeof firstMsg === 'string' ? firstMsg.replace(/^frontend\./, '') : 'validation_error';
                // @ts-ignore
                validationErrors[key] = { state: false, message: messageKey };
              }
            });
          }
          throw err;
        }

        // Refresh user data to include new BusinessSender role
        try {
          await store.dispatch('refreshUserData');
        } catch (_) {}

        // After creating profile, check verification status and redirect
        const vRes = await fetch('/api/business/dashboard/verification-status', {
          headers: {
            'Authorization': `Bearer ${store.state.token}`,
            'Accept': 'application/json',
          },
        });
        if (vRes.ok) {
          const vData = await vRes.json();
          if (vData.data.is_verified) {
            router.push({ name: 'BusinessDashboard' });
          } else {
            router.push({ name: 'PendingVerification' });
          }
        } else {
          router.push({ name: 'PendingVerification' });
        }
      } catch (error: any) {
        const { useToast } = await import('vue-toast-notification');
        const $toast = useToast();
        if (error?.message && typeof error.message === 'string') {
          const translated = t(error.message.replace(/^frontend\./, '')) as string;
          $toast.error(translated || t('something_is_wrong'));
        } else if (error?.errors) {
          // Show first field error if available
          const firstField = Object.keys(error.errors)[0];
          const firstMsg = error.errors[firstField]?.[0];
          const translated = typeof firstMsg === 'string' ? t(firstMsg.replace(/^frontend\./, '')) : '';
          $toast.error(translated || t('something_is_wrong'));
        } else {
          $toast.error(t('something_is_wrong'));
        }
      } finally {
        isLoading.value = false;
      }
    };

    return {
      formData,
      validationErrors,
      isLoading,
      handleSubmit,
      handleAddressData,
      validateBusinessPhoneInput,
    };
  },
});
</script>

<style scoped>
.business-create-profile-container { max-width: 900px; margin: 0 auto; padding: 2rem 1rem; }
.business-create-profile-card { background: #fff; border-radius: .5rem; padding: 1.5rem; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-group { margin-bottom: 1rem; }
.business-create-profile-header h3 { margin: 0 0 1rem 0; }
</style>


