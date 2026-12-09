<template>
  <div class="business-order-form">
    <!-- Back Button -->
    <div class="back-button-section">
      <button @click="goBack" class="back-button">
        <i class="fas fa-arrow-left"></i>
        {{ $t('go_back') }}
      </button>
    </div>

    <div v-if="isInAppBrowser" class="browser-warning">
      <div class="browser-warning-icon">
        <i class="fas fa-exclamation-triangle"></i>
      </div>
      <div class="browser-warning-copy">
        <p class="browser-warning-title">Atidaryta per programėlės naršyklę</p>
        <p class="browser-warning-text">
          Facebook ar Instagram naršyklė kartais uždaro puslapį fone. Forma saugoma automatiškai, bet patikimiausia atsidaryti per Chrome arba Safari.
        </p>
      </div>
      <button type="button" class="browser-warning-action" @click="copyCurrentUrl">
        Kopijuoti nuorodą
      </button>
    </div>

    <div v-if="pendingLocalDraft" class="draft-restore-banner">
      <div>
        <p class="draft-restore-title">Rastas nebaigtas užsakymas</p>
        <p class="draft-restore-text">Galite tęsti nuo paskutinio išsaugoto momento arba pradėti iš naujo.</p>
      </div>
      <div class="draft-restore-actions">
        <button type="button" class="draft-restore-secondary" @click="dismissDraft">
          Pradėti iš naujo
        </button>
        <button type="button" class="draft-restore-primary" @click="restoreDraft">
          Tęsti
        </button>
      </div>
    </div>

    <!-- Shipments - Loop through all shipments -->
    <div v-for="(shipment, index) in orderDataArray" :key="index" class="shipment-data-list">
      <!-- Shipment Type Selection - for each shipment -->
      <div class="shipment-type-section">
        <div class="business-shipment-type-card">
          <div class="shipment-type-content">
            <div class="title-wrapper">
              <h3 class="title">{{ $t('shipment_type') }} {{ index + 1 }}</h3>
              <p class="subtitle">{{ $t('choose_pickup_and_delivery_method') }}</p>
            </div>
            
            <div class="selection-row">
              <div class="select-group">
                <label class="select-label">{{ $t('pickup_from') }}</label>
                <select 
                  v-model="shipment.pickup_preference" 
                  @change="onPickupChange(index); clearValidationError(`shipment_${index}_pickup_type`)"
                  class="form-select"
                  :class="{ 'error': validationErrors[`shipment_${index}_pickup_type`] }"
                >
                  <option value="">{{ $t('select_pickup_method') }}</option>
                  <option value="office">{{ $t('pickup_from_office') }}</option>
                  <option value="drop_point">{{ $t('pickup_from_drop_point') }}</option>
                </select>
              </div>
              
              <div class="arrow-separator">
                <i class="fas fa-arrow-right"></i>
              </div>
              
              <div class="select-group">
                <label class="select-label">{{ $t('deliver_to') }}</label>
                <select 
                  v-model="shipment.delivery_type" 
                  @change="onDeliveryChange(index); clearValidationError(`shipment_${index}_delivery_type`)"
                  class="form-select"
                  :class="{ 'error': validationErrors[`shipment_${index}_delivery_type`] }"
                  :disabled="!shipment.pickup_preference"
                >
                  <option value="">{{ $t('select_delivery_method') }}</option>
                  <option value="drop_point">{{ $t('deliver_to_drop_point') }}</option>
                  <option value="address">{{ $t('deliver_to_address') }}</option>
                  <!-- LP Express pristatymas išjungtas (žr. config/services.php -> lp_express.visible) -->
                </select>
                
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Delete button for additional shipments -->
      <div v-if="index > 0" class="delete-shipment-button-wrapper">
        <div class="border-divider"></div>
        <button 
          @click="removeShipment(index)"
          class="remove-button"
        >
          <img src="/icons/small-icons/trashcan-small.svg" alt="remove" />
          {{ $t('remove') }}
        </button>
      </div>

      <!-- Shipment Information -->
      <div class="shipment-section">
        <ShipmentInformation 
          :ref="`shipmentInformation-${index}`"
          :pickupPreference="shipment.pickup_preference"
          :deliveryType="shipment.delivery_type"
          :pickupCityId="shipment.pickup_city_id"
          :pickupCityName="shipment.pickup_city_name"
          :deliveryCityId="shipment.delivery_city_id"
          :deliveryCityName="shipment.delivery_city_name"
          :pickupDroppointId="shipment.pickup_id"
          :pickupDroppointName="shipment.pickup_name"
          :dropOffDroppointId="shipment.drop_off_id"
          :dropOffDroppointName="shipment.drop_off_name"
          :dropOffAddress="shipment.drop_off_address"
          :dropOffApartment="shipment.drop_off_apartment"
          :dropOffAddressCity="shipment.delivery_city_name"
          :dropOffZipCode="shipment.drop_off_zip_code"
          :droppointType="shipment.droppoint_type"
          :officeAddress="shipment.office_address"
          :officeAddressCity="shipment.office_address_city"
          :officeAddressZipCode="shipment.office_address_zip_code"
          :shipmentIndex="index"
          :hasValidationError="shipmentValidationStates[`shipment_${index}_info`]"
          @update:pickupCityId="(value) => { shipment.pickup_city_id = value; clearValidationError(`shipment_${index}_info`) }"
          @update:pickupCityName="(value) => { shipment.pickup_city_name = value; clearValidationError(`shipment_${index}_info`) }"
          @update:deliveryCityId="(value) => { shipment.delivery_city_id = value; clearValidationError(`shipment_${index}_info`) }"
          @update:deliveryCityName="(value) => { shipment.delivery_city_name = value; clearValidationError(`shipment_${index}_info`) }"
          @update:pickupDroppointId="(value) => { shipment.pickup_id = value; clearValidationError(`shipment_${index}_info`) }"
          @update:pickupDroppointName="(value) => { shipment.pickup_name = value; clearValidationError(`shipment_${index}_info`) }"
          @update:dropOffDroppointId="(value) => { shipment.drop_off_id = value; clearValidationError(`shipment_${index}_info`) }"
          @update:dropOffDroppointName="(value) => { shipment.drop_off_name = value; clearValidationError(`shipment_${index}_info`) }"
          @update:dropOffAddress="(value) => { shipment.drop_off_address = value; clearValidationError(`shipment_${index}_info`) }"
          @update:dropOffApartment="(value) => { shipment.drop_off_apartment = value; clearValidationError(`shipment_${index}_info`) }"
          @update:dropOffAddressCity="(value) => { shipment.delivery_city_name = value; clearValidationError(`shipment_${index}_info`) }"
          @update:dropOffZipCode="(value) => { shipment.drop_off_zip_code = value; clearValidationError(`shipment_${index}_info`) }"
          @update:droppointType="(value) => updateDroppointType(value, index)"
          @update:officeAddress="(value) => { shipment.office_address = value; clearValidationError(`shipment_${index}_info`) }"
          @update:officeAddressCity="(value) => { shipment.office_address_city = value; clearValidationError(`shipment_${index}_info`) }"
          @update:officeAddressZipCode="(value) => { shipment.office_address_zip_code = value; clearValidationError(`shipment_${index}_info`) }"
        />
      </div>

      <!-- Contact Information -->
      <div class="contact-section">
        <ContactInformation 
          :ref="`contactInformation-${index}`"
          v-model:senderPhone="shipment.sender_phone"
          v-model:recipientPhone="shipment.recipient_phone"
          :hasValidationError="validationErrors[`shipment_${index}_contact`]"
          @update:senderPhone="(value) => { updateSenderPhone(value, index); clearValidationError(`shipment_${index}_contact`) }"
          @update:recipientPhone="(value) => { updateRecipientPhone(value, index); clearValidationError(`shipment_${index}_contact`) }"
        />
      </div>

      <!-- Shipment Dimensions -->
      <div 
        class="dimensions-section"
        v-if="shipment.droppoint_type !== 'udrop'"
      >
        <ShipmentDimensions 
          :ref="`shipmentDimensions-${index}`"
          v-model:shipmentLength="shipment.length"
          v-model:shipmentWidth="shipment.width"
          v-model:shipmentHeight="shipment.height"
          :hasValidationError="validationErrors[`shipment_${index}_package`]"
          @update:shipmentLength="(value) => { updateShipmentLength(value, index); clearValidationError(`shipment_${index}_package`) }"
          @update:shipmentWidth="(value) => { updateShipmentWidth(value, index); clearValidationError(`shipment_${index}_package`) }"
          @update:shipmentHeight="(value) => { updateShipmentHeight(value, index); clearValidationError(`shipment_${index}_package`) }"
        />
      </div>

      <!-- Package Information -->
      <div class="package-section">
        <PackageInfo 
          :ref="`packageInformation-${index}`"
          v-model:shipmentSize="shipment.order_size"
          v-model:shipmentWorth="shipment.item_price"
          v-model:shipmentDescription="shipment.order_description"
          v-model:udropSize="shipment.udrop_size"
          :isShipmentFragile="shipment.fragile"
          :isUdropSelected="shipment.droppoint_type === 'udrop'"
          :pickupPreference="shipment.pickup_preference"
          :deliveryType="shipment.delivery_type"
          :droppointType="shipment.droppoint_type"
          :shipmentPrice="shipment.price"
          :hasValidationError="validationErrors[`shipment_${index}_package`]"
          @update:shipmentSize="(value) => { updateShipmentSize(value, index); clearValidationError(`shipment_${index}_package`) }"
          @update:shipmentWorth="(value) => { updateShipmentWorth(value, index); clearValidationError(`shipment_${index}_package`) }"
          @update:shipmentDescription="(value) => { updateShipmentDescription(value, index); clearValidationError(`shipment_${index}_package`) }"
          @update:isShipmentFragile="(value: any) => { updateShipmentFragile(value, index); clearValidationError(`shipment_${index}_package`) }"
          @update:udropSize="(value) => { updateUdropSize(value, index); clearValidationError(`shipment_${index}_package`) }"
        />
      </div>

      <!-- Shipment Photos (optional) -->
      <div class="photos-section">
        <OrderPhoto 
          :uploadedImages="shipment.uploadedImages || []"
          @filesSelected="(files) => onFilesSelected(files, index)"
          @update:uploadedImages="(images) => updateUploadedImages(images, index)"
          @removeFile="(fileIndex) => removeFile(fileIndex, index)"
        />
      </div>
    </div>

    <!-- Add Additional Shipment Button -->
    <div class="add-shipment-section">
      <div class="border-divider"></div>
      <div class="add-shipment-button">
        <button 
          @click="addAdditionalShipment"
          class="add-button"
        >
          <img src="/icons/plus-icon.svg" alt="add" />
          {{ $t('add_additional_shipment') }}
        </button>
      </div>
    </div>

    <!-- Payment Modal -->
    <BusinessPaymentModal 
      :isModalShowing="isPaymentModalOpen"
      :orderData="orderDataArray"
      :draftId="draftId"
      @paymentSuccess="handlePaymentSuccess"
      @paymentError="handlePaymentError"
      @closeModal="isPaymentModalOpen = false"
    />

    <div v-if="monthlyBillingEnabled" class="monthly-billing-notice">
      <div class="monthly-billing-icon">
        <i class="fas fa-file-invoice"></i>
      </div>
      <div>
        <p class="monthly-billing-title">Mėnesinis atsiskaitymas įjungtas</p>
        <p class="monthly-billing-text">
          Mokėjimo būdo rinktis nereikės. Siuntos bus sukurtos ir įtrauktos į einamo mėnesio sąskaitą.
        </p>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
      <ButtonComponent 
        @click="createOrder"
        :btnTitle="primaryButtonTitle"
        :btnWidth="'15rem'"
        :btnHeight="'2.688rem'"
        :btnColor="'#dc2626'"
        :disabled="isCreating || isSubmitLocked"
        :isLoading="isCreating"
        class="create-button"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount, nextTick, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useStore } from 'vuex'
