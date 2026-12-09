<template>
  <div class="main-wrapper">
    <p>{{ $t('select_transportation_type') }}:</p>
    <DeliveryMethodCards :selected="deliveryType" @select="handleDeliveryTypeSelect" />
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useState } from '../../../../../../hooks/useState';
import DeliveryMethodCards from '../../../../../../components/DeliveryMethodCards/DeliveryMethodCards.vue';
import './styles.scss';

export default defineComponent({
  name: 'TransportationTypes',
  components: { DeliveryMethodCards },
  props: {
    showModal: {
      type: Boolean,
    },
  },
  setup() {
    const [deliveryType, setDeliveryType] = useState(undefined);
    return { deliveryType, setDeliveryType };
  },
  emits: ['closeModal', 'selectedTransportationType'],
  methods: {
    handleDeliveryTypeSelect(type: string) {
      this.setDeliveryType(type);
      this.$emit('selectedTransportationType', this.deliveryType);
    },
  },
});
</script>
