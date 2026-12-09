<template>
  <div v-if="isModalShowing" class="modal-overlay" @click="closeModal">
    <div class="modal-content" @click.stop>
      <div class="modal-header">
        <h2>{{ $t('payment') }}</h2>
        <button @click="closeModal" class="close-button">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div class="modal-body">
        <!-- Order Summary -->
        <div class="order-summary">
          <h3>{{ $t('order_summary') }}</h3>
          <div class="summary-item" v-for="(shipment, index) in orderData" :key="index">
            <div class="shipment-info">
              <span class="shipment-number">{{ $t('shipment') }} {{ Number(index) + 1 }}</span>
              <span class="shipment-details">
                {{ getPickupMethodTranslation(shipment.pickup_preference) }} → {{ getDeliveryMethodTranslation(shipment.delivery_type) }}
              </span>
            </div>
            <div class="shipment-price">{{ (Number(shipment.price) || 0).toFixed(2) }} €</div>
          </div>
          <div class="total-price">
            <strong>{{ $t('total') }}: {{ totalPrice }} €</strong>
          </div>
        </div>

        <!-- Payment Type Selection -->
        <div class="payment-types">
          <h3>{{ $t('select_payment_method') }}</h3>
          <div class="payment-options">
            <label 
              v-for="paymentType in paymentTypes" 
              :key="paymentType.value"
              class="payment-option"
              :class="{ active: selectedPaymentType === paymentType.value }"
            >
              <input 
                type="radio" 
                :value="paymentType.value" 
                v-model="selectedPaymentType"
                class="payment-radio"
              />
              <div class="payment-content">
                <img :src="paymentType.icon" :alt="paymentType.name" class="payment-icon">
                <span class="payment-name">{{ $t(paymentType.name) }}</span>
              </div>
            </label>
          </div>
        </div>

        <!-- Email Input for Paysera - Hidden as email will be taken from backend -->
        <!-- <div v-if="selectedPaymentType === 'paysera'" class="email-input">
          <label for="user-email">{{ $t('email') }}</label>
          <input 
            id="user-email"
            v-model="userEmail" 
            type="email" 
            :placeholder="$t('enter_email')"
            class="form-input"
          />
        </div> -->

        <!-- CreditCardForm removed for Stripe Checkout -->

        <!-- Terms and Conditions - Commented out as requested -->
        <!-- <div class="terms-section">
          <label class="terms-checkbox">
            <input type="checkbox" v-model="termsAccepted" />
            <span class="checkmark"></span>
            {{ $t('i_agree_to') }} 
            <button type="button" @click="openTermsModal" class="terms-link">
              {{ $t('terms_and_conditions') }}
            </button>
          </label>
        </div> -->

        <!-- Payment Button -->
        <div class="payment-button-section">
          <div 
            v-if="isAdminUser" 
            class="admin-payment-button"
          >
            <ButtonComponent 
              @click="processAdminPayment"
              :btnTitle="'Admin apmokėti'"
              :btnWidth="'100%'"
              :btnHeight="'3rem'"
              :disabled="!canProcessPayment || isProcessing"
              :isLoading="isProcessing"
            />
          </div>
          <ButtonComponent 
            @click="processPayment"
            :btnTitle="$t('pay_now')"
            :btnWidth="'100%'"
            :btnHeight="'3rem'"
            :disabled="!canProcessPayment"
            :isLoading="isProcessing"
          />
        </div>
      </div>
    </div>
  </div>

  <!-- Terms Modal -->
  <TermsOfContractModal 
    :showModal="isTermsModalOpen"
    @closeModal="closeTermsModal"
  />
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { useStore } from 'vuex'
import axios from 'axios'
import { apiEndpoint } from '../../../../../../../constants/api'
import businessOrderService from '../../../../../../../services/businessOrderService'
import ButtonComponent from '../../../../../../../components/button/ButtonComponent.vue'
import CreditCardForm from '../../../../../../../pages/Sender/orderPayment/components/OrderPaymentType/components/CreditCardForm/CreditCardForm.vue'
import TermsOfContractModal from '../../../../../../../pages/Sender/orderPayment/components/OrderPaymentType/components/TermsOfContractModal/TermsOfContractModal.vue'

// Props
const props = defineProps<{
  isModalShowing: boolean
  orderData: any[]
  draftId?: string
}>()

// Emits
const emit = defineEmits<{
  paymentSuccess: [orderIds: string[]]
  paymentError: [error: any]
  closeModal: []
}>()