import { useI18n } from 'vue-i18n'
import apiService from '../../../../../services/apiService'
import { apiEndpoint } from '../../../../../constants/api'
import axios from 'axios'
import { debounce } from '../../../../../utils/debounce'
import businessOrderService from '../../../../../services/businessOrderService'
import businessOrderDraftService, { hasDraftContent } from '../../../../../services/businessOrderDraftService'
import type { BusinessOrderDraftPayload } from '../../../../../services/businessOrderDraftService'

const { t } = useI18n()
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue'
import ShipmentInformation from './components/ShipmentInformation/ShipmentInformation.vue'
import ContactInformation from './components/ContactInformation/ContactInformation.vue'
import ShipmentDimensions from './components/ShipmentDimensions/ShipmentDimensions.vue'
import PackageInfo from './components/PackageInfo/PackageInfo.vue'
import OrderPhoto from './components/OrderPhoto/OrderPhoto.vue'
import BusinessPaymentModal from './components/BusinessPaymentModal/BusinessPaymentModal.vue'
import './styles.scss'

const router = useRouter()
const store = useStore()

// Navigation methods
const goBack = () => {
  router.push('/business-dashboard')
}

// Reactive data
const isCreating = ref(false)
const uploadedImages = ref<string[]>([])
const imageFiles = ref<File[]>([])

