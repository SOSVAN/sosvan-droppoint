<template>
  <div class="main-page-wrapper">
    <div class="success-content-wrapper" style="padding-top: 3.125rem">
      <div class="parcel-image-wrapper">
        <img src="/icons/parcel.svg" alt="parcel" />
      </div>
      <div v-if="paymentStatus === 'pending'" style="text-align: center">
        <div class="main-message-wrapper" style="text-align: center; justify-content: center">
          <h3>{{ $t('order_is_in_progress_waiting_stripe_message') }}</h3>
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
          <p>{{ $t('business_order_success_message') }}</p>
          <p>{{ $t('thank_you_sosvan_team') }}.</p>
        </div>
      </div>
      <div v-else-if="paymentStatus === 'failure'" style="text-align: center">
        <div class="main-message-wrapper" style="text-align: center; justify-content: center">
          <h3>{{ $t('order_failed') }}</h3>
        </div>
        <div class="main-message-paragraph-wrapper">
          <p>{{ $t('order_failed_message') }}</p>
        </div>
      </div>
      <div class="bottom-button-wrapper" style="padding-top: 0.938rem">
        <Button v-on:click="handleNextPage" :btnTitle="$t('back_to_business_orders')"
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
import businessOrderDraftService from '../../services/businessOrderDraftService';

export default defineComponent({
  name: 'business-stripe-processing-payment',
  components: { Button },
  setup() {
    const store = useStore();
    const router = useRouter();

    const handleNextPage = async () => {
      router.push('/business-orders');
    };
    return { handleNextPage };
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
        if (new Date().getTime() - startTime > 300000) {
          clearInterval($this.intervalId);
          alert('Klaida. Susisiekite su administracija');
          window.location.href = window.location.origin + '/business-create-order';
        }
        $this.getData();
      }, 3000);
    },

    async getData() {
      const urlParams = new URLSearchParams(window.location.search);
      const orderId = urlParams.get('order_id');
      const token = urlParams.get('token');
      const data = urlParams.get('data');
      const draftId = urlParams.get('draft_id');

      // Check if this is Paysera payment (has data parameter)
      if (data) {
        try {
          // Parse Paysera data
          const byteCharacters = atob(data);
          const orderData = new URLSearchParams(byteCharacters);
          const payseraOrderId = orderData.get('orderid');

          // Check Paysera payment status
          const response = await axios.post(`/api/paysera/callback/check`, { 
            orderid: payseraOrderId
          });

          if (response.data.status === 'success') {
            this.paymentStatus = response.data.status;
            this.clearCompletedDraft(draftId);
          } else if (response.data.status === 'failure') {
            this.paymentStatus = response.data.status;
          }

          clearInterval(this.intervalId);
        } catch (error) {
          this.paymentStatus = 'failure';
          clearInterval(this.intervalId);
        }
        return;
      }

      // Stripe payment logic
      if (!orderId || !token) {
        this.paymentStatus = 'failure';
        clearInterval(this.intervalId);
        return;
      }

      try {
        // Check if payment was successful by calling our API
        const response = await axios.post(`/api/business/payment/confirm`, { 
          order_id: orderId,
          token: token
        });

        if (response.data.status === 'success') {
          this.paymentStatus = response.data.status;
          this.clearCompletedDraft(draftId);
        } else if (response.data.status === 'failure') {
          this.paymentStatus = response.data.status;
        }

        clearInterval(this.intervalId);
      } catch (error) {
        this.paymentStatus = 'failure';
        clearInterval(this.intervalId);
      }
    },

    clearCompletedDraft(draftId) {
      if (!draftId) {
        return;
      }

      businessOrderDraftService.clearLocalDraft();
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
      element.innerHTML = 'countdown\'s over!';
    } else {
      time = new Date(msLeft);
      hours = time.getUTCHours();
      mins = time.getUTCMinutes();
      element.innerHTML = (hours ? hours + ':' + twoDigits(mins) : mins) + ':' + twoDigits(time.getUTCSeconds());
      setTimeout(updateTimer, time.getUTCMilliseconds() + 500);
    }
  }

  element = document.getElementById(elementName);
  endTime = +new Date() + 1000 * (60 * minutes + seconds) + 500;
  updateTimer();
}
</script>
