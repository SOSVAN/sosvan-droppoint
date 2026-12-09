<template>
  <ModalComponent
    v-if="showModal"
    @close="$emit('closeModal')"
    :modalWidth="'46.875rem'"
    :modalHeight="'auto'"
    :modalTitle="''"
    :headerWithBorder="true"
  >
    <template v-slot:body>
      <div class="failed-payment-modal-content-wrapper">
        <div>
          <img src="/icons/parcel.svg" alt="parcel" />
        </div>
        <div class="failed-payment-modal-content">
          <h6>{{ $t('order_failed') }}!</h6>
          <p>{{ $t('order_failed_message2') }}</p>
          <p>{{ $t('email') }}: <a href="mailto:hello@sosvan.com">hello@sosvan.com</a></p>
          <p>{{ $t('tel_nr_short') }}: <a href="tel:+37069432000">+37069432000</a></p>
          
        </div>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import ModalComponent from '../../../../../../../components/modal/Modal.vue';
import './style.scss';

export default defineComponent({
  name: 'FailedOfPaymentModal',
  components: { ModalComponent },
  props: {
    showModal: {
      type: Boolean,
    },
  },
  emits: ['closeModal'],

  data() {
    return {};
  },
  methods: {},
});
</script>