// Order data - now an array to support multiple shipments
const createDefaultShipment = () => ({
  pickup_preference: 'office', // Default pickup method for business users
  delivery_type: '', // Default delivery method
  pickup_city_id: -1,
  pickup_city_name: '',
  delivery_city_id: -1,
  delivery_city_name: '',
  pickup_id: -1,
  pickup_name: '',
  drop_off_id: -1,
  drop_off_name: '',
  drop_off_address: '',
  drop_off_apartment: '',
  drop_off_zip_code: '',
  droppoint_type: null,
  udrop_size: null,
  sender_phone: '',
  recipient_phone: '',
  order_size: '',
  length: '',
  width: '',
  height: '',
  item_price: '',
  order_description: '',
  order_type: 'Business',
  fragile: false,
  price: 0,
  office_address: '',
  office_address_city: '',
  office_address_zip_code: '',
  uploadedImages: [],
  imageFiles: []
})

const orderDataArray = ref([createDefaultShipment()])

// Computed property to get current order data (first item in array)
const orderData = computed(() => orderDataArray.value[0])

// Payment modal state
const isPaymentModalOpen = ref(false)
const draftId = ref('')
const pendingLocalDraft = ref<BusinessOrderDraftPayload | null>(null)
const isInAppBrowser = ref(false)
const isRestoringDraft = ref(false)
const isSubmitLocked = ref(false)
const draftPersistenceDisabled = ref(false)
let draftSaveTimeout: number | undefined

// Error state for clearing errors when user types
const validationErrors = ref<{[key: string]: boolean}>({})

// Track if form has been submitted to show validation errors for each shipment
const shipmentValidationStates = ref<{[key: string]: boolean}>({})

// Computed properties
const canProceed = computed(() => {
  // Check if all shipments are valid
  return orderDataArray.value.every(shipment => {
    if (!shipment.pickup_preference || !shipment.delivery_type) return false
    
    return validateShipmentInfo(shipment) && 
           validateContactInfo(shipment) && 
           validatePackageInfo(shipment).isValid
  })
})

const monthlyBillingEnabled = computed(() => {
  return Boolean(store.state.user?.business_data?.monthly_billing_enabled)
})

const primaryButtonTitle = computed(() => {
  if (!monthlyBillingEnabled.value) {
    return t('pay_shipment')
  }

  return orderDataArray.value.length > 1 ? 'Sukurti siuntas' : 'Sukurti siuntą'
})

const draftOwner = computed(() => ({
  userId: store.state.user?.id,
  businessSenderId: store.state.user?.business_data?.id || store.state.user?.business_data?.business_code || null,
}))

// Methods
const detectInAppBrowser = () => {
  const userAgent = navigator.userAgent || ''
  return /FBAN|FBAV|FB_IAB|Instagram|Line\/|LinkedInApp|Twitter/i.test(userAgent)
}

const ensureDraftId = () => {
  if (!draftId.value) {
    draftId.value = businessOrderDraftService.createDraftId()
  }

  return draftId.value
}

const copyCurrentUrl = async () => {
  const { useToast } = await import('vue-toast-notification')
  const $toast = useToast()

  try {
    await navigator.clipboard.writeText(window.location.href)
    $toast.success('Nuoroda nukopijuota.', { position: 'top', duration: 4000 })
  } catch (error) {
    const textarea = document.createElement('textarea')
    textarea.value = window.location.href
    document.body.appendChild(textarea)
    textarea.select()
    document.execCommand('copy')
    document.body.removeChild(textarea)
    $toast.success('Nuoroda nukopijuota.', { position: 'top', duration: 4000 })
  }
}

const saveDraft = async (event = 'draft_saved', saveRemote = true) => {
  if (draftPersistenceDisabled.value || isRestoringDraft.value || !hasDraftContent(orderDataArray.value)) {
    return
  }

  const localDraft = businessOrderDraftService.saveLocalDraft(
    ensureDraftId(),
    orderDataArray.value,
    draftOwner.value
  )

  if (!saveRemote || !localDraft || !store.state.token) {
    return
  }

  try {
    await businessOrderDraftService.saveRemoteDraft(store.state.token, localDraft, event)
  } catch (error) {
    console.warn('Remote business order draft save failed', error)
  }
}

const scheduleDraftSave = (event = 'draft_changed') => {
  if (draftSaveTimeout) {
    window.clearTimeout(draftSaveTimeout)
  }

  draftSaveTimeout = window.setTimeout(() => {
    saveDraft(event)
  }, 800)
}

