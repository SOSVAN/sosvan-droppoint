<template>
  <div class="cancel-confirmation-modal">
    <div>
      <img :src="'/icons/cancel-icon.svg'" />
      <p>{{ $t('reservation_cancel_confirm_text') }}</p>
    </div>
    <div class="cancel-confirmation-buttons">
      <ButtonComponent
        :btnTitle="$t('cancel')"
        @click="denyCancel"
        :btnWidth="'11.313rem'"
        class="button-back"
      />
      <ButtonComponent
        :btnTitle="$t('remove')"
        :btnWidth="'11.313rem'"
        @click="confirmCancel"
        :disabled="isButtonLoading"
        :isLoading="isButtonLoading"
      />
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import { useStore } from 'vuex';

import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import './cancelReservationConfirmation.scss';

export default defineComponent({
  name: 'CancelReservationConfirmation',
  components: {
    ButtonComponent,
  },
  setup() {
    const store = useStore();
    const isButtonLoading = computed(() => {
      return store.getters.isDriverButtonLoading;
    });

    return {
      isButtonLoading,
    };
  },
  methods: {
    confirmCancel() {
      this.$emit('confirmCancel');
    },
    denyCancel() {
      this.$emit('denyCancel');
    },
  },
});
</script>