// Composables
const { t } = useI18n()
const store = useStore()

// Payment types
const paymentTypes = [
  { name: 'Paysera', icon: '/icons/paysera-card.svg', value: 'paysera' },
  { name: 'bank_card', icon: '/icons/visa-card.svg', value: 'stripe' },
]

// Reactive data
const selectedPaymentType = ref('stripe')
const userEmail = ref('')
const termsAccepted = ref(false)
const isProcessing = ref(false)
const isTermsModalOpen = ref(false)
const paymentToken = ref(null)
// isCardValid removed for Stripe Checkout
const creditCardRef = ref(null)

// Computed
const totalPrice = computed((): string => {
  const sum = props.orderData.reduce((sum: number, shipment: any) => {
    const price = Number(shipment.price) || 0;
    return sum + price;
  }, 0);
  return sum.toFixed(2);
})

const isAdminUser = computed(() => {
  const email = store.state?.user?.email
  return email === 'sosvanltd@gmail.com'
})

const canProcessPayment = computed(() => {
  console.log('canProcessPayment check:', {
    selectedPaymentType: selectedPaymentType.value
  })
  
  // Terms validation commented out as requested
  // if (!termsAccepted.value) return false
  
  if (selectedPaymentType.value === 'paysera') {
    return true // Email will be taken from backend user data
  }
  if (selectedPaymentType.value === 'stripe') {
    return true // No card validation needed for Checkout
  }
  return false
})

// Methods
const closeModal = () => {
  emit('closeModal')
}


const getPickupMethodTranslation = (method: string) => {
  switch (method) {
    case 'office':
      return t('office')
    case 'drop_point':
      return t('drop_point')
    default:
      return method
  }
}

const getDeliveryMethodTranslation = (method: string) => {
  switch (method) {
    case 'drop_point':
      return t('drop_point')
    case 'address':
      return t('address')
    case 'udrop':
      return t('udrop')
    default:
      return method
  }
}

const openTermsModal = () => {
  isTermsModalOpen.value = true
  // Close payment modal when opening terms modal
  emit('closeModal')
}

const closeTermsModal = () => {
  isTermsModalOpen.value = false
}

const handleToken = (token: any) => {
  paymentToken.value = token
}

// handleCardValidity removed for Stripe Checkout

const processPayment = async () => {
  if (!canProcessPayment.value) return
  
  isProcessing.value = true
  
  try {
    // Stripe validation not needed for Checkout
    
    // First create the order
    const orderResponse = await createBusinessOrder()
    
    if (orderResponse.status === 200 && orderResponse.data.status === 'success') {
      const responseData = orderResponse.data.data || {}
      const orderIds = responseData.order_ids

      if (responseData.monthly_billing || responseData.requires_payment === false) {
        emit('paymentSuccess', orderIds)
        return
      }
      
      // Then process payment
      if (selectedPaymentType.value === 'stripe') {
        await processStripePayment(orderIds)
      } else if (selectedPaymentType.value === 'paysera') {
        await processPayseraPayment(orderIds)
      }
    } else {
      throw new Error(orderResponse.data.message || 'Failed to create order')
    }
  } catch (error) {
    console.error('Payment processing error:', error)
    emit('paymentError', error)
  } finally {
    isProcessing.value = false
  }
}

const processAdminPayment = async () => {
  if (!isAdminUser.value || isProcessing.value) {
    return
  }

  isProcessing.value = true

  try {
    const orderResponse = await createBusinessOrder()

    if (orderResponse.status === 200 && orderResponse.data.status === 'success') {
      const responseData = orderResponse.data.data || {}
      const orderIds = responseData.order_ids || []

      if (!orderIds.length) {
        throw new Error('Order IDs not found in response')
      }

      if (responseData.monthly_billing || responseData.requires_payment === false) {
        emit('paymentSuccess', orderIds)
        return
      }

      await confirmAdminPayment(orderIds)
    } else {
      throw new Error(orderResponse.data.message || 'Failed to create order')
    }
  } catch (error) {
    console.error('Admin payment processing error:', error)
    emit('paymentError', error)
  } finally {
    isProcessing.value = false
  }
}

const createBusinessOrder = async () => {
  const token = store.state.token
  return businessOrderService.createOrder(props.orderData, token, props.draftId)
}