const flushDraft = (event = 'draft_flushed') => {
  if (draftSaveTimeout) {
    window.clearTimeout(draftSaveTimeout)
    draftSaveTimeout = undefined
  }

  saveDraft(event)
}

const clearDraftAfterSuccess = async () => {
  draftPersistenceDisabled.value = true

  if (draftSaveTimeout) {
    window.clearTimeout(draftSaveTimeout)
    draftSaveTimeout = undefined
  }

  const completedDraftId = draftId.value
  businessOrderDraftService.clearLocalDraft()

  if (completedDraftId && store.state.token) {
    try {
      await businessOrderDraftService.deleteRemoteDraft(store.state.token, completedDraftId)
    } catch (error) {
      console.warn('Remote business order draft clear failed', error)
    }
  }

  draftId.value = businessOrderDraftService.createDraftId()
  pendingLocalDraft.value = null
}

const logDraftTelemetry = async (event: string, context: any = {}, error?: any) => {
  if (!store.state.token) {
    return
  }

  try {
    await businessOrderDraftService.logTelemetry(store.state.token, event, context, draftId.value, error)
  } catch (telemetryError) {
    console.warn('Business order telemetry failed', telemetryError)
  }
}

const restoreDraft = async () => {
  if (!pendingLocalDraft.value) {
    return
  }

  draftPersistenceDisabled.value = false
  isRestoringDraft.value = true
  draftId.value = pendingLocalDraft.value.draftId
  orderDataArray.value = pendingLocalDraft.value.orderData.map((shipment: any) => ({
    ...createDefaultShipment(),
    ...shipment,
    uploadedImages: [],
    imageFiles: [],
  }))
  pendingLocalDraft.value = null

  await nextTick()
  isRestoringDraft.value = false
  await saveDraft('draft_restored')
  await logDraftTelemetry('draft_restored', { shipments_count: orderDataArray.value.length })
}

const dismissDraft = async () => {
  const discardedDraftId = pendingLocalDraft.value?.draftId
  draftPersistenceDisabled.value = false
  pendingLocalDraft.value = null
  businessOrderDraftService.clearLocalDraft()

  if (discardedDraftId && store.state.token) {
    try {
      await businessOrderDraftService.deleteRemoteDraft(store.state.token, discardedDraftId)
    } catch (error) {
      console.warn('Remote business order draft discard failed', error)
    }
  }

  draftId.value = businessOrderDraftService.createDraftId()
  await logDraftTelemetry('draft_discarded', { discardedDraftId })
}

const handleVisibilityChange = () => {
  if (document.visibilityState === 'hidden') {
    flushDraft('page_hidden')
  }
}

const handlePageHide = () => {
  flushDraft('pagehide')
}

const onPickupChange = (index: number) => {
  const shipment = orderDataArray.value[index]
  
  // Clear only pickup-related data when pickup preference changes
  shipment.pickup_city_id = -1
  shipment.pickup_city_name = ''
  shipment.pickup_id = -1
  shipment.pickup_name = ''
  
  // DON'T reset delivery type - keep it as is
  // shipment.delivery_type = ''
  // shipment.droppoint_type = null
  
  // DON'T clear delivery-related data - keep it as is
  // shipment.delivery_city_id = -1
  // shipment.delivery_city_name = ''
  // shipment.drop_off_id = -1
  // shipment.drop_off_name = ''
  // shipment.drop_off_address = ''
  // shipment.drop_off_zip_code = ''
  // shipment.udrop_size = null
  
  // Recalculate price after pickup preference change
  calculateOrderPrice(index)
}

const onDeliveryChange = (index: number) => {
  const shipment = orderDataArray.value[index]
  
  // Clear all delivery-related data when delivery type changes
  shipment.delivery_city_id = -1
  shipment.delivery_city_name = ''
  shipment.drop_off_id = -1
  shipment.drop_off_name = ''
  shipment.drop_off_address = ''
  shipment.drop_off_apartment = ''
  shipment.drop_off_zip_code = ''
  shipment.droppoint_type = null
  shipment.udrop_size = null
  
  // Set droppoint_type based on delivery_type
  if (shipment.delivery_type === 'udrop') {
    shipment.droppoint_type = 'udrop'
  } else if (shipment.delivery_type === 'drop_point') {
    shipment.droppoint_type = 'drop_point'
  } else {
    shipment.droppoint_type = null // address delivery has no droppoint_type
  }
  
  // Recalculate price after delivery type change
  calculateOrderPrice(index)
}


const validateShipmentInfo = (shipment: any) => {
  if (shipment.pickup_preference === 'office') {
    // Office pickup validation
    if (!shipment.office_address || !shipment.office_address_city || !shipment.office_address_zip_code) {
      return false
    }
    
    // Delivery validation based on delivery type
    switch (shipment.delivery_type) {
      case 'drop_point':
        return shipment.drop_off_id !== -1
      case 'address':
        return shipment.drop_off_address && shipment.delivery_city_name && shipment.drop_off_zip_code
      case 'udrop':
        return shipment.drop_off_id !== -1 && shipment.udrop_size
      default:
        return false
    }
  } else if (shipment.pickup_preference === 'drop_point') {
    // Drop point pickup validation
    if (shipment.pickup_city_id === -1 || shipment.pickup_id === -1) {
      return false
    }
    
    // Delivery validation based on delivery type
    switch (shipment.delivery_type) {
      case 'drop_point':
        return shipment.drop_off_id !== -1
      case 'address':
        return shipment.drop_off_address && shipment.delivery_city_name && shipment.drop_off_zip_code
      case 'udrop':
        return shipment.drop_off_id !== -1 && shipment.udrop_size
      default:
        return false
    }
  }
  
  return false
}

const validateContactInfo = (shipment: any) => {
  // Phone number validation (Lithuanian format: +370xxxxxxxxx)
  const phoneRegex = /^\+370[0-9]{8}$/
  
  return shipment.sender_phone && 
         shipment.recipient_phone &&
         phoneRegex.test(shipment.sender_phone) &&
         phoneRegex.test(shipment.recipient_phone)
}

