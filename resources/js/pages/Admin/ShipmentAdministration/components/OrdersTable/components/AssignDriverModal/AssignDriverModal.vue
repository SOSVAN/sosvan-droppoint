<template>
  <Modal
    v-if="isModalOpen"
    @close="$emit('closeModal')"
    :headerWithBorder="!successResponse ? true : false"
    :modalTitle="$t('assign_driver').toUpperCase()"
    :modalWidth="!successResponse ? '36.875rem' : '23.438rem'"
    :modalHeight="'auto'"
  >
    <template v-slot:body>
      <div class="assign-driver-modal-body">
        <div v-if="!successResponse" class="assign-driver-main-wrapper">
          <div class="assign-driver-information-wrapper">
            <p class="assign-driver-information-name">{{ $t('order_number') }}:</p>
            <span>{{ selectedOrder.shipment_code }}</span>
          </div>
          <div class="assign-driver-information-wrapper">
            <p class="assign-driver-information-name">{{ $t('shipping_from') }}:</p>
            <span>{{ selectedOrder.pickup.address }}, {{ selectedOrder.pickup_city.name }}</span>
          </div>
          <div
            class="assign-driver-information-wrapper"
            v-if="selectedOrder?.delivery_type.name === 'drop-point'"
          >
            <p class="assign-driver-information-name">{{ $t('shipping_to') }}:</p>
            <span
              >{{ selectedOrder?.drop_off?.address }}, {{ selectedOrder.delivery_city.name }}</span
            >
          </div>

          <div
            class="assign-driver-information-wrapper"
            v-if="selectedOrder?.delivery_type.name === 'address'"
          >
            <p class="assign-driver-information-name">{{ $t('shipping_to') }}:</p>
            <span>{{ selectedOrder?.drop_off }}, {{ selectedOrder.delivery_city.name }}</span>
          </div>
          <div class="assign-driver-modal-divider"></div>
          <div class="assign-driver-information-wrapper">
            <p class="assign-driver-information-name">{{ $t('list_free_drivers') }}:</p>
          </div>
          <!-- Drivers -->
          <div class="assign-driver-modal-main-content">
            <ul v-if="availableDrivers.length > 0" class="driver-list">
              <li
                v-for="(item, index) in availableDrivers"
                :key="index"
                class="driver-list-item"
                v-bind:class="[
                  driverId && item.driver.id !== driverId
                    ? 'disabled-driver-selection'
                    : 'enabled-driver-selection',
                ]"
              >
                <img
                  :src="generateDriverImagePath(item)"
                  alt="user-avatar"
                  v-bind:class="
                    driverId && item.driver.id === driverId
                      ? 'driver-avatar-assigned'
                      : 'driver-avatar'
                  "
                />
                <p class="driver">{{ item.name }} {{ item.surname }}</p>
                <div class="driver-credentials">
                  <span>{{ item.driver.driver_code }}</span>
                  <span>{{ item.phone }}</span>
                </div>
                <Button
                  :btnTitle="driverId && item.driver.id === driverId ? $t('cancel') : $t('assign')"
                  :btnWidth="'8.75rem'"
                  v-bind:class="[
                    driverId && item.driver.id === driverId
                      ? 'cancel-driver-button'
                      : 'assign-driver-button',
                  ]"
                  @click="handleDriverSelection(item.driver.id)"
                  :disabled="driverId && item.driver.id !== driverId"
                />
              </li>
            </ul>
            <div v-else class="no-drivers-messege">
              <p>{{ $t('no_drivers') }}</p>
            </div>
          </div>
          <!-- END Drivers -->
          <!-- Modal Footer -->
          <div class="assign-driver-modal-divider"></div>
          <div class="assign-driver-modal-bottom-buttons">
            <Button
              v-for="(item, index) in bottomModalButtons"
              :key="index"
              v-bind:class="[index !== 1 ? 'button-back' : '']"
              @click="handleModalButtonsClick(item.action)"
              :btnTitle="$t(item.title)"
              :btnWidth="'11.875rem'"
            />
          </div>
        </div>
        <div v-if="successResponse" class="assign-driver-success-response">
          <img src="/icons/small-icons/delivery-courier.svg" alt="completed-icon" />
          <p>
            {{ $t('shipment_no') }} {{ selectedOrder.shipment_code }}
            {{ $t('driver_assign_success') }}!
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
    const [driverId, setDriverId] = useState(undefined);
    const [successResponse, setSuccessResponse] = useState(false);
    const availableDrivers = computed(() => {
      return store.getters.getAllAvailableDrivers;
    });

    const generateDriverImagePath = (driver) => {
      if (driver.image) {
        let image = JSON.parse(driver.image); // If image are JSON string
        return `/storage/user/${driver.id}/${image}`;
      }
      return '/images/incognito.png';
    };
    const bottomModalButtons = [
      { title: 'cancel', action: 'cancel' },
      { title: 'confirm_2', action: 'confirm' },
    ];
    const handleAssignDriver = async () => {
      await store.dispatch('assignDriver', {
        driverId: driverId.value,
        orderId: props.selectedOrder?.id,
        translate: t,
      });
      setSuccessResponse(true);
    };
    const handleDriverSelection = (id: number) => {
      if (!driverId.value) {
        setDriverId(id);
      } else {
        setDriverId(undefined);
      }
    };
    const handleModalButtonsClick = (action: string) => {
      switch (action) {
        case 'cancel':
          emit('closeModal');
          break;
        case 'confirm':
          handleAssignDriver();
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
      availableDrivers,
      setDriverId,
      driverId,
      handleDriverSelection,
      successResponse,
      generateDriverImagePath,
    };
  },
});
</script>
