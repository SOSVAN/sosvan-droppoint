<template>
  <div class="business-modal-overlay" v-show="show" @click="closeModalOutside">
    <div class="business-modal-container" @click.stop>
      <div class="business-modal-header">
        <h2>{{ $t("business_chat_modal_title") }}</h2>
        <button class="business-modal-close" @click="closeModal">&times;</button>
      </div>
      <div class="business-modal-body">
        <form @submit.prevent="submitForm">
          <div class="business-form-group">
            <label for="business_message">{{ $t("business_chat_modal_message_label") }}</label>
            <textarea 
              id="business_message" 
              v-model="form.message" 
              rows="4" 
              required 
              :placeholder="$t('business_chat_modal_message_placeholder')"
            ></textarea>
            <span v-if="errors.message" class="business-error-message">{{ errors.message }}</span>
          </div>
          <div class="business-form-group">
            <label for="business_phone">{{ $t("business_chat_modal_phone_label") }}</label>
            <input 
              type="tel" 
              id="business_phone" 
              v-model="form.phone" 
              required 
              :placeholder="$t('business_chat_modal_phone_placeholder')"
              @input="validatePhone"
            >
            <span v-if="errors.phone" class="business-error-message">{{ errors.phone }}</span>
          </div>
          <button type="submit" class="business-submit-btn" :disabled="isSubmitting">
            {{ isSubmitting ? t('business_chat_modal_submission_pending') : t('business_chat_modal_submit') }}
          </button>
          <div 
            v-if="status.message" 
            class="business-status-message" 
            :class="status.type === 'success' ? 'business-status-success' : 'business-status-error'"
          >
            {{ status.message }}
          </div>
        </form>
      </div>
      <div class="business-modal-footer">
        <img src="/images/sosvanLogo.png" alt="Sosvan Logo" class="business-modal-logo">
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'ChatModal',
  props: {
    show: {
      type: Boolean,
      default: false
    }
  },
  emits: ['close', 'submit'],
  setup(props, { emit }) {
    const { t } = useI18n();
    const isSubmitting = ref(false);
    const form = ref({
      message: '',
      phone: ''
    });
    const errors = ref({
      message: '',
      phone: ''
    });
    const status = ref({
      message: '',
      type: '' as 'success' | 'error' | ''
    });

    const closeModal = () => {
      emit('close');
      resetForm();
    };

    const closeModalOutside = (event: Event) => {
      if (event.target === event.currentTarget) {
        closeModal();
      }
    };

    const resetForm = () => {
      form.value = {
        message: '',
        phone: ''
      };
      errors.value = {
        message: '',
        phone: ''
      };
      status.value = {
        message: '',
        type: ''
      };
    };

    const validatePhone = () => {
      const phoneRegex = /^[\+]?[0-9\s\-\(\)]{8,}$/;
      if (form.value.phone && !phoneRegex.test(form.value.phone)) {
        errors.value.phone = t('business_chat_modal_validation_phone_format');
      } else {
        errors.value.phone = '';
      }
    };

    const submitForm = async () => {
      // Reset errors
      errors.value = { message: '', phone: '' };
      status.value = { message: '', type: '' };
      
      // Validate form
      if (!form.value.message.trim()) {
        errors.value.message = t('business_chat_modal_validation_message_required');
        return;
      }
      
      if (!form.value.phone.trim()) {
        errors.value.phone = t('business_chat_modal_validation_phone_required');
        return;
      }
      
      validatePhone();
      if (errors.value.phone) {
        return;
      }

      try {
        isSubmitting.value = true;
        
        // API kvietimas į Laravel backend
        const response = await fetch('/api/business/contact', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify(form.value)
        });

        const result = await response.json();

        if (response.ok) {
          status.value = {
            message: result.message || t('business_chat_modal_success'),
            type: 'success'
          };
          emit('submit', { success: true, data: form.value });
          setTimeout(() => {
            closeModal();
          }, 1500);
        } else {
          // Klaidos apdorojimas
          if (result.errors) {
            if (result.errors.message) {
              errors.value.message = result.errors.message[0];
            }
            if (result.errors.phone) {
              errors.value.phone = result.errors.phone[0];
            }
          } else {
            status.value = {
              message: result.message || t('business_chat_modal_error'),
              type: 'error'
            };
          }
        }
        
      } catch (error) {
        console.error('Error submitting form:', error);
        status.value = {
          message: t('business_chat_modal_error'),
          type: 'error'
        };
      } finally {
        isSubmitting.value = false;
      }
    };

    // Reset form when modal closes
    watch(() => props.show, (newValue) => {
      if (!newValue) {
        resetForm();
      }
    });

    return {
      closeModal,
      closeModalOutside,
      submitForm,
      validatePhone,
      isSubmitting,
      form,
      errors,
      status,
      t
    };
  }
});
</script>

