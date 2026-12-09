<template>
  <div class="main-transportation-type-container">
    <div class="unauthorized-title-wrapper">
      <h3 class="unauthorized-title">{{ $t('sender') }} ({{ $t('without_registration') }})</h3>
    </div>
    

    <div id="unauthorized-sender">
      <div class="unauthorized-sender-content">
        <div class="delivery-type-card" v-for="(card, index) in cards" :key="index"
          @click="handleDeliveryTypeSelection(card.type)">
          <img :src="`${card.image}`" alt="image" />
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, onMounted } from 'vue';
import data from './data';
import { useStore } from 'vuex';
import { addressForm, droppointForm } from '../../../constants/orderForms';
import { DeliveryTypes } from '../../../store/sender/types';
import { routesConst } from '../../../routes';
import './styles.scss';

export default defineComponent({
  name: 'TransportationType',
  setup() {
    const store = useStore();
    const senderOrderData = computed(() => {
      return store.getters.getSenderOrderData;
    });

    return { 
      senderOrderData
    };
  },
  data() {
    return {
      ...data.data(),
      type: null,
    }
  },
  emits: [],
  methods: {
    async handleDeliveryTypeSelection(type: string) {
      console.log(`Selected type: ${type}`);
      await this.$store.dispatch('resetOrderData');
      await this.$store.dispatch('setDeliveryType', type);
      switch (type) {
        case DeliveryTypes.DROP_POINT:
          this.senderOrderData.push({ ...droppointForm });
          break;
        case DeliveryTypes.ADDRESS:
          this.senderOrderData.push({ ...addressForm });
          break;
      }
      this.senderOrderData[0].delivery_type = type;
      this.$router.push({ name: routesConst.SenderUnauthorizedNewOrder });
    },
  },
});
</script>

<style lang="scss" scoped>
</style>
