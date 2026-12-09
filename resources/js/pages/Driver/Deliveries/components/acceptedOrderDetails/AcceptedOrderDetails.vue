<template>
  <div>
    <div class="accepted-modal-body-header">
      <img :src="'/icons/24-hours-clock-icon.svg'" />
      <p>{{ $t('reserved') }}</p>
    </div>
    <div class="modal-accepted-delivery-content">
      <div>
        <p class="content-title">{{ $t('shipping_from') }}:</p>
        <p class="content" v-if="order?.pickup_type && order?.pickup_type.toLowerCase() === 'office'">
          {{ order?.pickup_address || '' }}<span v-if="order?.pickup_address && order?.pickup_address_city">, </span>{{ order?.pickup_address_city || '' }}
        </p>
        <p class="content" v-else>
          {{ order?.pickup?.address || '' }}<span v-if="order?.pickup?.address && order?.pickup_city?.name">, </span>{{ order?.pickup_city?.name || '' }}
        </p>
      </div>
      <div v-if="order?.delivery_type?.name === 'drop_point'">
        <p class="content-title">{{ $t('shipping_to') }}:</p>
        <p class="content">
          <span v-if="order?.is_udrop">
            {{ order?.drop_off?.address || '' }}, {{ order?.delivery_city?.name || '' }} (Pastomatas)
          </span>
          <span v-else>
            {{ order?.drop_off?.address || '' }}, {{ order?.delivery_city?.name || '' }}
          </span>
        </p>
      </div>
      <div v-if="order?.delivery_type?.name === 'address'">
        <p class="content-title">{{ $t('shipping_to') }}:</p>
        <p class="content">{{ order?.drop_off || '' }}</p>
      </div>
      <div>
        <p class="content-title" v-if="order?.is_udrop">{{ $t('udrop_size') }}</p>
        <p class="content-title" v-else>{{ $t('weight') }}</p>
        <p class="content" v-if="order?.is_udrop && order?.udrop_info">
          {{ order?.udrop_info?.label }} ({{ order?.udrop_info?.dimensions }})
        </p>
        <p class="content" v-else-if="order?.is_udrop && order?.udrop_size">
          Udrop {{ order?.udrop_size }}
        </p>
        <p class="content" v-else>
          <span v-if="(order?.order_details?.order_weight || 0) > 40">
            {{ $t('shipment_too_heavy') }}
          </span>
          <span v-else>
            {{ formatWeight(order?.order_details?.order_weight || 0) }} kg
          </span>
        </p>
      </div>
      <div v-if="order?.order_details?.length || order?.order_details?.width || order?.order_details?.height">
        <p class="content-title">{{ $t('shipment_dimensions') }}:</p>
        <p class="content">
          {{ order?.order_details?.length || 0 }} x 
          {{ order?.order_details?.width || 0 }} x 
          {{ order?.order_details?.height || 0 }} cm
        </p>
      </div>
      <div v-if="Number(order?.price) > 0">
        <p class="content-title">{{ $t('cost_of_transportation') }}:</p>
        <p class="content">{{ order?.price }} Eur</p>
      </div>
      <div v-if="getUser.driver_data">
        <p class="content-title">Vežėjo kodas:</p>
        <p class="content"><b>{{ getUser.driver_data.driver_code }}</b></p>
      </div>
      <div v-if="order?.pickup_deadline_note">
        <p class="content-title">{{ $t('pickup_deadline_note') }}:</p>
        <p class="content transport-info-value">{{ order.pickup_deadline_note }}</p>
      </div>
    </div>
    <div class="shipment-code-container">
      <p class="shipment-code-title">{{ $t('shipment_code') }}:</p>
      <p class="shipmen-code">
        {{ order?.shipment_code || '' }}
      </p>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, computed } from 'vue';
import './acceptedOrderDetails.scss';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import { useStore } from 'vuex';
export default defineComponent({
  name: 'AcceptedOrderDetails',
  components: {
    ButtonComponent,
  },
  setup() {
    const store = useStore();
    const getUser = computed(() => store.getters.getUser);

    return {
      getUser,
    }
  },
  props: {
    order: {
      type: Object,
      required: true,
    },
    formatWeight: {
      type: Function,
      required: true,
    },
  },
});
</script>
