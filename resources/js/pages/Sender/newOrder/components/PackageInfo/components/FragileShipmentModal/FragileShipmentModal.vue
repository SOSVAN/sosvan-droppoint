<template>
  <ModalComponent
    v-if="showModal"
    @close="$emit('closeModal')"
    :modalWidth="'33.438rem'"
    :modalHeight="'auto'"
  >
    <template v-slot:body>
      <div class="fragile-shipment-modal-content">
        <p>
          “Dūžtanti siunta” - Qorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc
          vulputate libero et velit interdum, ac aliquet odio mattis. Class aptent taciti sociosqu
          ad litora torquent per conubia nostra, per inceptos himenaeos. Qorem ipsum dolor sit amet,
          consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio
          mattis. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos
          himenaeos.
        </p>
        <p>
          Qorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit
          interdum, ac aliquet odio mattis. Class aptent taciti sociosqu ad litora torquent per
          conubia nostra, per inceptos himenaeos.
        </p>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import ModalComponent from '../../../../../../../components/modal/Modal.vue';
import './styles.scss';

export default defineComponent({
  name: 'FragileShipmentModal',
  components: {
    ModalComponent,
  },
  props: {
    showModal: {
      type: Boolean,
    },
  },
  emits: ['closeModal'],
});
</script>
