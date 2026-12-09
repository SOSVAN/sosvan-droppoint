<template>
  <CardComponent class="payment-type-card">
    <template #cardContent>
      <div class="payment-type-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('select_payment_method') }}:</p>
        </div>
        <div class="payment-options">
          <label 
            v-for="(item, index) in paymentTypes" 
            :key="index"
            class="payment-option"
            :class="{ active: selectedPaymentType === item.value }"
          >
            <input 
              type="radio" 
              :value="item.value" 
              v-model="selectedPaymentType"
              class="payment-radio"
            />
            <div class="payment-content">
              <img :src="item.icon" :alt="item.name" class="payment-icon">
              <span class="payment-name">{{ $t(item.name) }}</span>
            </div>
          </label>
        </div>
        <div v-if="selectedPaymentType === 'paysera'" class="email-input-wrapper">
          <span>{{ $t('email') }}:</span>
          <InputComponent v-for="(item, index) in form.inputs" :key="index" :name-input="item.name"
            :data-type="item.dataType" v-model:data="item.value" @input="handleUserEmail($event)" :msg="item.validation"
            :translation="''" />
        </div>
        <br />
        <!-- CreditCardForm removed for Stripe Checkout -->
        <div class="divider"></div>
        <div class="total-to-pay">
          <p>{{ $t('total_price').toUpperCase() }}:</p>
          <p>{{ Number(calculatedPrice).toFixed(2) }} €</p>
        </div>
        <!-- Terms checkbox removed as requested -->
        <!-- <div class="terms-of-use-agreement">
          <CheckboxComponent :isChecked="areTermsChecked" name="terms" id="0" @onClick="handleUpdateTerms"
            class="grey-Checkbox-component" />
          <button @click="handleOpenTermsOfContractModal">
            {{ $t('agree_terms_contract') }}
          </button>
        </div>
        <div class="terms-of-use-agreement-error">
          <div v-if="termsError" class="error-message">{{ $t(termsError) }}</div>
        </div> -->
        <div class="payment-button">
          <Button v-bind:class="'button-back'" @click="handleBack" :btnTitle="'Grįžti atgal'" :btnWidth="'10rem'"
            :btnHeight="'2.688rem'" />
          <ButtonComponent @click="createOrder" :btnTitle="$t('pay')" :btnWidth="'25.625rem'" :btnHeight="'2.688rem'"
            :disabled="isButtonLoading" :isLoading="isButtonLoading" />
        </div>
      </div>
    </template>
  </CardComponent>
  <TermsOfContractModal :showModal="isTermsOfContractModalOpen" @closeModal="handleCloseTermsOfContractModal" />
  <FailedOfPaymentModal :showModal="isPaymentFailedModalOpen" @closeModal="handleClosePaymentFailedModal" />
</template>

<script lang="ts">
import { computed, defineComponent, PropType, ref, watch } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import RadioInput from '../../../../../components/RadioInput/RadioInput.vue';
import CheckboxComponent from '../../../../../components/checkBox/CheckBoxComponent.vue';
import CreditCardForm from './components/CreditCardForm/CreditCardForm.vue';
import { PaymentTypes } from './types';
import { NewSenderOrder } from '../../../../../store/sender/types';
import { IForm } from '../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';
import TermsOfContractModal from './components/TermsOfContractModal/TermsOfContractModal.vue';
import FailedOfPaymentModal from './components/FailedOfPaymenModal/FailedOfPaymentModal.vue';
import FormValidationService from '../../../../../services/formValidationService';
import { useStore } from 'vuex';
import { minimumShipmentCost } from '../../../../../services/priceService';
import './styles.scss';
import { routesConst } from '../../../../../routes';
import { useI18n } from 'vue-i18n';
import Button from '../../../../../components/button/ButtonComponent.vue';

