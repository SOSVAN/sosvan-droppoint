<template>
  <div class="driver-action-input-container">
    <div class="driver-action-input-group" v-if="!isSubmitted">
      <p>{{ $t('enter_shipment_recipient_code') }}:</p>
      <div class="driver-action-input">
        <InputComponent
          :key="inputData.key"
          :msg="inputData.validation"
          :data-type="inputData.dataType"
          :name-input="inputData.name"
          v-model:data="inputData.value"
        />
      </div>
      <div class="button-container">
        <ButtonComponent
          class="typeSubmitButton"
          @click="submitCode"
          :disabled="isButtonLoading"
          :isLoading="isButtonLoading"
        >
          <template #btnContent>
            <p class="button-text">{{ $t('confirm') }}</p>
          </template>
        </ButtonComponent>
      </div>
    </div>
    <div class="success-container" v-else>
      <div class="success-container-text">
        <img :src="ParcelIcon" />
        <div class="success-text">
          <p class="first-p">
            {{ $t('shipments') }} {{ order.shipment_code }} {{ $t('the_code_is_confirmed') }}
          </p>
          <p class="second-p">{{ $t('order_status_changed_to_delivered') }}</p>
        </div>
      </div>
      <div class="success-container-button">
        <ButtonComponent class="typeSubmitButton" @click="closeModal">
          <template #btnContent>
            <p class="button-text">{{ $t('return_to_orders') }}</p>
          </template>
        </ButtonComponent>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, ref } from 'vue';
import './orderConfirmationModalComponent.scss';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';
import FormValidationService from '../../../../../services/formValidationService';
import { useStore } from 'vuex';
import { IInput } from 'resources/js/interfaces/IInput.interface';
import { useI18n } from 'vue-i18n';
import ParcelIcon from '/images/parcel.png';

export default defineComponent({
  name: 'OrderConfirmationModalComponent',
  components: { InputComponent, ButtonComponent },
  props: {
    order: {
      type: Object,
      required: true,
    },
  },
  setup(props, { emit }) {
    const store = useStore();
    const isSubmitted = ref(false);
    const { t } = useI18n();
    const isButtonLoading = computed(() => {
      return store.getters.isDriverButtonLoading;
    });

    const closeModal = () => {
      emit('closeModal');
    };

    const inputData = ref(<IInput>{
      key: 'code',
      name: 'recipient_code',
      dataType: InputDataTypes.TEXT,
      placeholder: '',
      value: null,
      validation: {
        state: true,
        message: null,
        rules: {
          required: { message: t('field_required') },
        },
      },
    });

    const submitCode = async () => {
      const isValid = FormValidationService.validate([inputData.value]);
      if (isValid) {
        const recipientCode = inputData.value.value;
        try {
          const response = await store.dispatch('completePickupShipment', {
            recipient_code: recipientCode,
            translate: t,
          });
          if (response.success) {
            isSubmitted.value = true;
            emit('codeSubmitted');
          } else {
            isSubmitted.value = false;
          }
        } catch (error) {
          isSubmitted.value = false;
        }
      }
    };

    return {
      inputData,
      submitCode,
      isSubmitted,
      closeModal,
      ParcelIcon,
      t,
      isButtonLoading,
    };
  },
});
</script>