const validatePackageInfo = (shipment: any) => {
  // Price validation (must be a positive number)
  const price = parseFloat(shipment.item_price)
  const isValidPrice = !isNaN(price) && price > 0
  
  // Size validation (must have either order_size or udrop_size)
  const hasValidSize = shipment.order_size || shipment.udrop_size
  
  return { isValid: isValidPrice && hasValidSize, isValidPrice, hasValidSize }
}

const getPackageValidationMessage = (shipment: any) => {
  const validation = validatePackageInfo(shipment)
  
  if (!validation.isValidPrice && !validation.hasValidSize) {
    // Both price and size are missing
    if (shipment.delivery_type === 'udrop') {
      return 'Prašome įvesti teisingą kainą ir pasirinkti UDrop dydį.'
    } else {
      return 'Prašome įvesti teisingą kainą ir siuntos svorį.'
    }
  } else if (!validation.isValidPrice) {
    return 'Prašome įvesti teisingą kainą.'
  } else if (!validation.hasValidSize) {
    if (shipment.delivery_type === 'udrop') {
      return 'Prašome pasirinkti UDrop dydį.'
    } else {
      return 'Prašome įvesti siuntos svorį.'
    }
  }
  
  return 'Prašome įvesti teisingą kainą ir siuntos dydį.'
}

const addAdditionalShipment = () => {
  const shipment = createDefaultShipment()
  shipment.sender_phone = store.state.user?.business_data?.business_phone || ''
  orderDataArray.value.push(shipment)
}

const removeShipment = (index: number) => {
  if (index > 0 && orderDataArray.value.length > 1) {
    orderDataArray.value.splice(index, 1)
  }
}

const createOrder = async () => {
  if (isSubmitLocked.value || isCreating.value) {
    return
  }

  isSubmitLocked.value = true

  try {
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    ensureDraftId()
    await logDraftTelemetry('business_order_submit_clicked', {
      shipments_count: orderDataArray.value.length,
      monthly_billing: monthlyBillingEnabled.value,
      in_app_browser: isInAppBrowser.value,
    })
  
  // Mark that form has been submitted to show validation errors for all shipments
  for (let i = 0; i < orderDataArray.value.length; i++) {
    shipmentValidationStates.value[`shipment_${i}_info`] = true
  }
  
  // Clear previous validation errors
  validationErrors.value = {}
  
  // Validate all shipments and show specific errors
  for (let i = 0; i < orderDataArray.value.length; i++) {
    const shipment = orderDataArray.value[i]
    const shipmentNumber = i + 1
    
    // Check pickup and delivery type selection
    if (!shipment.pickup_preference) {
      validationErrors.value[`shipment_${i}_pickup_type`] = true
      $toast.error(`Siunta ${shipmentNumber}: Prašome pasirinkti paėmimo metodą.`, { position: 'top', duration: 6000 })
      scrollToFirstError()
      return
    }
    
    if (!shipment.delivery_type) {
      validationErrors.value[`shipment_${i}_delivery_type`] = true
      $toast.error(`Siunta ${shipmentNumber}: Prašome pasirinkti pristatymo metodą.`, { position: 'top', duration: 6000 })
      scrollToFirstError()
      return
    }
    
    // Check shipment info
    if (!validateShipmentInfo(shipment)) {
      validationErrors.value[`shipment_${i}_info`] = true
      $toast.error(`Siunta ${shipmentNumber}: Prašome užpildyti visus pristatymo laukus.`, { position: 'top', duration: 6000 })
      scrollToFirstError()
      return
    }
    
    // Check contact info
    if (!validateContactInfo(shipment)) {
      validationErrors.value[`shipment_${i}_contact`] = true
      $toast.error(`Siunta ${shipmentNumber}: Telefono numeriai turi būti formatu +370xxxxxxxxx.`, { position: 'top', duration: 6000 })
      scrollToFirstError()
      return
    }
    
    // Check package info
    const packageValidation = validatePackageInfo(shipment)
    if (!packageValidation.isValid) {
      validationErrors.value[`shipment_${i}_package`] = true
      const errorMessage = getPackageValidationMessage(shipment)
      $toast.error(`Siunta ${shipmentNumber}: ${errorMessage}`, { position: 'top', duration: 6000 })
      scrollToFirstError()
      return
    }
  }
  
  // Calculate total price
  const totalPrice = orderDataArray.value.reduce((sum, shipment) => sum + (shipment.price || 0), 0)
  
  if (totalPrice <= 0) {
    validationErrors.value['total_price'] = true
    $toast.error('Prašome patikrinti siuntų kainas.', { position: 'top', duration: 6000 })
    scrollToFirstError()
    return
  }
  
  if (monthlyBillingEnabled.value) {
    await saveDraft('monthly_submit_started')
    await createMonthlyBilledOrder($toast)
    return
  }

    await saveDraft('payment_modal_opened')
    isPaymentModalOpen.value = true
  } finally {
    isSubmitLocked.value = false
  }
}

const createMonthlyBilledOrder = async ($toast: any) => {
  isCreating.value = true

  try {
    const response = await businessOrderService.createOrder(orderDataArray.value, store.state.token, draftId.value)
    const responseData = response.data?.data || {}

    if (response.status === 200 && response.data?.status === 'success' && responseData.monthly_billing) {
      await logDraftTelemetry('monthly_order_created', { order_ids: responseData.order_ids || [] })
      await clearDraftAfterSuccess()
      $toast.success('Užsakymas sukurtas ir įtrauktas į mėnesinę sąskaitą.', { position: 'top', duration: 6000 })
      router.push('/business-orders')
      return
    }

    throw new Error(response.data?.message || 'Nepavyko sukurti mėnesinio atsiskaitymo užsakymo.')
  } catch (error) {
    console.error('Monthly billed order creation error:', error)
    await logDraftTelemetry('monthly_order_failed', {}, error)
    $toast.error('Nepavyko sukurti užsakymo su mėnesine sąskaita. Bandykite dar kartą.', { position: 'top', duration: 6000 })
  } finally {
    isCreating.value = false
  }
}

