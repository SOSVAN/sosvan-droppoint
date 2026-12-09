<template>
  <div class="page">
    <div class="handover-container">
      <!-- Page Header -->
      <div class="page-header">
        <h1>{{ $t('handover_shipments') }}</h1>
        <p>{{ $t('handover_shipments_description') }}</p>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="loading-state">
        <div class="spinner"></div>
        <p>{{ $t('loading') }}...</p>
      </div>


      <!-- Driver Code Input Step -->
      <div v-if="step === 1" class="driver-code-step">
        <div class="input-section">
          <h2>{{ $t('enter_driver_code') }}</h2>
          <div class="input-group">
            <input
              v-model="driverCode"
              type="text"
              :placeholder="$t('driver_code_placeholder')"
              class="driver-code-input"
              @keyup.enter="loadDriverShipments"
            />
            <ButtonComponent
              @click="loadDriverShipments"
              :btnTitle="$t('search_shipments')"
              :btnWidth="'12rem'"
              :btnHeight="'2.5rem'"
              :disabled="!driverCode.trim() || isLoadingDriver"
              :isLoading="isLoadingDriver"
              class="search-btn"
            />
          </div>
        </div>
      </div>

      <!-- Shipments Selection Step -->
      <div v-else-if="step === 2" class="shipments-step">
        <div class="shipments-section">
          <div class="section-header">
            <h2>{{ $t('available_shipments') }} ({{ availableShipments.length }})</h2>
            <div class="select-actions">
              <button @click="selectAll" class="select-btn">{{ $t('select_all') }}</button>
              <button @click="deselectAll" class="select-btn">{{ $t('deselect_all') }}</button>
            </div>
          </div>

          <div v-if="availableShipments.length === 0" class="no-shipments">
            <h3>{{ $t('no_shipments_available') }}</h3>
            <p>{{ $t('no_shipments_available_description') }}</p>
          </div>

          <div v-else class="shipments-list">
            <div 
              v-for="shipment in availableShipments" 
              :key="shipment.id"
              class="shipment-item"
              :class="{ 'selected': selectedShipments.includes(shipment.id) }"
              @click="toggleShipment(shipment.id)"
            >
              <div class="shipment-checkbox">
                <input
                  type="checkbox"
                  :id="`shipment-${shipment.id}`"
                  :checked="selectedShipments.includes(shipment.id)"
                  class="checkbox-input"
                />
                <label
                  :for="`shipment-${shipment.id}`"
                  class="checkbox-label"
                  @click.stop.prevent="toggleShipment(shipment.id)"
                ></label>
              </div>
              <div class="shipment-info">
                <div class="shipment-code">{{ shipment.shipment_code || shipment.order_ref }}</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
          <ButtonComponent
            @click="goBackToStep1"
            :btnTitle="$t('back')"
            :btnWidth="'12rem'"
            :btnHeight="'2.5rem'"
            class="back-btn"
          />
          <ButtonComponent
            @click="confirmHandover"
            :btnTitle="$t('confirm_handover')"
            :btnWidth="'12rem'"
            :btnHeight="'2.5rem'"
            :disabled="selectedShipments.length === 0 || isHandingOver"
            :isLoading="isHandingOver"
            class="handover-btn"
          />
        </div>
      </div>

      <!-- Success Step -->
      <div v-else-if="step === 3" class="success-step">
        <h2>{{ $t('handover_successful') }}</h2>
        <p>{{ $t('handover_successful_description', { count: handedOverCount }) }}</p>
        <div class="success-actions">
          <ButtonComponent
            @click="goToDashboard"
            :btnTitle="$t('back_to_dashboard')"
            :btnWidth="'12rem'"
            :btnHeight="'2.5rem'"
            class="dashboard-btn"
          />
          <ButtonComponent
            @click="startNewHandover"
            :btnTitle="$t('handover_more_shipments')"
            :btnWidth="'12rem'"
            :btnHeight="'2.5rem'"
            class="new-handover-btn"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import ButtonComponent from '../../../components/button/ButtonComponent.vue'
import apiService from '../../../services/apiService'
import { apiEndpoint } from '../../../constants/api'
import './HandoverShipments.scss'

