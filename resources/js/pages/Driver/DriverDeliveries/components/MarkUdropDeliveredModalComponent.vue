<template>
  <div class="mark-udrop-delivered-parent-container">
    <div class="mark-udrop-delivered-modal-body-header">
      <h3>
        <img src="/icons/small-icons/truck-small.svg" />
        {{ $t('mark_udrop_delivered') }}
      </h3>
    </div>
    
    <div class="modal-order-info-delivery-content">
      <div>
        <p class="content-title">{{ $t('shipment_code') }}:</p>
        <p class="content">{{ order.shipment_code }}</p>
      </div>
      <div>
        <p class="content-title">{{ $t('udrop_size') }}:</p>
        <p class="content">{{ getUdropSizeLabel() }}</p>
      </div>
      <div>
        <p class="content-title">{{ $t('delivery_city') }}:</p>
        <p class="content">{{ getDeliveryCity() }}</p>
      </div>
    </div>
    
    <div class="confirmation-message-container">
      <p class="confirmation-text">{{ $t('confirm_udrop_delivery') }}</p>
    </div>
    
    <div class="button-container">
      <ButtonComponent 
        @click="closeModal" 
        :btnTitle="$t('cancel')" 
        class="cancel-button"
      />
      <ButtonComponent 
        @click="handleSubmit" 
        :btnTitle="$t('confirm_delivery')" 
        class="submit-button"
      />
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import { useI18n } from 'vue-i18n';
import './markUdropDeliveredModalComponent.scss';

export default defineComponent({
  name: 'MarkUdropDeliveredModalComponent',
  components: {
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
  emits: ['close', 'udropDeliveryCompleted'],
  setup(props, { emit }) {
    const store = useStore();
    const { t } = useI18n();

    const closeModal = () => {
      emit('close');
    };

    const getUdropSizeLabel = () => {
      if (props.order.udrop_info && props.order.udrop_info.label) {
        return props.order.udrop_info.label;
      }
      return props.order.udrop_size || 'N/A';
    };

    const getDeliveryCity = () => {
      if (props.order.delivery_city && props.order.delivery_city.name) {
        return props.order.delivery_city.name;
      }
      return 'N/A';
    };

    const handleSubmit = async () => {
      try {
        await store.dispatch('markUdropAsDelivered', {
          order_id: props.order.id,
          translate: t,
        });
        
        emit('udropDeliveryCompleted', props.order);
        closeModal();
      } catch (error) {
        console.error('Error marking udrop as delivered:', error);
      }
    };

    return {
      closeModal,
      handleSubmit,
      getUdropSizeLabel,
      getDeliveryCity,
    };
  },
});
</script>
