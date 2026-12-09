<template>
  <div :class="['cancel-confirmation-modal', { cancelled: isCancelled }]">
    <div class="cancel-question-container">
      <img :src="'/icons/cancel-icon.svg'" />
      <p v-if="!isCancelled">{{ $t('reservation_cancel_confirm_text') }}</p>
      <p v-else>{{ $t('reservation_canceled_successfully') }}!</p>
    </div>
    <div class="cancel-confirmation-buttons" v-if="!isCancelled">
      <ButtonComponent @click="denyCancel" class="button-back" :btnTitle="$t('cancel')" />
      <ButtonComponent
        @click="confirmCancel"
        :btn-title="$t('remove')"
        :disabled="isButtonLoading"
        :isLoading="isButtonLoading"
      />
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import './orderCancellationModalComponent.scss';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import { useStore } from 'vuex';

export default defineComponent({
  name: 'OrderCancellationModalComponent',
  components: {
    ButtonComponent,
  },
  data() {
    return {
      isCancelled: false,
    };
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
      this.isCancelled = true;

      setTimeout(() => {
        this.$emit('closeModal');
      }, 5000);
    },
    denyCancel() {
      this.$emit('denyCancel');
    },
  },
});
</script>
