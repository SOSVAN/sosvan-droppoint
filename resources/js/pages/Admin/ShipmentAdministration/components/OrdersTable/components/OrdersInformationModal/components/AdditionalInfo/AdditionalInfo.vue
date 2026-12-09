<template>
  <div>
    <div class="drop-point-code-wrapper" v-if="['PAY', 'COMPLETED'].includes(selectedOrder.status)">
      <div class="orders-information-wrapper">
        <p class="orders-information-name">{{ $t('drop_point_code') }}:</p>
      </div>
      <div class="shipment-code-wrapper">
        <span>{{ selectedOrder?.drop_off?.drop_point_code }}</span>
      </div>
    </div>
    <div class="orders-information-modal-divider"></div>
    <p class="driver-title">{{ $t('driver_info') }}</p>
    <div class="orders-information-wrapper">
      <p class="orders-information-name">{{ $t('driver_id_code') }}:</p>
      <span>{{ selectedOrder?.driver?.driver_code }}</span>
    </div>
    <div class="orders-information-wrapper">
      <p class="orders-information-name">{{ $t('name_surname') }}:</p>
      <span>{{ selectedOrder?.driver?.user.name }} {{ selectedOrder?.driver?.user.surname }}</span>
    </div>
    <div class="orders-information-wrapper">
      <p class="orders-information-name">{{ $t('tel_nr') }}:</p>
      <span>{{ selectedOrder?.driver?.user.phone }}</span>
    </div>
    <div class="orders-information-wrapper">
      <p class="orders-information-name">{{ $t('email') }}:</p>
      <span>{{ selectedOrder?.driver?.user.email }}</span>
    </div>
  </div>
</template>
<script lang="ts">
import { computed, defineComponent } from 'vue';
import { Order } from '../../../../../../../../../store/admin/types';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'AdditionalInfo',
  components: {},
  props: {
    selectedOrder: {
      type: Object as () => Order,
    },
  },
  setup() {
    const store = useStore();

    return {
      store,
    };
  },
  data() {
    return {};
  },
  methods: {},
});
</script>