const confirmAdminPayment = async (orderIds: string[]) => {
  const token = store.state.token
  const adminPaymentPath = typeof apiEndpoint.adminBusinessManualPayment === 'function'
    ? apiEndpoint.adminBusinessManualPayment()
    : '/business/orders/admin-pay'

  const response = await axios.post('/api' + adminPaymentPath, {
    order_ids: orderIds
  }, {
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    }
  })

  if (response.status === 200 && response.data.status === 'success') {
    emit('paymentSuccess', orderIds)
  } else {
    throw new Error(response.data.message || 'Failed to complete admin payment')
  }
}

const processStripePayment = async (orderIds: string[]) => {
  const token = store.state.token
  try {
    const response = await axios.post('/api' + apiEndpoint.businessPayment(), {
      price: totalPrice.value,
      order_id: orderIds[0], // Use first order ID as reference
      payment_type: selectedPaymentType.value,
      draft_id: props.draftId,
      // Email will be collected on Stripe Checkout page
      data: props.orderData,
    }, {
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    })

    if (response.data.success && response.data.checkout_url) {
      window.location.href = response.data.checkout_url
    } else {
      throw new Error(response.data.error || 'Payment failed')
    }
  } catch (error: any) {
    if (error.response?.data?.error === 'payment_not_required') {
      emit('paymentSuccess', orderIds)
      return
    }

    throw error
  }
}

const processPayseraPayment = async (orderIds: string[]) => {
  const token = store.state.token
  try {
    const response = await axios.post('/api/business/paysera/redirect', {
      price: totalPrice.value,
      order_id: orderIds[0], // Use first order ID as reference
      payment_type: selectedPaymentType.value,
      draft_id: props.draftId,
      // Email will be taken from authenticated user in backend
    }, {
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    })

    if (response.data.redirect_url) {
      window.location.href = response.data.redirect_url
    } else {
      throw new Error('No redirect URL received')
    }
  } catch (error: any) {
    if (error.response?.data?.error === 'payment_not_required') {
      emit('paymentSuccess', orderIds)
      return
    }

    throw error
  }
}

// Watch for payment type changes
// Watch removed for Stripe Checkout
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 10000;
}

.modal-content {
  background: white;
  border-radius: 12px;
  width: 90%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
}

.modal-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 600;
  color: #1f2937;
}

.close-button {
  background: none;
  border: none;
  font-size: 1.5rem;
  color: #6b7280;
  cursor: pointer;
  padding: 0.5rem;
  border-radius: 50%;
  transition: background-color 0.2s;
}

.close-button:hover {
  background-color: transparent !important;
  color: #6b7280 !important;
  transform: none !important;
  box-shadow: none !important;
}

.modal-body {
  padding: 1.5rem;
}

.order-summary {
  margin-bottom: 2rem;
  padding: 1rem;
  background-color: #f9fafb;
  border-radius: 8px;
}

.order-summary h3 {
  margin: 0 0 1rem 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #1f2937;
}

.summary-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.5rem;
}

.shipment-info {
  display: flex;
  flex-direction: column;
}

.shipment-number {
  font-weight: 600;
  color: #374151;
}

.shipment-details {
  font-size: 0.875rem;
  color: #6b7280;
}

.shipment-price {
  font-weight: 600;
  color: #059669;
}

.total-price {
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e5e7eb;
  text-align: right;
  font-size: 1.25rem;
  color: #1f2937;
}

.payment-types {
  margin-bottom: 2rem;
}

.payment-types h3 {
  margin: 0 0 1rem 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #1f2937;
}

.payment-options {
  display: flex;
  gap: 1rem;
}

.payment-option {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 1.25rem;
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  background: white;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.payment-option:hover {
  border-color: #3b82f6;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15);
}

.payment-option.active {
  border-color: #3b82f6;
  background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
  box-shadow: 0 8px 25px rgba(59, 130, 246, 0.2);
  transform: translateY(-2px);
}

.payment-radio {
  position: absolute;
  top: 12px;
  right: 12px;
  width: 20px;
  height: 20px;
  margin: 0;
  cursor: pointer;
  accent-color: #3b82f6;
}

.payment-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 100%;
}

.payment-icon {
  width: 48px;
  height: 48px;
  margin-bottom: 0.75rem;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
  transition: transform 0.3s ease;
}

.payment-option:hover .payment-icon {
  transform: scale(1.05);
}

.payment-option.active .payment-icon {
  transform: scale(1.1);
}