const store = useStore()
const router = useRouter()
const { t } = useI18n()

// Reactive data
const step = ref(1) // 1: driver code input, 2: select shipments, 3: success
const driverCode = ref('')
const availableShipments = ref([])
const selectedShipments = ref([])
const handedOverCount = ref(0)

// Loading states
const isLoading = ref(false)
const isLoadingDriver = ref(false)
const isHandingOver = ref(false)

// Computed

// Load driver shipments
const loadDriverShipments = async () => {
  if (!driverCode.value.trim()) return
  
  isLoadingDriver.value = true
  
  try {
    const response = await apiService.post(apiEndpoint.getDriverShipments(), {
      driver_code: driverCode.value.trim()
    })
    
    if (response.data && response.data.data) {
      availableShipments.value = response.data.data
      selectedShipments.value = []
      step.value = 2
    }
  } catch (error) {
    console.error('Error loading driver shipments:', error)
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    
    // Show backend error message if available
    const backendMessage = error.response?.data?.message
    const errorMessage = backendMessage ? t(backendMessage) : t('error_loading_shipments')
    $toast.error(errorMessage, { position: 'top', duration: 8000 })
  } finally {
    isLoadingDriver.value = false
  }
}

// Toggle shipment selection
const toggleShipment = (shipmentId: number) => {
  const index = selectedShipments.value.indexOf(shipmentId)
  if (index > -1) {
    selectedShipments.value.splice(index, 1)
  } else {
    selectedShipments.value.push(shipmentId)
  }
}

// Select all shipments
const selectAll = () => {
  selectedShipments.value = availableShipments.value.map(shipment => shipment.id)
}

// Deselect all shipments
const deselectAll = () => {
  selectedShipments.value = []
}

// Confirm handover
const confirmHandover = async () => {
  if (selectedShipments.value.length === 0) {
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.warning(t('select_at_least_one_shipment'), { position: 'top', duration: 5000 })
    return
  }
  
  isHandingOver.value = true
  
  try {
    const response = await apiService.post(apiEndpoint.confirmHandover(), {
      driver_code: driverCode.value.trim(),
      shipment_codes: availableShipments.value
        .filter(shipment => selectedShipments.value.includes(shipment.id))
        .map(shipment => shipment.shipment_code || shipment.order_ref)
    })
    
    const data = response.data || {}
    const isOk = (data.status === 'success' || data.status === 'SUCCESS' || (typeof data.updated_count === 'number' && data.updated_count > 0))
    if (isOk) {
      handedOverCount.value = selectedShipments.value.length
      // Refresh list from server so statuses reflect latest state
      await loadDriverShipments()
      step.value = 2
      selectedShipments.value = []
      window.scrollTo({ top: 0, behavior: 'smooth' })
      
      // Show success message
      const { useToast } = await import('vue-toast-notification')
      const $toast = useToast()
      const successMessage = data.message ? t(data.message) : t('handover_successful')
      $toast.success(successMessage, { position: 'top', duration: 5000 })
    } else {
      const { useToast } = await import('vue-toast-notification')
      const $toast = useToast()
      const backendMessage = response.data?.message
      const errorMessage = backendMessage ? t(backendMessage) : t('error_confirming_handover')
      $toast.error(errorMessage, { position: 'top', duration: 7000 })
    }
  } catch (error) {
    console.error('Error confirming handover:', error)
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    
    // Show backend error message if available
    const backendMessage = error.response?.data?.message
    const errorMessage = backendMessage ? t(backendMessage) : t('error_confirming_handover')
    $toast.error(errorMessage, { position: 'top', duration: 8000 })
  } finally {
    isHandingOver.value = false
  }
}

// Navigation methods
const goBackToStep1 = () => {
  step.value = 1
  availableShipments.value = []
  selectedShipments.value = []
}

const goToDashboard = () => {
  router.push('/business-dashboard')
}

const startNewHandover = () => {
  step.value = 1
  driverCode.value = ''
  availableShipments.value = []
  selectedShipments.value = []
  handedOverCount.value = 0
}
</script>
