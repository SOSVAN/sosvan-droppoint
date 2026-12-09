<template>
  <div class="main-transportation-type-container">
    <div class="unauthorized-title-wrapper">
      <h3 class="unauthorized-title">
        {{ $t('dp_method_title_1') }} <span>{{ $t('dp_method_title_2') }}</span>
      </h3>
    </div>

    <div id="unauthorized-sender">
      <div class="unauthorized-sender-content">
        <DeliveryMethodCards @select="handleDeliveryTypeSelection" />
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, onMounted } from 'vue';
import DeliveryMethodCards from '../../../components/DeliveryMethodCards/DeliveryMethodCards.vue';
import { useStore } from 'vuex';
import { addressForm, droppointForm } from '../../../constants/orderForms';
import { DeliveryTypes } from '../../../store/sender/types';
import { routesConst } from '../../../routes';
import './styles.scss';

export default defineComponent({
  name: 'TransportationType',
  components: { DeliveryMethodCards },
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
      type: null,
    }
  },
  emits: [],
  methods: {
    async handleDeliveryTypeSelection(type: string) {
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
