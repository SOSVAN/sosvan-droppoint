<template>
  <Modal
    v-if="isModalOpen"
    @close="$emit('closeModal')"
    :modalWidth="'28.125rem'"
    :modalHeight="'auto'"
  >
    <template v-slot:body>
      <div class="completion-modal-body">
        <div v-if="!successResponse" class="initial-modal-content">
          <img src="/icons/small-icons/completed-small.svg" alt="completed-icon" />
          <!-- completion -->
          <div v-if="selectedOrder?.status === 'DELIVERED'" class="completion-modal-body-content">
            <p>
              {{ $t('confirm_shipment_completion') }}. {{ selectedOrder.shipment_code }}
              {{ $t('completion') }}?
            </p>
          </div>
          <!-- payment -->
          <div v-if="selectedOrder?.status === 'PAY'" class="completion-modal-body-content">
            <p>{{ $t('pay_shimpent_question') }} {{ selectedOrder.shipment_code }}?</p>
          </div>
          <div class="modal-bottom-buttons">
            <Button
              v-for="(item, index) in bottomModalButtons"
              :key="index"
              v-bind:class="[index !== 1 ? 'button-back' : '']"
              @click="handleModalButtonsClick(item.action)"
              :btnTitle="
                index === 0
                  ? $t('cancel')
                  : selectedOrder.status === 'DELIVERED'
                  ? $t('confirm_2')
                  : $t('pay')
              "
              :btnWidth="'11.875rem'"
              :btnHeight="'2.688rem'"
            />
          </div>
        </div>
        <div v-if="successResponse" class="success-response-content">
          <img src="/icons/small-icons/completed-small.svg" alt="completed-icon" />
          <p>
            {{ $t('shipment_no') }} {{ selectedOrder.shipment_code }}
            {{ $t('completion_confirmed_successful') }}
          </p>
        </div>
      </div>
    </template>
  </Modal>
</template>

<script lang="ts">
import { computed, defineComponent, watch } from 'vue';
import Modal from '../../../../../../../components/modal/Modal.vue';
import Button from '../../../../../../../components/button/ButtonComponent.vue';
import { Order } from '../../../../../../../store/admin/types';
import { useState } from '../../../../../../../hooks/useState';
import { useStore } from 'vuex';
import './styles.scss';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'PaymenAndOrderCompletionModal',
  components: { Modal, Button },
  props: {
    isModalOpen: {
      type: Boolean,
      default: false,
    },
    selectedOrder: {
      type: Object as () => Order,
    },
  },
  emits: ['closeModal'],
  setup(props, { emit }) {
    const store = useStore();
    const { t } = useI18n();
    const [successResponse, setSuccessResponse] = useState(false);
    const bottomModalButtons = [{ action: 'cancel' }, { action: 'confirm' }];
    const changeOrderStatus = async (status: string) => {
      await store.dispatch('confirmOrderCompletion', {
        orderId: props.selectedOrder?.id,
        data: {
          id: props.selectedOrder.id,
          driver_id: props.selectedOrder?.driver?.id,
          status: status,
        },
        translate: t,
      });
    };
    const handleModalButtonsClick = (action: string) => {
      switch (action) {
        case 'cancel':
          emit('closeModal');
          break;
        case 'confirm':
          if (props.selectedOrder.status === 'DELIVERED') {
            changeOrderStatus('COLLECTED');
            setSuccessResponse(true);
          }
          if (props.selectedOrder.status === 'PAY') {
            changeOrderStatus('COMPLETED');
            setSuccessResponse(false);
            emit('closeModal');
          }
          break;
      }
    };
    watch(
      () => props.isModalOpen,
      () => {
        if (!props.isModalOpen) {
          setSuccessResponse(false);
        }
      },
    );
    return {
      store,
      bottomModalButtons,
      handleModalButtonsClick,
      successResponse,
    };
  },
});
</script>