const handlePaymentSuccess = async (orderIds: string[]) => {
  try {
    // console.log('Payment successful, order IDs:', orderIds)
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    await logDraftTelemetry('business_order_success', { order_ids: orderIds || [] })
    await clearDraftAfterSuccess()
    $toast.success('Mokėjimas sėkmingas! Užsakymas sukurtas.', { position: 'top', duration: 6000 })
    
    // Navigate to orders page
    router.push('/business-orders')
  } catch (error) {
    // console.error('Error handling payment success:', error)
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.error('Įvyko klaida apdorojant mokėjimą.', { position: 'top', duration: 6000 })
  }
}

const handlePaymentError = async (error: any) => {
  console.error('Payment error:', error)
  await logDraftTelemetry('business_order_payment_error', {}, error)
  const { useToast } = await import('vue-toast-notification')
  const $toast = useToast()
  $toast.error('Mokėjimas nepavyko. Bandykite dar kartą.', { position: 'top', duration: 6000 })
}

// Load business data on mount
onMounted(async () => {
  isInAppBrowser.value = detectInAppBrowser()
  draftId.value = businessOrderDraftService.createDraftId()

  try {
    await store.dispatch('refreshUserData')
  } catch (error) {
    console.warn('Business user refresh failed before order form mount', error)
  }

  let localDraft = businessOrderDraftService.loadLocalDraft(draftOwner.value)
  if (!localDraft && store.state.token) {
    try {
      const remoteDraftResponse = await businessOrderDraftService.fetchRemoteDraft(store.state.token)
      const remoteDraft = remoteDraftResponse.data?.data
      const remotePayload = remoteDraft?.payload

      if (remotePayload?.orderData) {
        localDraft = {
          ...remotePayload,
          draftId: remoteDraft.draft_id || remotePayload.draftId,
        }
      }
    } catch (error) {
      console.warn('Remote business order draft load failed', error)
    }
  }

  if (localDraft && hasDraftContent(localDraft.orderData)) {
    pendingLocalDraft.value = localDraft
    draftId.value = localDraft.draftId
  }

  const businessData = store.state.user.business_data
  if (businessData && !pendingLocalDraft.value) {
    orderData.value.sender_phone = businessData.business_phone || ''
  }

  document.addEventListener('visibilitychange', handleVisibilityChange)
  window.addEventListener('pagehide', handlePageHide)

  await logDraftTelemetry('business_order_form_loaded', {
    in_app_browser: isInAppBrowser.value,
    has_local_draft: Boolean(pendingLocalDraft.value),
    monthly_billing: monthlyBillingEnabled.value,
  })
})

onBeforeUnmount(() => {
  flushDraft('component_unmounted')
  document.removeEventListener('visibilitychange', handleVisibilityChange)
  window.removeEventListener('pagehide', handlePageHide)
})

watch(orderDataArray, () => {
  if (isRestoringDraft.value) {
    return
  }

  if (hasDraftContent(orderDataArray.value)) {
    scheduleDraftSave()
  }
}, { deep: true })

const onFilesSelected = (files: File[], index: number) => {
  // Store files for each shipment
  if (!orderDataArray.value[index].imageFiles) {
    orderDataArray.value[index].imageFiles = []
  }
  orderDataArray.value[index].imageFiles = files
  
  // Also update the global imageFiles for backward compatibility
  imageFiles.value = files
}

const updateUploadedImages = (images: string[], index: number) => {
  // Update uploadedImages for preview
  orderDataArray.value[index].uploadedImages = images
}

const removeFile = (fileIndex: number, shipmentIndex: number) => {
  // Remove file from imageFiles array
  if (orderDataArray.value[shipmentIndex].imageFiles) {
    orderDataArray.value[shipmentIndex].imageFiles.splice(fileIndex, 1)
  }
}

// Update methods to work with multiple shipments
const updateDroppointType = (value: any, index: number) => {
  const actualValue = value && value.value !== undefined ? value.value : value
  orderDataArray.value[index].droppoint_type = actualValue
}

const updateSenderPhone = (value: any, index: number) => {
  orderDataArray.value[index].sender_phone = value?.value || value || ''
}

const updateRecipientPhone = (value: any, index: number) => {
  orderDataArray.value[index].recipient_phone = value?.value || value || ''
}

const updateShipmentSize = (value: any, index: number) => {
  orderDataArray.value[index].order_size = value?.value || value || ''
  calculateOrderPrice(index)
}

const updateShipmentLength = (value: any, index: number) => {
  orderDataArray.value[index].length = value?.value || value || ''
}

const updateShipmentWidth = (value: any, index: number) => {
  orderDataArray.value[index].width = value?.value || value || ''
}

const updateShipmentHeight = (value: any, index: number) => {
  orderDataArray.value[index].height = value?.value || value || ''
}

const updateShipmentWorth = (value: any, index: number) => {
  orderDataArray.value[index].item_price = value?.value || value || ''
}

const updateShipmentDescription = (value: any, index: number) => {
  orderDataArray.value[index].order_description = value?.value || value || ''
}

const updateShipmentFragile = (value: any, index: number) => {
  orderDataArray.value[index].fragile = Boolean(value?.value || value)
}

const updateUdropSize = (value: any, index: number) => {
  orderDataArray.value[index].udrop_size = value?.value || value || null
  calculateOrderPrice(index)
}

// Create debounced price calculation function
const debouncedCalculateOrderPrice = debounce(async (index: number) => {
  try {
    const shipment = orderDataArray.value[index]
    
    // Only calculate if we have the required data
    if (!shipment.order_size && !shipment.udrop_size) {
      shipment.price = 0
      return
    }

    const requestData = {
      weight: shipment.order_size ? parseFloat(shipment.order_size) : 0,
      delivery_type: shipment.delivery_type,
      pickup_type: shipment.pickup_preference,
      droppoint_type: shipment.droppoint_type,
      udrop_size: shipment.udrop_size
    }

    const token = store.state.token
    const response = await axios.post('/api/business/order/calculate/price', requestData, {
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    })

    if (response.status === 200) {
      shipment.price = response.data.price || 0
    } else {
      console.error('Error calculating price:', response.statusText)
      shipment.price = 0
    }
  } catch (error) {
    console.error('Error calculating order price:', error)
    orderDataArray.value[index].price = 0
  }
}, 500) // 500ms debounce