export default defineComponent({
  name: 'OrderPaymentType',
  components: {
    CardComponent,
    InputComponent,
    ButtonComponent,
    RadioInput,
    CheckboxComponent,
    TermsOfContractModal,
    CreditCardForm,
    FailedOfPaymentModal,
    Button
  },
  props: {
    orderData: {
      type: Array as PropType<NewSenderOrder[]>,
    },
    isPriceInputValid: {
      type: Boolean,
    },
  },
  data() {
    return {
      paymentTypes: [
        { name: 'Paysera', icon: '/icons/paysera-card.svg', value: PaymentTypes.PAYSERA },
        { name: 'bank_card', icon: '/icons/visa-card.svg', value: PaymentTypes.CREDIT_CARD },
      ],
      form: <IForm>{
        inputs: <IInput[]>[
          <IInput>{
            key: 'name',
            name: 'email',
            dataType: InputDataTypes.TEXT,
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
                email: { message: 'please_enter_valid_email' },
              },
            },
          },
        ],
      },
      userEmail: '',
      isTermsOfContractModalOpen: false,
      isPaymentFailedModalOpen: false,
      selectedPaymentType: PaymentTypes.CREDIT_CARD,
      stripeKey:
         'pk_test_51IQXwgL898G56wg0HuMljZvdelMS23H4H2h621KIl0Xj5bOHO115KPzyYRxO3ooGn2hD5OIaBSH6XflNP4fqTAfD00t03biyKr',
      //'pk_live_51QcnHOG01IgEaqjYmN97D3lbxPLQ4lvs5x9iRmP6ZwEXgW5mu2pdon0CGqz86cMS1fKhkIvmUAnHX6WuaOSNPldt00zBUkvfDn',
      paymentToken: null,
      // isCardValid removed for Stripe Checkout
    };
  },
  setup(props, context) {
    const store = useStore();
    const { t } = useI18n();
    const isAuthorized = computed(() => {
      return !store.getters.getIsGuestUser;
    });
    const isButtonLoading = computed(() => {
      return store.getters.isSenderButtonLoading;
    });
    const token = ref(null);
    const stripe = ref(null);
    const elements = ref(null);
    const creditCard = ref(null);
    const calculatedPrice = ref(0);
    const areTermsChecked = ref(false);
    const arePricesCorrect = ref(false);
    const termsError = ref(null);




    watch(
      () => props.orderData,
      (newValue) => {
        handlePriceChange(newValue);
      },
      { deep: true },
    );

    store.commit('SET_SENDER_BUTTON_LOADING', false);

    const handlePriceChange = (newValue: NewSenderOrder[]) => {
      let values = newValue.map((order) => order.price);

      // Always set prices as correct - no minimum cost validation
      arePricesCorrect.value = true;

      // Calculate total price from all shipments
      calculatedPrice.value = values
        .filter((value) => value !== '' && value !== null && value !== undefined)
        .map((value) => Number(value))
        .reduce((acc, num) => acc + num, 0);
    };

    handlePriceChange(props.orderData);

    const handleUpdateTerms = () => {
      areTermsChecked.value = !areTermsChecked.value;

      if (areTermsChecked.value) {
        termsError.value = null;
      }
    };

    return {
      store,
      isAuthorized,
      token,
      stripe,
      elements,
      creditCard,
      areTermsChecked,
      calculatedPrice,
      handlePriceChange,
      handleUpdateTerms,
      minimumShipmentCost,
      arePricesCorrect,
      termsError,
      cardError: null,
      t,
      isButtonLoading
    };
  },
  emits: ['validatePriceInput'],
  methods: {
    handleBack() {
      this.$router.back();
    },
    handlePaymentTypeSelection(value: string) {
      if (this.selectedValue !== value) {
        this.selectedPaymentType = value;
      }
    },
    handleUserEmail(event: Event) {
      this.userEmail = (event.target as HTMLInputElement).value;
    },
    handleOpenTermsOfContractModal() {
      this.isTermsOfContractModalOpen = true;
    },
    handleCloseTermsOfContractModal() {
      this.isTermsOfContractModalOpen = false;
    },
    handleClosePaymentFailedModal() {
      this.isPaymentFailedModalOpen = false;
    },
    async guestUserOrder() {
      console.log('GOSTO UŽSAKYMO KŪRIMAS PRASIDĖJO');

      const response = await this.store.dispatch('sendUnauthorizedNewOrder', {
        data: this.orderData,
        translate: this.t,
      });
      console.log('Užsakymas sukurtas:', response);

      if (this.selectedPaymentType === 'stripe') {
        console.log('Stripe mokėjimas');
        const paymentResponse = await this.handleStripePayment(response, this.orderData);
        // Jei nepavyko gauti Stripe checkout URL, rodome klaidą
        if (paymentResponse && paymentResponse.success === false) {
          this.isPaymentFailedModalOpen = true;
        }
        // Jei pavyko - įvyko redirect į Stripe, šis kodas nebus vykdomas
      }
      if (this.selectedPaymentType === 'paysera') {
        console.log('Paysera mokėjimas');
        await this.handlePayseraPayment(response, this.orderData);
      }
    },
    async authUserOrder() {
      const response = await this.store.dispatch('sendNewOrder', {
        data: this.orderData,
        translate: this.t,
      });
      if (this.selectedPaymentType === 'stripe') {
        console.log('Stripe mokėjimas');
        const paymentResponse = await this.handleStripePayment(response, this.orderData);
        // Jei nepavyko gauti Stripe checkout URL, rodome klaidą
        if (paymentResponse && paymentResponse.success === false) {
          this.isPaymentFailedModalOpen = true;
        }
        // Jei pavyko - įvyko redirect į Stripe, šis kodas nebus vykdomas
      }
      if (this.selectedPaymentType === 'paysera') {
        await this.handlePayseraPayment(response, this.orderData);
      }
    },
    handleToken(token) {
      this.paymentToken = token;
    },
    // handleCardValidity removed for Stripe Checkout
    async handleStripePayment(orderId, data) {
      const response = await this.store.dispatch('initiateOrderPayment', {
        data: {
          price: this.calculatedPrice,
          order_id: orderId,
          payment_type: this.selectedPaymentType,
          // Email not needed for Stripe Checkout - will be collected on Stripe page
          data: data,
        },
        translate: this.t,
      });

      if (response && response.checkout_url) {
        window.location.href = response.checkout_url;
        return { success: true }; // Return success since we're redirecting to Stripe
      } else {
        return { success: false, error: 'Failed to get checkout URL' };
      }
    },
    async handlePayseraPayment(orderId, data) {
      try {
        let res = await this.store.dispatch('initiatePayseraPayment', {
          price: this.calculatedPrice,
          order_id: orderId,
          payment_type: this.selectedPaymentType,
          email: this.userEmail,
        });
        window.location.href = String(res.redirect_url);
        return res;
      } catch (e) {

      }
    },

    async createOrder() {
      console.log('APMOKETI PASPAUSTAS');
      let hasErrors = false;
      
      // Email validation only needed for Paysera
      const isEmailValid = this.selectedPaymentType === 'paysera' 
        ? FormValidationService.validate(this.form.inputs)
        : true;
      console.log('Email valid:', isEmailValid);

      console.log('Siunčiam validatePriceInput emit');
      await this.$emit('validatePriceInput');
      console.log('validatePriceInput emit baigtas');

      this.$store.commit('SET_SENDER_BUTTON_LOADING', true);

      console.log('Kainos patikrinimas:');
      console.log('- arePricesCorrect:', this.arePricesCorrect);
      console.log('- isEmailValid:', isEmailValid);
      console.log('- orderData:', this.orderData);
      console.log('- calculatedPrice:', this.calculatedPrice);
      console.log('- minimumShipmentCost:', this.minimumShipmentCost);
      
      if (!this.arePricesCorrect || !isEmailValid) {
        console.log('KLAIDA: kaina ar email');
        hasErrors = true;
      }

      // Terms validation removed as requested
      // if (!this.areTermsChecked) {
      //   console.log('KLAIDA: nesutikau su sąlygomis');
      //   this.termsError = 'you_must_agree_to_the_terms';
      //   hasErrors = true;
      // }

      // Stripe validation not needed for Checkout

      // Stripe card validation not needed for Checkout


      if (!hasErrors) {
        console.log('NĖRA KLAIDŲ - kuriam užsakymą');
        this.orderData.forEach((item: NewSenderOrder) => {
          item.email = this.userEmail;
          if (!item.sender_phone.startsWith('+')) {
            item.sender_phone = `+${item.sender_phone}`;
          }
          if (!item.recipient_phone.startsWith('+')) {
            item.recipient_phone = `+${item.recipient_phone}`;
          }
        });

        const isPaymentTypeSelected = true;
        switch (this.selectedPaymentType) {
          case PaymentTypes.CREDIT_CARD:
            console.log('Pasirinkta: Stripe');
            console.log('Kaina teisinga:', this.isPriceInputValid);
            console.log('Email teisingas:', isEmailValid);
            console.log('Autorizuotas:', this.isAuthorized);

            if (this.isPriceInputValid === true && isPaymentTypeSelected) {
              console.log('VISI PATIKRINIMAI PRAĖJO');
              if (!this.isAuthorized) {
                console.log('Kuriam GOSTO užsakymą');
                await this.guestUserOrder();
              } else {
                console.log('Kuriam AUTORIZUOTO užsakymą');
                await this.authUserOrder();
              }
            } else {
              console.log('PATIKRINIMAS NEPRAĖJO');
              this.$store.commit('SET_SENDER_BUTTON_LOADING', false);
            }
            break;
          case PaymentTypes.PAYSERA:
            console.log(`Selected: Paysera`);
            console.log(`Is price input valid: ${this.isPriceInputValid}`)
            if (this.isPriceInputValid === true && isPaymentTypeSelected && isEmailValid) {
              if (!this.isAuthorized) {
                await this.guestUserOrder();
              } else {
                await this.authUserOrder();
              }
            } else {
              this.$store.commit('SET_SENDER_BUTTON_LOADING', false);
            }
            break;
        }
      } else {
        this.$store.commit('SET_SENDER_BUTTON_LOADING', false);
      }
    },
  },
});
</script>
