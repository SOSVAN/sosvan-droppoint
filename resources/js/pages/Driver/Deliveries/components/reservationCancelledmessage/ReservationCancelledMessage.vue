<template>
  <div class="confirmation-modal-message">
    <div>
      <img :src="CancelIcon" />
      <p>{{ $t('reservation_deleted_success') }}</p>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import './reservationCancelledMessage.scss';
import CancelIcon from '/icons/cancel-icon.svg';

export default defineComponent({
  name: 'ReservationCancelledMessage',
  props: {
    visible: Boolean,
  },
  data() {
    return {
      CancelIcon,
    };
  },
});
</script>