const calculateOrderPrice = (index: number) => {
  debouncedCalculateOrderPrice(index)
}

// Clear validation errors when user starts typing
const clearValidationError = (errorKey: string) => {
  if (validationErrors.value[errorKey]) {
    validationErrors.value[errorKey] = false
  }
  // Clear specific shipment validation state when user starts making changes
  if (errorKey.includes('_info')) {
    shipmentValidationStates.value[errorKey] = false
  }
}

// Clear all validation errors
const clearAllValidationErrors = () => {
  validationErrors.value = {}
  shipmentValidationStates.value = {}
}

// Scroll to first error function
const scrollToFirstError = () => {
  console.log('scrollToFirstError called')
  
  // Wait for DOM to update with error messages
  nextTick(() => {
    // Add a small delay to ensure DOM is fully updated
    setTimeout(() => {
      console.log('Starting scroll to error search...')
      
      // Try multiple approaches to find error elements
      let targetElement = null
      
      // 1. Look for input with red border (error state)
      const errorInput = document.querySelector('input[style*="border: 1px solid #C4262D"]')
      console.log('Found error input:', errorInput)
      if (errorInput) {
        targetElement = errorInput.closest('.form-input') || errorInput
      }
      
      
      
      // 3. Look for .error-color elements
      if (!targetElement) {
        const errorColor = document.querySelector('.error-color')
        console.log('Found error color:', errorColor)
        if (errorColor) {
          targetElement = errorColor.closest('.form-input') || errorColor
        }
      }
      
      // 4. Look for .validation-error elements
      if (!targetElement) {
        const validationError = document.querySelector('.validation-error')
        console.log('Found validation error:', validationError)
        if (validationError) {
          targetElement = validationError.closest('.form-input') || validationError
        }
      }
      
      // 5. Look for select elements with .error class
      if (!targetElement) {
        const errorSelect = document.querySelector('select.error')
        console.log('Found error select:', errorSelect)
        if (errorSelect) {
          targetElement = errorSelect.closest('.form-input') || errorSelect
        }
      }
      
      // 6. Look for any element with error in class name
      if (!targetElement) {
        const anyError = document.querySelector('[class*="error"]')
        console.log('Found any error:', anyError)
        if (anyError) {
          targetElement = anyError.closest('.form-input') || anyError
        }
      }
      
      // 7. Look for elements with validation error state
      if (!targetElement) {
        const validationElements = document.querySelectorAll('[class*="validation"], [class*="invalid"]')
        console.log('Found validation elements:', validationElements.length)
        if (validationElements.length > 0) {
          targetElement = validationElements[0].closest('.form-input') || validationElements[0]
        }
      }
      
      console.log('Target element found:', targetElement)
      
      if (targetElement) {
        console.log('Scrolling to target element')
        // Scroll to the error element with smooth behavior
        targetElement.scrollIntoView({ 
          behavior: 'smooth', 
          block: 'center',
          inline: 'nearest'
        })
      } else {
        console.log('No target element found, scrolling to first form section')
        // If no specific error element found, scroll to the first form section
        const firstFormSection = document.querySelector('.shipment-data-list, .data-list, .shipment-type-section')
        if (firstFormSection) {
          console.log('Found first form section:', firstFormSection)
          firstFormSection.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'start',
            inline: 'nearest'
          })
        } else {
          console.log('No form section found, scrolling to top')
          // Fallback: scroll to top of page
          window.scrollTo({
            top: 0,
            behavior: 'smooth'
          })
        }
      }
    }, 100) // 100ms delay to ensure DOM is updated
  })
}
</script>

<style scoped>
.add-shipment-section {
  margin: 1rem 0;
}

.border-divider {
  height: 1px;
  background-color: #E5E7EB;
  margin: 0.75rem 0;
}

.add-shipment-button {
  display: flex;
  justify-content: center;
  margin-bottom: 0.75rem;
}

.delete-shipment-button-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 1rem;
}

.browser-warning,
.draft-restore-banner {
  display: flex;
  gap: 1rem;
  align-items: center;
  width: 100%;
  margin: 0 0 1rem;
  padding: 1rem 1.125rem;
  border: 1px solid #e5e7eb;
  border-left: 4px solid #f59e0b;
  border-radius: 12px;
  background: #ffffff;
  color: #111827;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.draft-restore-banner {
  border-left-color: #dc2626;
}

.browser-warning-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 0 0 2rem;
  width: 2rem;
  height: 2rem;
  border-radius: 999px;
  background: #fff7ed;
  color: #ea580c;
}

.browser-warning-copy,
.draft-restore-banner > div:first-child {
  flex: 1;
  min-width: 0;
}

.browser-warning-title,
.draft-restore-title {
  margin: 0 0 0.25rem;
  font-size: 1rem;
  font-weight: 700;
  color: #111827;
}

.browser-warning-text,
.draft-restore-text {
  margin: 0;
  font-size: 0.875rem;
  line-height: 1.45;
  color: #4b5563;
}

.browser-warning-action,
.draft-restore-primary,
.draft-restore-secondary {
  min-height: 2.25rem;
  padding: 0.45rem 0.75rem;
  border-radius: 6px;
  font-size: 0.875rem;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.2s ease;
}

.browser-warning-action,
.draft-restore-secondary {
  border: 1px solid #d1d5db;
  background: #ffffff;
  color: #374151;
}

.browser-warning-action:hover,
.draft-restore-secondary:hover {
  border-color: #9ca3af;
  background: #f9fafb;
}

.draft-restore-primary {
  border: 1px solid #dc2626;
  background: #dc2626;
  color: #ffffff;
}

