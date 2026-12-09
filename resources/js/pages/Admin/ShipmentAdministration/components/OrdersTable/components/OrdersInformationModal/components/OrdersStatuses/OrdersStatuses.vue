<template>
  <div class="orders-statuses-wrapper">
    <div class="orders-statuses-item">
      <img :src="`/icons/small-icons/${statusIconSrc}`" alt="status-icon" />
      <span>{{ $t(statusText) }}</span>
    </div>
    <!-- IF FRAGILE -->
    <div v-if="selectedOrder.fragile === 1" class="orders-statuses-item">
      <img src="/icons/small-icons/attention.svg" alt="icon" />
      <span>{{ $t('fragile_shipment') }}</span>
    </div>
  </div>
</template>
<script lang="ts">
import { defineComponent, onMounted } from 'vue';
import { Order } from '../../../../../../../../../store/admin/types';
import { useState } from '../../../../../../../../../hooks/useState';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'OrdersStatuses',
  components: {},
  props: {
    selectedOrder: {
      type: Object as () => Order,
    },
  },
  setup(props) {
    const store = useStore();
    const [statusIconSrc, setStatusIconSrc] = useState('');
    const [statusText, setStatusText] = useState('');
    const returnOrderStatus = () => {
      switch (props.selectedOrder.status) {
        case 'RESERVED':
          setStatusIconSrc('clock-small.svg');
          setStatusText('reserved');
          break;
        case 'DELIVERED':
          setStatusIconSrc('thumbs-up-small.svg');
          setStatusText('delivered');
          break;
        case 'IN_TRANSIT':
          setStatusIconSrc('truck-small.svg');
          setStatusText('in_transit');
          break;
        case 'PAY':
          setStatusIconSrc('bill-small.svg');
          setStatusText('pay');
          break;
        case 'REGISTERED':
          setStatusIconSrc('box-small.svg');
          setStatusText('registered');
          break;
        case 'COMPLETED':
          setStatusIconSrc('completed-small.svg');
          setStatusText('completed');
          break;
        case 'DROP_POINT':
          setStatusIconSrc('warehouse.svg');
          setStatusText('drop_point');
          break;
        case 'READY':
          setStatusIconSrc('thumbs-up-small.svg');
          setStatusText('ready');
          break;
          case 'PENDING':
          setStatusIconSrc('clock-small.svg');
          setStatusText('pending');
          break;
          case 'UNPAYED':
          setStatusIconSrc('clock-small.svg');
          setStatusText('unpayed');
          break;
        default:
          setStatusIconSrc('');
          setStatusText('');
      }
    };
    onMounted(() => {
      returnOrderStatus();
    });
    return {
      store,
      statusIconSrc,
      statusText,
    };
  },
});
</script>