.payment-name {
  font-weight: 600;
  color: #374151;
  font-size: 1rem;
  text-align: center;
  transition: color 0.3s ease;
}

.payment-option.active .payment-name {
  color: #1e40af;
}

.email-input {
  margin-bottom: 2rem;
}

.email-input label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: #374151;
}

.form-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 1rem;
}

.form-input:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.credit-card-section {
  margin-bottom: 2rem;
}

.terms-section {
  margin-bottom: 2rem;
}

.terms-checkbox {
  display: flex;
  align-items: center;
  cursor: pointer;
}

.terms-checkbox input[type="checkbox"] {
  margin-right: 0.5rem;
}

.terms-link {
  background: none;
  border: none;
  color: #3b82f6;
  text-decoration: underline;
  cursor: pointer;
}

.payment-button-section {
  margin-top: 2rem;
}

.admin-payment-button {
  margin-bottom: 0.75rem;
}

/* Mobile Responsive */
@media (max-width: 768px) {
  .modal-overlay {
    padding: 0.5rem;
  }
  
  .modal-content {
    width: 100%;
    max-width: none;
    margin: 0;
    max-height: 98vh;
    border-radius: 16px;
  }
  
  .modal-header {
    padding: 1.25rem 1rem;
    border-radius: 16px 16px 0 0;
  }
  
  .modal-header h2 {
    font-size: 1.375rem;
    font-weight: 700;
  }
  
  .close-button {
    font-size: 1.25rem;
    padding: 0.75rem;
  }
  
  .modal-body {
    padding: 1.25rem 1rem;
  }
  
  .order-summary {
    margin-bottom: 1.75rem;
    padding: 1rem;
    border-radius: 12px;
  }
  
  .order-summary h3 {
    font-size: 1.25rem;
    margin-bottom: 1rem;
    font-weight: 700;
  }
  
  .summary-item {
    margin-bottom: 0.875rem;
    padding: 0.5rem 0;
  }
  
  .shipment-info {
    gap: 0.25rem;
  }
  
  .shipment-number {
    font-size: 0.9375rem;
    font-weight: 600;
  }
  
  .shipment-details {
    font-size: 0.8125rem;
    line-height: 1.4;
  }
  
  .shipment-price {
    font-size: 0.9375rem;
    font-weight: 700;
  }
  
  .total-price {
    font-size: 1.25rem;
    margin-top: 1rem;
    padding-top: 1rem;
    font-weight: 700;
  }
  
  .payment-types {
    margin-bottom: 2rem;
  }
  
  .payment-types h3 {
    font-size: 1.25rem;
    margin-bottom: 1rem;
    font-weight: 700;
  }
  
  .payment-options {
    flex-direction: column;
    gap: 1rem;
  }
  
  .payment-option {
    padding: 1.5rem 1rem;
    border-radius: 16px;
    min-height: 100px;
  }
  
  .payment-icon {
    width: 56px;
    height: 56px;
    margin-bottom: 1rem;
  }
  
  .payment-name {
    font-size: 1rem;
    font-weight: 600;
  }
  
  .email-input {
    margin-bottom: 1.75rem;
  }
  
  .email-input label {
    font-size: 0.9375rem;
    font-weight: 600;
  }
  
  .form-input {
    padding: 0.875rem;
    font-size: 1rem;
    border-radius: 12px;
  }
  
  .credit-card-section {
    margin-bottom: 1.75rem;
  }
  
  .terms-section {
    margin-bottom: 1.75rem;
  }
  
  .terms-checkbox {
    font-size: 0.9375rem;
    line-height: 1.5;
  }
  
  .payment-button-section {
    margin-top: 2rem;
  }
}

/* Extra small devices */
@media (max-width: 480px) {
  .modal-content {
    border-radius: 12px;
  }
  
  .modal-header {
    padding: 1rem 0.875rem;
    border-radius: 12px 12px 0 0;
  }
  
  .modal-header h2 {
    font-size: 1.25rem;
  }
  
  .modal-body {
    padding: 1rem 0.875rem;
  }
  
  .order-summary {
    padding: 0.875rem;
    border-radius: 10px;
  }
  
  .payment-option {
    padding: 1.25rem 0.875rem;
    border-radius: 12px;
    min-height: 90px;
  }
  
  .payment-icon {
    width: 48px;
    height: 48px;
    margin-bottom: 0.875rem;
  }
  
  .payment-name {
    font-size: 0.9375rem;
  }
}
</style>
