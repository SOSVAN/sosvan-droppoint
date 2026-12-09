<template>
  <div class="page">
    <div class="courier-call-container">
      <!-- Header -->
      <div class="page-header">
        <h1>{{ $t('call_courier') }}</h1>
        <p>{{ $t('select_shipments_for_courier') }}</p>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="loading-state">
        <div class="spinner"></div>
        <p>{{ $t('loading_shipments') }}...</p>
      </div>

      <!-- No Shipments -->
      <div v-else-if="pendingShipments.length === 0" class="no-shipments">
        <div class="no-shipments-icon">
          <i class="fas fa-box-open"></i>
        </div>
        <h3>{{ $t('no_pending_shipments') }}</h3>
        <p>{{ $t('no_pending_shipments_description') }}</p>
        <ButtonComponent
          @click="navigateToCreateOrder"
          :btnTitle="$t('create_shipment')"
          :btnWidth="'12rem'"
          :btnHeight="'2.5rem'"
          class="create-shipment-btn"
        />
      </div>

      <!-- Shipments List -->
      <div v-else class="shipments-section">
        <div class="section-header">
          <h2>{{ $t('pending_shipments') }} ({{ pendingShipments.length }})</h2>
          <div class="select-actions">
            <button @click="selectAll" class="select-btn">
              {{ $t('select_all') }}
            </button>
            <button @click="deselectAll" class="select-btn">
              {{ $t('deselect_all') }}
            </button>
          </div>
        </div>

        <div class="shipments-list">
          <div 
            v-for="shipment in pendingShipments" 
            :key="shipment.id"
            class="shipment-item"
            :class="{ 'selected': selectedShipments.includes(shipment.id) }"
          >
            <div class="shipment-checkbox">
              <input
                type="checkbox"
                :id="`shipment-${shipment.id}`"
                :value="shipment.id"
                v-model="selectedShipments"
                class="checkbox-input"
                @click.stop
              />
              <label :for="`shipment-${shipment.id}`" class="checkbox-label"></label>
            </div>
            <div class="shipment-info">
              <div class="shipment-code">{{ shipment.shipment_code || shipment.order_ref }}</div>
            </div>
          </div>
        </div>

        <!-- Transport Information -->
        <div class="pickup-deadline-section">
          <label for="pickup-deadline-note" class="deadline-label">
            {{ $t('pickup_deadline_note') }}
          </label>
          <input
            type="text"
            id="pickup-deadline-note"
            v-model="pickupDeadlineNote"
            maxlength="150"
            :placeholder="$t('pickup_deadline_note_placeholder')"
            class="deadline-input"
          />
          <div class="char-count">{{ pickupDeadlineNote.length }} / 150</div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
          <ButtonComponent
            @click="navigateToOrders"
            :btnTitle="$t('back_to_orders')"
            :btnWidth="'12rem'"
            :btnHeight="'2.5rem'"
            class="back-btn"
          />
          <ButtonComponent
            @click="callCourier"
            :btnTitle="$t('call_courier')"
            :btnWidth="'12rem'"
            :btnHeight="'2.5rem'"
            :disabled="selectedShipments.length === 0 || isCalling"
            :isLoading="isCalling"
            class="call-btn"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import ButtonComponent from '../../../components/button/ButtonComponent.vue'
import apiService from '../../../services/apiService'
import { apiEndpoint } from '../../../constants/api'
import './CourierCall.scss'

const store = useStore()
const router = useRouter()
const { t } = useI18n()

// Reactive data
const pendingShipments = ref([])
const selectedShipments = ref([])
const pickupDeadlineNote = ref('')
const isLoading = ref(false)
const isCalling = ref(false)

// Load pending shipments on mount
onMounted(async () => {
  await loadPendingShipments()
})

const loadPendingShipments = async () => {
  isLoading.value = true
  
  try {
    const response = await apiService.get(apiEndpoint.getBusinessOrders(), {
      params: {
        page: 1,
        status: 'PENDING',
        pickupType: 'office',
        per_page: 100 // Get all pending shipments
      }
    })
    
    if (response.data && response.data.data) {
      pendingShipments.value = response.data.data
    }
  } catch (error) {
    console.error('Error loading pending shipments:', error)
  } finally {
    isLoading.value = false
  }
}

const toggleShipment = (shipmentId: number) => {
  const index = selectedShipments.value.indexOf(shipmentId)
  if (index > -1) {
    selectedShipments.value.splice(index, 1)
  } else {
    selectedShipments.value.push(shipmentId)
  }
}

const selectAll = () => {
  selectedShipments.value = pendingShipments.value.map(shipment => shipment.id)
}

const deselectAll = () => {
  selectedShipments.value = []
}

const callCourier = async () => {
  if (selectedShipments.value.length === 0) return
  
  isCalling.value = true
  
  try {
    const payload: any = {
      order_ids: selectedShipments.value
    }
    
    // Add pickup_deadline_note if provided
    if (pickupDeadlineNote.value.trim()) {
      payload.pickup_deadline_note = pickupDeadlineNote.value.trim()
    }
    
    const response = await apiService.post(apiEndpoint.callCourier(), payload)
    
    if (response.data && response.data.status === 'success') {
      // Show success message
      const { useToast } = await import('vue-toast-notification')
      const $toast = useToast()
      $toast.success(t('courier_called_successfully'), { 
        position: 'top', 
        duration: 5000 
      })
      
      // Navigate back to orders
      router.push('/business-orders')
    } else {
      throw new Error(response.data.message || 'Unknown error')
    }
  } catch (error) {
    console.error('Error calling courier:', error)
    
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.error(t('error_calling_courier'), { 
      position: 'top', 
      duration: 5000 
    })
  } finally {
    isCalling.value = false
  }
}

const navigateToOrders = () => {
  router.push('/business-orders')
}

const navigateToCreateOrder = () => {
  router.push('/business-create-order')
}
</script>