.draft-restore-primary:hover {
  border-color: #b91c1c;
  background: #b91c1c;
}

.draft-restore-actions {
  display: flex;
  gap: 0.5rem;
  align-items: center;
}

.monthly-billing-notice {
  display: flex;
  gap: 0.875rem;
  align-items: flex-start;
  max-width: 46rem;
  margin: 0 auto 1rem;
  padding: 0.875rem 1rem;
  border: 1px solid #bfdbfe;
  border-radius: 10px;
  background: #eff6ff;
  color: #1e3a8a;
}

.monthly-billing-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  flex: 0 0 2rem;
  width: 2rem;
  height: 2rem;
  border-radius: 999px;
  background: #dbeafe;
  color: #2563eb;
}

.monthly-billing-title {
  margin: 0 0 0.25rem;
  font-size: 0.95rem;
  font-weight: 700;
}

.monthly-billing-text {
  margin: 0;
  font-size: 0.875rem;
  line-height: 1.45;
  color: #1d4ed8;
}

.shipment-data-list {
  margin-bottom: 1.5rem;
  background-color: #F9FAFB;
}

.shipment-data-list:not(:last-child) {
  margin-bottom: 1.5rem;
}

.shipment-section,
.contact-section,
.package-section {
  margin-bottom: 0.75rem;
}

.shipment-section:last-child,
.contact-section:last-child,
.package-section:last-child {
  margin-bottom: 0;
}

.shipment-type-section {
  margin-bottom: 1rem;
}

.shipment-type-content {
  padding: 1rem;
}

@media (max-width: 768px) {
  .browser-warning,
  .draft-restore-banner {
    align-items: flex-start;
    flex-direction: column;
  }

  .draft-restore-actions,
  .browser-warning-action {
    width: 100%;
  }

  .draft-restore-primary,
  .draft-restore-secondary {
    flex: 1;
  }

  .shipment-type-content {
    padding: 1.25rem;
  }
}

@media (max-width: 480px) {
  .shipment-type-content {
    padding: 1rem;
  }
}

@media (max-width: 360px) {
  .shipment-type-content {
    padding: 0.875rem;
  }
}

.title-wrapper {
  margin-bottom: 1rem;
}

.title {
  font-size: 1rem;
  font-weight: 600;
  color: #333;
}

.error-message {
  color: #dc2626;
  font-size: 0.875rem;
  margin-top: 0.5rem;
  padding-left: 0.5rem;
}

.form-select.error {
  border-color: #dc2626;
  box-shadow: 0 0 0 1px #dc2626;
  margin: 0 0 0.25rem 0;
}

.subtitle {
  font-size: 0.8rem;
  color: #666;
  margin: 0;
}

.selection-row {
  display: flex;
  align-items: flex-end;
  gap: 1.5rem;
  margin-top: 0;
  padding: 0;
  background: transparent;
  border-radius: 0;
  box-shadow: none;
}

.select-group {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.select-label {
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.25rem;
}

.form-select {
  width: 100%;
  padding: 0.625rem 0.875rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 0.9rem;
  color: #374151;
  background-color: #ffffff;
  transition: all 0.2s ease;
  cursor: pointer;
  font-weight: 400;
  min-height: 42px;
}

.form-select:focus {
  outline: none;
  border-color: #6b7280;
  box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.1);
}

.form-select:disabled {
  background-color: #f9fafb;
  color: #9ca3af;
  cursor: not-allowed;
  border-color: #e5e7eb;
}

.form-select:hover:not(:disabled) {
  border-color: #9ca3af;
}

.arrow-separator {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0.75rem 0;
  color: #6b7280;
  font-size: 1.25rem;
  min-width: 2rem;
}

/* Enhanced Responsive design */
@media (max-width: 1024px) {
  .shipment-type-section {
    margin-bottom: 1.25rem;
  }
  
  .selection-row {
    gap: 1.5rem;
  }
  
  .form-select {
    padding: 0.875rem 1rem;
    min-height: 52px;
  }
}

@media (max-width: 768px) {
  .shipment-type-section {
    margin-bottom: 1rem;
  }
  
  .selection-row {
    flex-direction: column;
    gap: 1.25rem;
    padding: 0;
  }
  
  .select-group {
    width: 100%;
  }
  
  .arrow-separator {
    transform: rotate(90deg);
    padding: 0.25rem 0;
    min-width: auto;
    height: 1rem;
  }
  
  .form-select {
    font-size: 16px; /* Prevents zoom on iOS */
    min-height: 52px;
    padding: 1rem 1.25rem;
    border-radius: 10px;
  }
  
  .select-label {
    font-size: 0.9rem;
    margin-bottom: 0.625rem;
    font-weight: 600;
  }
  
  .title {
    font-size: 1.1rem;
    margin-bottom: 0.375rem;
  }
  
  .subtitle {
    font-size: 0.85rem;
    line-height: 1.4;
  }
  
  .title-wrapper {
    margin-bottom: 1.25rem;
  }
}

@media (max-width: 480px) {
  .shipment-type-section {
    margin-bottom: 0.875rem;
  }
  
  .selection-row {
    gap: 1rem;
  }
  
  .title {
    font-size: 1rem;
    margin-bottom: 0.25rem;
  }
  
  .subtitle {
    font-size: 0.8rem;
    line-height: 1.3;
  }
  
  .title-wrapper {
    margin-bottom: 1rem;
  }
  
  .form-select {
    font-size: 16px;
    padding: 1.125rem 1rem;
    min-height: 54px;
    border-radius: 8px;
  }
  
  .select-label {
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
  }
  
  .arrow-separator {
    font-size: 1.125rem;
  }
}

@media (max-width: 360px) {
  .title {
    font-size: 0.95rem;
  }
  
  .subtitle {
    font-size: 0.75rem;
  }
  
  .form-select {
    padding: 1rem 0.875rem;
    font-size: 15px;
  }
  
  .select-label {
    font-size: 0.8rem;
  }
}
</style>
