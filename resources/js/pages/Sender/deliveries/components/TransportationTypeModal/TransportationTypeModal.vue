<template>
  <div class="page">
    <ModalComponent
      v-if="showModal"
      @close="$emit('closeModal')"
      :modalWidth="'50rem'"
      :headerWithBorder="true"
      :modalTitle="$t('transportation_type').toUpperCase()"
    >
      <template v-slot:body>
        <TransportationTypes @selectedTransportationType="handleSelectedType" />
      </template>
      <template v-slot:button>
        <div class="button-wrapper">
          <ButtonComponent
            v-on:click="handleSubmit"
            :btnTitle="$t('next')"
            :btnWidth="'10.188rem'"
            :btnHeight="'2.688rem'"
          />
        </div>
      </template>
    </ModalComponent>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import ModalComponent from '../../../../../components/modal/Modal.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import TransportationTypes from './components/TransportationTypes.vue';
import { droppointForm, addressForm } from '../../../../../constants/orderForms';
import { DeliveryTypes } from '../../../../../store/sender/types';
import { routesConst } from '../../../../../routes';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'TransportationTypeModal',
  components: {
    ModalComponent,
    ButtonComponent,
    TransportationTypes,
  },
  props: {
    showModal: {
      type: Boolean,
    },
  },
  setup() {
    const store = useStore();
    const senderOrderData = computed(() => {
      return store.getters.getSenderOrderData;
    });
    return { senderOrderData };
  },
  emits: ['closeModal'],
  data() {
    return {
      selectedType: undefined,
    };
  },
  methods: {
    handleSelectedType(type: number) {
      this.selectedType = type;
    },
    async handleSubmit() {
      await this.$store.dispatch('resetOrderData');
      await this.$store.dispatch('setDeliveryType', this.selectedType);
      switch (this.selectedType) {
        case DeliveryTypes.DROP_POINT:
          this.senderOrderData.push({ ...droppointForm });
          break;
        case DeliveryTypes.ADDRESS:
          this.senderOrderData.push({ ...addressForm });
          break;
      }
      this.senderOrderData[0].delivery_type = this.selectedType;
      this.$router.push({ name: routesConst.SenderNewOrderPage });
    },
  },
});
</script>
