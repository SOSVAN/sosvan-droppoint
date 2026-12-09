<template>
  <div class="order-info-parent-container">
    <div class="order-info-modal-body-header">
      <h3 v-if="order.status == 'RESERVED'">
        <img src="/icons/24-hours-clock-icon.svg" />
        {{ $t('reserved') }}
      </h3>
      <h3 v-if="order.status == 'IN_TRANSIT'">
        <img src="/icons/small-icons/truck-small.svg" />
        {{ $t('in_progress') }}
      </h3>
      <h3 v-if="order.status == 'DELIVERED'">
        <img src="/icons/like-icon.svg" />
        {{ $t('delivered') }}
      </h3>
      <div class="fragile-container" v-if="!order.fragile">
        <img src="/icons/small-icons/fragile.svg" />
        <span>{{ $t('fragile_shipment') }}</span>
      </div>
    </div>
    <div class="modal-order-info-delivery-content">
      <div>
        <p class="content-title">{{ $t('shipping_from') }}:</p>
        <p class="content" v-if="order?.pickup_type && order?.pickup_type.toLowerCase() === 'office'">
          {{ order?.pickup_address || '' }}<span v-if="order?.pickup_address && order?.pickup_address_city">, </span>{{ order?.pickup_address_city || '' }}
        </p>
        <p class="content" v-else>
          {{ order?.pickup?.address || '' }}<span v-if="order?.pickup?.address && order?.pickup_city?.name">, </span>{{ order?.pickup_city?.name || '' }}
        </p>
      </div>
      <div>
        <p class="content-title">{{ $t('shipping_to') }}:</p>
        <p class="content" v-if="order?.delivery_type?.name === 'drop_point'">
          <span v-if="order?.is_udrop">
            {{ order?.drop_off?.address || '' }}<span v-if="order?.drop_off?.address && order?.delivery_city?.name">, </span>{{ order?.delivery_city?.name || '' }} (Pastomatas)
          </span>
          <span v-else>
            {{ order?.drop_off?.address || '' }}<span v-if="order?.drop_off?.address && order?.delivery_city?.name">, </span>{{ order?.delivery_city?.name || '' }}
          </span>
        </p>
        <p class="content" v-else-if="order?.delivery_type?.name === 'address'">
          {{ order?.drop_off || '' }}
        </p>
      </div>
      <div v-if="order?.delivery_type?.name === 'address'">
        <p class="content-title">{{ $t('recipient_phone') }}</p>
        <p class="content">{{ order?.recipient_phone || '' }}</p>
      </div>
      <div v-if="order?.delivery_type?.name === 'drop_point' && order?.drop_off?.user_phone">
        <p class="content-title">{{ $t('drop_point_phone') }}</p>
        <p class="content">+37069432000</p>
      </div>
      <div v-if="order.is_udrop">
        <p class="content-title">{{ $t('udrop_size') }}</p>
        <p class="content">{{ getUdropSizeLabel() }}</p>
      </div>
      <div v-else>
        <p class="content-title">{{ $t('weight') }}</p>
        <p class="content">{{ formatWeight(order?.order_details?.order_weight) }} kg</p>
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
      <div v-if="order?.status === 'DELIVERED' && order?.delivery_duration_formatted">
        <p class="content-title">Pristatymo trukmė:</p>
        <p class="content">{{ order?.delivery_duration_formatted }}</p>
      </div>
      <div v-if="order?.pickup_deadline_note">
        <p class="content-title">{{ $t('pickup_deadline_note') }}:</p>
        <p class="content transport-info-value">{{ order.pickup_deadline_note }}</p>
      </div>
    </div>
    <div class="shipment-code-container">
      <p class="shipment-code-title">{{ $t('shipment_code') }}:</p>
      <p class="shipmen-code">
        {{ order.shipment_code }}
      </p>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import './orderInfoModalComponent.scss';
import HoursIcon from '/icons/24-hours-clock-icon.svg';
import InDeliveryIcon from '/images/035-delivery 1.png';
import DeliveredIcon from '/icons/like-icon.svg';
import FragileIcon from '/images/pending-icon.png';
import ModalComponent from '../../../../../components/modal/Modal.vue';

export default defineComponent({
  name: 'OrderInfoModalComponent',
  components: {
    ModalComponent,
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
  setup(props) {
    const getUdropSizeLabel = () => {
      if (props.order.udrop_info && props.order.udrop_info.label) {
        return props.order.udrop_info.label;
      }
      return props.order.udrop_size || 'N/A';
    };

    return {
      HoursIcon,
      InDeliveryIcon,
      DeliveredIcon,
      FragileIcon,
      getUdropSizeLabel,
    };
  },
});
</script>
