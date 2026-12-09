<template>
  <div class="main-page-wrapper">
    <div class="success-content-wrapper" style="padding-top: 3.125rem">
      <div class="parcel-image-wrapper">
        <img src="/icons/parcel.svg" alt="parcel" />
      </div>
      <div v-if="paymentStatus === 'pending'" style="text-align: center">
        <div class="main-message-wrapper" style="text-align: center; justify-content: center">
          <h3>{{ $t('order_is_in_progress_waiting_paysera_message') }}</h3>
        </div>
        <div id="countdown"></div>
        <div class="main-message-paragraph-wrapper">
          <p>{{ $t('If_you_have_received_message') }}.</p>
        </div>
      </div>
      <div v-else-if="paymentStatus === 'success'" style="text-align: center">
        <div class="main-message-wrapper" style="text-align: center; justify-content: center">
          <h3>{{ $t('order_success') }}</h3>
        </div>
        <div class="main-message-paragraph-wrapper">
          <p>{{ $t('please_write_shipment_code') }}</p>
          <p>{{ $t('take_your_parsel_to_drop_point') }}</p>
          <p>{{ $t('please_provide_the_delivery_code') }}</p>
          <div class="ship" v-for="(order, index) in (orderData || [])" :key="index">
            <p v-if="order.shipment_code">
              {{ $t('shipments') }} <b>{{ order.shipment_code }}</b>
              <span v-if="order?.sender_code?.sender_code">
                {{ $t('delivery_code') }}: <b>{{ order?.sender_code?.sender_code }}</b>
              </span>
            </p>

            <p v-if="order.pickup">
              {{ $t('pickup_drop_point_address') }}:
              <b>{{ order.pickup.address }}</b><span v-if="order.pickup_city">, <b>{{ order.pickup_city.name }}</b></span>
            </p>

            <p v-if="order.pickup && order.pickup.user_phone">
              {{ $t('drop_point_tel_nr') }}:
              <b><a :href="`tel:${order.pickup.user_phone}`">{{ order.pickup.user_phone }}</a></b>
            </p>

            <template v-if="order.drop_off && typeof order.drop_off === 'object'">
              <template v-if="order.drop_off.type === 'drop_point'">
                <p>
                  {{ $t('delivery_drop_point_address') }}: <b>{{ order.drop_off.address }}</b><span v-if="order.delivery_city">, <b>{{ order.delivery_city.name }}</b></span>
                </p>
                
              </template>
              <template v-else-if="order.drop_off.type === 'udrop'">
                <p>
                  {{ $t('delivery_udrop_address') }}: <b>{{ order.drop_off.address }}</b><span v-if="order.delivery_city">, <b>{{ order.delivery_city.name }}</b></span>
                </p>
                <p>
                  SOSVAN:
                  <b><a :href="`tel:+37069432000`">+37069432000</a></b>
                </p>
              </template>
            </template>

            <template v-else-if="order.delivery_type && order.delivery_type.name === 'address'">
              <p>
                {{ $t('delivery_drop_point_address') }}: <b>{{ order.pickup?.address }}</b><span v-if="order.pickup_city">, <b>{{ order.pickup_city.name }}</b></span>
              </p>
              <p v-if="order.pickup?.user_phone">
                {{ $t('drop_point_tel_nr') }}:
                <b><a :href="`tel:${order.pickup?.user_phone}`">{{ order.pickup?.user_phone }}</a></b>
              </p>
              <p>
                {{ $t('delivery_address') }}: <b>{{ order.drop_off || '' }}</b>
              </p>
              <p v-if="order.recipient_phone">
                {{ $t('recipient_phone') }}:
                <b><a :href="`tel:${order.recipient_phone}`">{{ order.recipient_phone }}</a></b>
              </p>
            </template>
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
      </div>
      <div v-else-if="paymentStatus === 'failure'">
        <div class="main-message-wrapper" style="text-align: center; justify-content: center">
          <h3>{{ $t('order_failed') }}</h3>
        </div>
        <div class="main-message-paragraph-wrapper">
          <p>{{ $t('if_the_problem_persists_text') }}.</p>
          <p>
            {{ $t('support_number') }}: <b><a href="tel:+37069432000">+37069432000</a></b>
          </p>
          <p>
            {{ $t('email') }}: <b><a href="mailto:hello@sosvan.com">hello@sosvan.com</a></b>
          </p>
        </div>
      </div>
      <div class="bottom-button-wrapper" style="padding-top: 0.938rem">
        <Button v-on:click="handleNextPage" :btnTitle="isAuthorized ? $t('back_to_my_shipments') : $t('go_to_start')"
          :btnWidth="'17.125rem'" :btnHeight="'2.688rem'" />
      </div>
    </div>
  </div>
</template>

<script>
import { handleRequestError, handleRequestSuccess } from '../../helpers/handleRequest';
import axios from 'axios';
import Button from '../../components/button/ButtonComponent.vue';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import { computed, defineComponent } from 'vue';

export default defineComponent({
  name: 'processing-payment',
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
  data() {
    return {
      groups: [],
      loading: true,
      payment_status: null,
      paymentStatus: 'pending',
      intervalId: null,
    };
  },

  mounted() {
    this.parseUrl();
    countdown('countdown', 5, 0);
  },

  methods: {
    parseUrl() {
      let $this = this;
      var startTime = new Date().getTime();

      this.intervalId = setInterval(function () {
        let currentUrl = window.location.search.substring(1).split('&paymentId')[0];
        if (new Date().getTime() - startTime > 300000) {
          clearInterval($this.intervalId);
          alert('Klaida. Susisiekite su administracija');
          window.location.href = window.location.origin + '/payment-error?' + currentUrl;
        }
        $this.getData();
      }, 3000);
    },

    async getData() {
      const urlParams = new URLSearchParams(window.location.search);
      const data = urlParams.get('data');
      const byteCharacters = atob(data);
      const orderData = new URLSearchParams(byteCharacters);
      const orderid = orderData.get('orderid');

      try {
        const response = await axios.post(`/api/paysera/callback/check`, { orderid: orderid });

        if (response.data.status === 'success') {
          await this.$store.dispatch('getNewCreatedOrderById', orderid);
          this.paymentStatus = response.data.status;
        } else if (response.data.status === 'failure') {
          this.paymentStatus = response.data.status;
        }

        clearInterval(this.intervalId);
      } catch (error) {
        this.paymentStatus = 'failure';
        clearInterval(this.intervalId);
      }
    },
  },
});

function countdown(elementName, minutes, seconds) {
  var element, endTime, hours, mins, msLeft, time;

  function twoDigits(n) {
    return n <= 9 ? '0' + n : n;
  }

  function updateTimer() {
    msLeft = endTime - +new Date();
    if (msLeft < 1000) {
      element.innerHTML = this.$t('model.cart.payment_in_progress');
    } else {
      time = new Date(msLeft);
      hours = time.getUTCHours();
      mins = time.getUTCMinutes();
      element.innerHTML =
        (hours ? hours + ':' + twoDigits(mins) : mins) + ':' + twoDigits(time.getUTCSeconds());
      setTimeout(updateTimer, time.getUTCMilliseconds() + 500);
    }
  }

  element = document.getElementById(elementName);
  endTime = +new Date() + 1000 * (60 * minutes + seconds) + 500;
  updateTimer();
}
</script>
