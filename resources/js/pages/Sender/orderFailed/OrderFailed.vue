<template>
  <div class="success-content-wrapper">
    <div class="parcel-image-wrapper">
      <img src="/icons/parcel.svg" alt="parcel" />
    </div>
    <div class="main-message-wrapper">
      <h3>{{ $t('order_failed') }}!</h3>
    </div>
    <div class="main-message-paragraph-wrapper">
      <p>{{ $t('order_failed_message') }}</p>
    </div>
    <div class="bottom-button-wrapper">
      <Button
        v-on:click="handleNextPage"
        :btnTitle="isAuthorized ? $t('back_to_my_shipments') : $t('go_to_start')"
        :btnWidth="'17.125rem'"
        :btnHeight="'2.688rem'"
      />
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import Button from '../../../components/button/ButtonComponent.vue';
import { routesConst } from '../../../routes';
import { useRouter } from 'vue-router';
import './styles.scss';
import { useStore } from 'vuex';

export default defineComponent({
  name: 'OrderFailed',
  components: { Button },
  setup() {
    const store = useStore();
    const router = useRouter();
    const isAuthorized = computed(() => {
      return !store.getters.getIsGuestUser;
    });
    const handleNextPage = async () => {
      await store.dispatch('setDeliveryType', '');
      await store.dispatch('resetOrderData');
      if (!isAuthorized) {
        await store.dispatch('setUserType', '');
        await store.dispatch('setUnauthorizedUser', false);
        router.push('/');
      } else {
        router.push('/sender/deliveries');
      }
    };
    return { isAuthorized, handleNextPage };
  },
});
</script>
