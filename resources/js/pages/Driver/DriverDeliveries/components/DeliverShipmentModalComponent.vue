<template>
  <ModalComponent :isModalOpen="isModalOpen" @close="closeModal">
    <template #body>
      <div class="deliver-shipment-modal">
        <div class="modal-header">
          <h3>{{ $t('deliver_shipment') }}</h3>
          <button class="close-button" @click="closeModal">
            <i class="fas fa-times"></i>
          </button>
        </div>
        
        <div class="modal-body">
          <p class="instruction-text">
            {{ $t('enter_recipient_code') }}
          </p>
          
          <div class="input-group">
            <label for="recipient-code">{{ $t('recipient_code') }}</label>
            <input
              id="recipient-code"
              v-model="recipientCode"
              type="text"
              inputmode="numeric"
              maxlength="9"
              pattern="[0-9R]*"
              class="form-input"
              :placeholder="$t('recipient_code')"
              @input="onRecipientCodeInput"
              @keyup.enter="handleSubmit"
            />
          </div>
          
          <div class="button-group">
            <ButtonComponent 
              @click="closeModal" 
              :btnTitle="$t('cancel')" 
              class="cancel-button"
            />
            <ButtonComponent 
              @click="handleSubmit" 
              :btnTitle="$t('complete_delivery')" 
              class="submit-button"
              :disabled="!recipientCode.trim()"
            />
          </div>
        </div>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent, ref } from 'vue';
import { useStore } from 'vuex';
import ModalComponent from '../../../../components/modal/Modal.vue';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'DeliverShipmentModalComponent',
  components: {
    ModalComponent,
    ButtonComponent,
  },
  props: {
    isModalOpen: {
      type: Boolean,
      required: true,
    },
    order: {
      type: Object,
      required: true,
    },
  },
  emits: ['close', 'deliveryCompleted'],
  setup(props, { emit }) {
    const store = useStore();
    const { t } = useI18n();
    const recipientCode = ref('');

    const onRecipientCodeInput = (event: Event) => {
      const input = event.target as HTMLInputElement;
      let value = input.value.toUpperCase().replace(/[^0-9R]/g, '');

      if (value.startsWith('R')) {
        value = 'R' + value.slice(1).replace(/\D/g, '').slice(0, 8);
      } else {
        value = value.replace(/\D/g, '').slice(0, 4);
      }

      recipientCode.value = value;
      input.value = value;
    };

    const closeModal = () => {
      recipientCode.value = '';
      emit('close');
    };

    const handleSubmit = async () => {
      if (!recipientCode.value.trim()) {
        return;
      }

      try {
        await store.dispatch('completeDeliveryToAddressByDriver', {
          recipient_code: recipientCode.value.trim(),
          translate: t,
        });
        
        emit('deliveryCompleted', props.order);
        closeModal();
      } catch (error) {
        console.error('Error completing delivery:', error);
      }
    };

    return {
      recipientCode,
      onRecipientCodeInput,
      closeModal,
      handleSubmit,
      t,
    };
  },
});
</script>

<style scoped>
.deliver-shipment-modal {
  padding: 20px;
  max-width: 500px;
  width: 100%;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  border-bottom: 1px solid #e0e0e0;
  padding-bottom: 15px;
}

.modal-header h3 {
  margin: 0;
  color: #333;
  font-size: 1.5rem;
}

.close-button {
  background: none;
  border: none;
  font-size: 1.2rem;
  cursor: pointer;
  color: #666;
  padding: 5px;
}

.close-button:hover {
  color: #333;
}

.modal-body {
  padding: 10px 0;
}

.instruction-text {
  margin-bottom: 20px;
  color: #666;
  font-size: 1rem;
  line-height: 1.5;
}

.input-group {
  margin-bottom: 25px;
}

.input-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
}

.form-input {
  width: 100%;
  padding: 12px;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  font-size: 1rem;
  transition: border-color 0.3s ease;
}

.form-input:focus {
  outline: none;
  border-color: #007bff;
}

.button-group {
  display: flex;
  gap: 15px;
  justify-content: flex-end;
}

.cancel-button {
  background-color: #6c757d;
}

.submit-button {
  background-color: #28a745;
}

.submit-button:disabled {
  background-color: #6c757d;
  cursor: not-allowed;
}
</style>
