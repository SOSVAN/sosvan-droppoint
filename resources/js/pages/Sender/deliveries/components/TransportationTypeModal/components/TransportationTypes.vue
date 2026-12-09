<template>
  <div class="main-wrapper">
    <p>{{ $t('select_transportation_type') }}:</p>
    <div class="cards-wrapper">
      <div
        v-for="(item, index) in data"
        :key="index"
        class="modal-delivery-type-card"
        @click="handleDeliveryTypeSelect(item.type)"
        :class="{ 'selected': deliveryType === item.type }"
      >
        <img :src="item.image" alt="delivery type" />
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useState } from '../../../../../../hooks/useState';
import data from './data';
import './styles.scss';

export default defineComponent({
  name: 'TransportationTypes',
  props: {
    showModal: {
      type: Boolean,
    },
  },
  setup() {
    const [deliveryType, setDeliveryType] = useState(undefined);
    return { deliveryType, setDeliveryType };
  },
  data() {
    return {
      data: data,
    };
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
