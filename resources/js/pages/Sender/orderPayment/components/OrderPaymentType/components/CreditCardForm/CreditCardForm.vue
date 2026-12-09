<template>
  <div>
    <form ref="stripeForm" @submit.prevent="handleSubmit">
      <div id="card-element"></div>
      <div v-if="cardError" class="card-error">{{ $t(cardError) }}</div>
    </form>
  </div>
</template>

<script>
import { ref, onMounted, defineEmits } from 'vue';
import { loadStripe } from '@stripe/stripe-js';
import { useI18n } from 'vue-i18n';
import { useStore } from 'vuex';

export default {
  name: 'CreditCardForm',
  setup(_, { emit }) {
    const { t } = useI18n();
    const store = useStore();
    const stripe = ref(null);
    const card = ref(null);
    const cardError = ref(null);
    const userInteracted = ref(false);
    const submitAttempted = ref(false);


    onMounted(async () => {
      const lng = store.getters.getLocale;
      // Load Stripe.js with your publishable key
      stripe.value = await loadStripe(
        //'pk_live_51QcnHOG01IgEaqjYmN97D3lbxPLQ4lvs5x9iRmP6ZwEXgW5mu2pdon0CGqz86cMS1fKhkIvmUAnHX6WuaOSNPldt00zBUkvfDn',
        'pk_test_51IQXwgL898G56wg0HuMljZvdelMS23H4H2h621KIl0Xj5bOHO115KPzyYRxO3ooGn2hD5OIaBSH6XflNP4fqTAfD00t03biyKr',
        {locale: lng}
      );
      // Create an instance of Elements
      const elements = stripe.value.elements();

      // Create an instance of the card Element
      card.value = elements.create('card', { hidePostalCode: true });

      // Add an instance of the card Element into the `card-element` div
      card.value.mount('#card-element');

      // We track the errors returned by Stripe
      card.value.on('change', ({ error, empty }) => {
        userInteracted.value = true;

        if (error) {
          cardError.value = error.message;
          emit('valid', false);
        } else if (empty && userInteracted.value) {
          cardError.value = 'required_field'; // We check if the user has interacted
          emit('valid', false);
        } else {
          cardError.value = '';
          emit('valid', true);
        }
      });
    });

    const handleSubmit = async () => {
  // We find that a submission has been attempted
  submitAttempted.value = true;

  // Directly check if the card field is empty
  // and if so, we immediately detect the error message and abort the function
  if (card.value._empty) {
    cardError.value = 'required_field';
    emit('valid', false);
    return;
  }

  // If the card field was not empty, continue with token creation
  const { token, error } = await stripe.value.createToken(card.value);
  if (error) {
    cardError.value = error.message;
    emit('valid', false);
  } else {
    emit('token', token);
    cardError.value = '';
    emit('valid', true);
  }
};


    return {
      handleSubmit,
      cardError,
      t
    };
  },
};
</script>

<style>
/* Add some styling if needed */
#card-element {
  border: 1px solid #ccc;
  padding: 10px;
}
.card-error {
  font-size: 12px;
  line-height: 16px;
  color: #c4262d;
}
</style>
