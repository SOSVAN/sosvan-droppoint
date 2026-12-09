<template>
  <Modal v-if="isModalOpen" @close="$emit('closeModal')" :headerWithBorder="true"
    :modalTitle="$t('order_information').toUpperCase()" :modalWidth="'31.25rem'" :modalHeight="'auto'">
    <template v-slot:body>
      <div class="orders-information-modal-body orders-info-modal-body">
        <OrdersStatuses :selectedOrder="selectedOrder" />
        <!-- Order content -->
        <div class="orders-information-modal-divider"></div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('date_of_order') }}:</p>
          <span>{{ selectedOrder.created_at.slice(0, -6) }}</span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('order_no') }}:</p>
          <span>{{ selectedOrder.shipment_code }}</span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('shipping_from') }}:</p>
          <span>{{ selectedOrder.pickup.address }}, {{ selectedOrder.pickup_city.name }}</span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('shipping_to') }}:</p>
          <div v-if="selectedOrder.delivery_type.name === 'drop_point'">
            <span>{{ selectedOrder?.drop_off?.address }}, {{ selectedOrder.delivery_city?.name || 'No city' }}</span>
          </div>
          <div v-if="selectedOrder.delivery_type.name === 'address'">
            <span>{{ selectedOrder?.drop_off }}</span>
          </div>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('weight') }}:</p>
          <span>{{ formatWeight(selectedOrder?.order_details?.order_weight) }} kg</span>
        </div>

        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('sender_phone') }}:</p>
          <span>{{ selectedOrder?.sender_phone }}</span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('recipient_phone ') }}:</p>
          <span>{{ selectedOrder?.recipient_phone }}</span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('shipment_value') }}:</p>
          <span>{{ selectedOrder?.order_details?.item_price }} Eur</span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('shipment_contents') }}:</p>
          <span>
            {{ selectedOrder?.order_details?.order_description }}
          </span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('cost_of_transportation') }}:</p>
          <span>{{ selectedOrder?.price }} EUR</span>
        </div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">Vežėjo kaina:</p>
          <span>{{ selectedOrder?.driver_price }} EUR</span>
        </div>
        <div class="orders-information-modal-divider"></div>
        <div class="orders-information-wrapper">
          <p class="orders-information-name">{{ $t('shipment_code') }}:</p>
        </div>
        <div class="shipment-code-wrapper">
          <span>{{ selectedOrder.shipment_code }}</span>
        </div>
        <AdditionalInfo v-if="additionalInfoStatuses.includes(selectedOrder.status)" :selectedOrder="selectedOrder" />
      </div>
    </template>
  </Modal>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import { Order } from '../../../../../../../store/admin/types';
import Modal from '../../../../../../../components/modal/Modal.vue';
import OrdersStatuses from './components/OrdersStatuses/OrdersStatuses.vue';
import AdditionalInfo from './components/AdditionalInfo/AdditionalInfo.vue';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'OrdersFilterModal',
  components: { Modal, OrdersStatuses, AdditionalInfo },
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
  setup() {
    const store = useStore();
    const additionalInfoStatuses = ['RESERVED', 'DELIVERED', 'IN_TRANSIT', 'PAY', 'COMPLETED'];

    const formatWeight = (weightString) => {
      let weight = parseFloat(weightString);
      weight = parseFloat(weight.toPrecision(3));
      return weight.toString().replace(/(\.0+|(\.0*[1-9])0+)$/, '$2');
    };

    return {
      store,
      additionalInfoStatuses,
      formatWeight,
    };
  },
  data() {
    return {};
  },
  methods: {},
});
</script>
