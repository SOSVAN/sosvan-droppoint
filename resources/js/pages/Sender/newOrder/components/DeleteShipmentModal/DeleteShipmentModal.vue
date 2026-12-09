<template>
  <ModalComponent
    v-if="showModal"
    @close="$emit('closeModal')"
    :modalWidth="'28.25rem'"
    :modalHeight="'auto'"
  >
    <template v-slot:body>
      <div class="delete-shipment-modal-content">
        <img src="/icons/delete-can.svg" alt="delete-icon" />
        <p>{{ $t('remove_shipment') }}?</p>
        <div class="delete-shipment-modal-buttons">
          <Button
            v-for="(item, index) in buttons"
            :key="index"
            v-bind:class="[index !== 1 ? 'button-back' : '']"
            v-on:click="handleButtonAction(item.action)"
            :btnTitle="$t(item.title)"
            :btnWidth="'11.25rem'"
            :btnHeight="'2.688rem'"
          />
        </div>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import ModalComponent from '../../../../../components/modal/Modal.vue';
import Button from '../../../../../components/button/ButtonComponent.vue';
import { DeleteShipmentModalActions } from './types';
import './styles.scss';

export default defineComponent({
  name: 'DeleteShipmentModal',
  components: {
    ModalComponent,
    Button,
  },
  props: {
    showModal: {
      type: Boolean,
    },
    deleteShipmentIndex: {
      type: Number,
    },
  },
  emits: ['closeModal'],
  data() {
    return {
      buttons: [
        { title: 'cancel', action: DeleteShipmentModalActions.CANCEL },
        { title: 'remove', action: DeleteShipmentModalActions.DELETE },
      ],
    };
  },
  methods: {
    handleDeleteAdditionalShipment() {
      this.$store.dispatch('deleteAdditionalShipment', this.deleteShipmentIndex);
      this.$emit('closeModal');
    },
    handleButtonAction(action: string) {
      switch (action) {
        case DeleteShipmentModalActions.CANCEL:
          this.$emit('closeModal');
          break;
        case DeleteShipmentModalActions.DELETE:
          this.handleDeleteAdditionalShipment();
          break;
      }
    },
  },
});
</script>
