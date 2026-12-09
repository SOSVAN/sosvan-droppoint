<template>
  <div class="success-content-wrapper">
    <div class="parcel-image-wrapper">
      <img src="/icons/parcel.svg" alt="parcel" />
    </div>
    <div class="main-message-wrapper">
      <h3>{{ $t('order_success') }}!</h3>
    </div>
    <div class="main-message-paragraph-wrapper">
      <p>{{ $t('please_write_shipment_code') }}</p>
      <p>{{ $t('take_your_parsel_to_drop_point') }}</p>
      <p>{{ $t('please_provide_the_delivery_code') }}</p>
      <br>


      <div class="ship" v-for="(order, index) in (orderData || [])" :key="index">
        <p v-if="order.shipment_code">
          {{ $t('shipments') }} <b>{{ order.shipment_code }}</b>
        </p>
        <p v-if="order.pickup">
          {{ $t('pickup_drop_point_address') }}: <b>{{ order.pickup.address }}</b><span v-if="order.pickup_city">, <b>{{ order.pickup_city.name }}</b></span>
        </p>
        <p v-if="order.delivery_type && order.delivery_type.name === 'address'">
          {{ $t('drop_point_tel_nr') }}:
          <span >
            <b>{{ $t('recipient_phone') }}: {{ order.recipient_phone || '' }}</b>
          </span>
        </p>
        <p v-else-if="order.drop_off">
          {{ $t('drop_point_tel_nr') }}:
          <span >
            <b><a :href="`tel:${order.drop_off.user_phone}`">{{ order.drop_off.user_phone }}</a></b>
          </span>
        </p>
        <p>
          <span v-if="order.delivery_type && order.delivery_type.name === 'address'">
            {{ $t('delivery_address') }}: <b>{{ order.drop_off|| '' }}</b>
          </span>
          <span v-else-if="order.drop_off && order.drop_off.type === 'udrop'">
            {{ $t('delivery_udrop_address') }}: <b>{{ order.drop_off.address }}</b><span v-if="order.delivery_city">, <b>{{ order.delivery_city.name }}</b></span>
          </span>
          <span v-else-if="order.drop_off">
            {{ $t('delivery_drop_point_address') }}: <b>{{ order.drop_off.address }}</b><span v-if="order.delivery_city">, <b>{{ order.delivery_city.name }}</b></span>
          </span>
        </p>
        <p>
          SOSVAN:
          <span v-if="order.pickup">
            <b><a :href="`tel:+37069432000`">+37069432000</a></b>
          </span>
        </p>
        <hr>
      </div>


      <p>{{ $t('inform_the_recipient') }}.</p>
      <p>{{ $t('project_people_to_people') }}.</p>
      <p>
        {{ $t('support_number') }}: <b><a href="tel:+37069432000">+37069432000</a></b>
      </p>
      <p>
        {{ $t('email') }}: <b><a href="mailto:hello@sosvan.com">hello@sosvan.com</a></b>
      </p>
      <p>{{ $t('thank_you_sosvan_team') }}.</p>
    </div>
    <div class="bottom-button-wrapper-success">
      <Button v-on:click="handleNextPage" :btnTitle="isAuthorized ? $t('back_to_my_shipments') : $t('go_to_start')"
        :btnWidth="'17.125rem'" :btnHeight="'2.688rem'" />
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
  name: 'OrderSuccess',
  components: { Button },
  setup() {
    const store = useStore();
    const router = useRouter();
    const isAuthorized = computed(() => {
      return !store.getters.getIsGuestUser;
    });
    const orderData = computed(() => {
      return store.getters.getOrdersByOrderId;
    });
    const handleNextPage = async () => {
      await store.dispatch('setDeliveryType', '');
      await store.dispatch('resetOrderData');
      await store.dispatch('resetCreatedOrders');
      if (!isAuthorized) {
        await store.dispatch('setUserType', '');
        await store.dispatch('setUnauthorizedUser', false);
        router.push('/');
      } else {
        router.push('/sender/deliveries');
      }
    };
    return { isAuthorized, handleNextPage, orderData };
  },
});
</script>