<style lang="scss" scoped>
@import '../../sass/variables';

/* Business Modal Styles */
.business-modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.business-modal-container {
  background-color: white;
  width: 90%;
  max-width: 500px;
  border-radius: 8px;
  overflow: hidden;
  animation: businessModalFadeIn 0.3s ease-out;
}

@keyframes businessModalFadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

.business-modal-header {
  padding: 20px;
  background-color: $red;
  color: white;
  position: relative;
  
  h2 {
    margin: 0 0 5px 0;
    font-size: 1.5rem;
    font-family: "Roboto";
    font-weight: 600;
    color: white;
  }
}

.business-modal-close {
  position: absolute;
  top: 15px;
  right: 15px;
  background: none;
  border: none;
  color: white;
  font-size: 1.5rem;
  cursor: pointer;
  padding: 0 5px;
  
  &:hover {
    opacity: 0.8;
  }
}

.business-modal-body {
  padding: 20px;
}

.business-form-group {
  margin-bottom: 15px;
  
  label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    font-family: "Roboto";
    color: $dark;
  }
  
  input, textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    font-family: "Roboto";
    box-sizing: border-box;
    
    &:focus {
      outline: none;
      border-color: $red;
      box-shadow: 0 0 0 2px rgba(196, 38, 45, 0.1);
    }
  }
  
  textarea {
    resize: vertical;
    min-height: 80px;
  }
}

.business-error-message {
  color: $red;
  font-size: 0.9rem;
  margin-top: 5px;
  display: block;
}

.business-submit-btn {
  width: 100%;
  padding: 12px;
  background-color: $red;
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  margin-top: 10px;
  transition: background-color 0.3s;
  font-family: "Roboto";
  
  &:hover {
    background-color: darken($red, 10%);
  }
  
  &:disabled {
    background-color: #ccc;
    cursor: not-allowed;
  }
}

.business-status-message {
  margin-top: 12px;
  padding: 10px 12px;
  border-radius: 6px;
  font-size: 0.95rem;
  font-family: 'Roboto';
  text-align: center;
}

.business-status-success {
  background-color: rgba(34, 197, 94, 0.12);
  color: #166534;
}

.business-status-error {
  background-color: rgba(239, 68, 68, 0.12);
  color: #b91c1c;
}

.business-modal-footer {
  padding: 15px;
  text-align: center;
  background-color: #f5f5f5;
}

.business-modal-logo {
  height: 50px;
  width: auto;
}

/* Responsive adjustments */
@media screen and (max-width: 480px) {
  .business-modal-container {
    width: 95%;
    margin: 20px;
  }
  
  .business-modal-header {
    h2 {
      font-size: 1.3rem;
    }
  }
  
  .business-form-group {
    label {
      font-size: 0.9rem;
    }
    
    input, textarea {
      font-size: 16px; // Prevent zoom on iOS
      padding: 12px;
    }
  }
  
  .business-submit-btn {
    font-size: 16px; // Prevent zoom on iOS
    padding: 14px 12px;
  }
}
</style>
