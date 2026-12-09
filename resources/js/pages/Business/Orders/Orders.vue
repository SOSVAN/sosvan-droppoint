<template>

  <div class="modern-orders-page">
    <div class="page-container">
    <!-- Header Section -->
      <div class="modern-page-header">

      <div class="modern-header-content">
        <div class="modern-title-section">
          <h1 class="modern-page-title">{{ $t('business_orders') }}</h1>
          <p class="modern-page-subtitle">{{ $t('manage_your_business_shipments') }}</p>
        </div>
        <div class="modern-header-actions">
          <button
            type="button"
            @click="refreshOrders"
            :disabled="isLoading"
            class="refresh-btn"
          >
            <i v-if="isLoading" class="fas fa-spinner fa-spin"></i>
            <i v-else class="fas fa-sync-alt"></i>
            {{ $t('refresh') }}
          </button>
          <button
            type="button"
            @click="navigateToCreateOrder"
            class="create-btn primary"
          >
            <i class="fas fa-plus"></i>
            {{ $t('create_new_order') }}
          </button>
        </div>
      </div>
    </div>

    <!-- Filters Section -->
    <div class="modern-filters-section">
      <div class="modern-filters-card">
        <div class="modern-filters-content">
          <div class="modern-filters-row">
            <!-- Status Filter -->
            <div class="filter-group">
              <label class="filter-label">{{ $t('status') }}</label>
              <select v-model="filters.status" @change="applyFilters" class="filter-select">
                <option value="">{{ $t('all_statuses') }}</option>
                <option value="PENDING">{{ $t('business_status_pending') }}</option>
                <option value="READY">{{ $t('business_status_ready') }}</option>
                <option value="HIDDEN">{{ $t('business_status_hidden') }}</option>
                <option value="RESERVED">{{ $t('business_status_reserved') }}</option>
                <option value="IN_TRANSIT">{{ $t('business_status_in_transit') }}</option>
                <option value="DELIVERED">{{ $t('business_status_delivered') }}</option>
                <option value="COLLECTED">{{ $t('business_status_collected') }}</option>
              </select>
            </div>

            <!-- Pickup Type Filter -->
            <div class="filter-group">
              <label class="filter-label">{{ $t('pickup_type') }}</label>
              <select v-model="filters.pickupType" @change="applyFilters" class="filter-select">
                <option value="">{{ $t('all_pickup_types') }}</option>
                <option value="drop_point">{{ $t('drop_point') }}</option>
                <option value="office">{{ $t('office') }}</option>
              </select>
            </div>

            <!-- Date Range Filter -->
            <div class="filter-group">
              <label class="filter-label">{{ $t('date_range') }}</label>
              <div class="date-range-inputs">
                <input
                  v-model="filters.dateFrom"
                  type="date"
                  class="date-input"
                  @change="applyFilters"
                />
                <span class="date-separator">-</span>
                <input
                  v-model="filters.dateTo"
                  type="date"
                  class="date-input"
                  @change="applyFilters"
                />
              </div>
            </div>

            <!-- Clear Filters -->
            <div class="filter-group clear-filters-group">
              <button
                type="button"
                @click="clearFilters"
                class="clear-btn"
                :disabled="!hasActiveFilters"
              >
                <i class="fas fa-times"></i>
                {{ $t('clear_filters') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Orders List Section -->
    <div class="modern-orders-section">
      <div class="modern-orders-card">
          <!-- Loading State -->
          <div v-if="isLoading" class="loading-state">
            <div class="loading-spinner">
              <i class="fas fa-spinner fa-spin"></i>
            </div>
            <p>{{ $t('loading_orders') }}</p>
          </div>

          <!-- Empty State -->
          <div v-else-if="orders.length === 0" class="empty-state">
            <div class="empty-icon">
              <i class="fas fa-box-open"></i>
            </div>
            <h3>{{ $t('no_orders_found') }}</h3>
            <p>{{ $t('no_orders_description') }}</p>
            <button
              type="button"
              @click="navigateToCreateOrder"
              class="create-first-btn"
            >
              <i class="fas fa-plus"></i>
              {{ $t('create_first_order') }}
            </button>
          </div>

          <!-- Orders List -->
          <div v-else class="orders-list">
            <div class="orders-header">
              <div class="orders-count">
                <span class="count-text">{{ $t('showing') }} {{ meta.from }}-{{ meta.to }} {{ $t('of') }} {{ meta.total }} {{ $t('orders') }}</span>
              </div>
            </div>

            <!-- Orders Table -->
            <div class="modern-orders-table">
              <div class="table-header">
                <div class="col-order-ref">{{ $t('shipment_code') }}</div>
                <div class="col-status">{{ $t('status') }}</div>
                <div class="col-route">{{ $t('route') }}</div>
                <div class="col-sender">{{ $t('sender_phone') }}</div>
                <div class="col-recipient">{{ $t('recipient_phone') }}</div>
                <div class="col-created">{{ $t('created') }}</div>
                <div class="col-actions">{{ $t('actions') }}</div>
              </div>
              <div class="table-body">
                <div 
                  v-for="order in orders" 
                  :key="order.id"
                  class="table-row"
                  @click="viewOrderDetails(order)"
                >
                  <div class="col-order-ref">
                    <span class="order-ref">{{ order.shipment_code || order.order_ref }}</span>
                    <span v-if="order.package_info.fragile" class="fragile-badge">
                      <i class="fas fa-exclamation-triangle"></i>
                    </span>
                  </div>
                  <div class="col-status">
                    <span :class="['status-badge', `status-${order.status}`]">
                      {{ getStatusText(order.status) }}
                    </span>
                  </div>
                  <div class="col-route">
                    <div class="route-info">
                      <div class="pickup-location">
                        <i class="fas fa-map-marker-alt pickup-icon"></i>
                        <span>{{ formatFullAddress(order.pickup_info) }}</span>
                      </div>
                      <div class="route-arrow">
                        <i class="fas fa-arrow-right"></i>
                      </div>
                      <div class="delivery-location">
                        <i class="fas fa-flag delivery-icon"></i>
                        <span>{{ formatFullAddress(order.delivery_info) }}</span>
                        <span v-if="isUdropOrder(order)" class="delivery-type-badge">
                          {{ $t('udrop') }}
                        </span>
                        <span v-else-if="order.delivery_type" class="delivery-type-badge">
                          {{ getDeliveryTypeLabel(order.delivery_type, order.delivery_info?.droppoint_type) }}
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-sender">
                    <div class="phone-item"><i class="fas fa-phone"></i><span>{{ order.contact_info.sender_phone }}</span></div>
                  </div>
                  <div class="col-recipient">
                    <div class="phone-item"><i class="fas fa-mobile-alt"></i><span>{{ order.contact_info.recipient_phone }}</span></div>
                  </div>
                  <div class="col-created">
                    <span class="created-date">{{ order.created_at_formatted }}</span>
                  </div>
                  <div class="col-actions">
                    <div class="action-buttons">
                      <button
                        type="button"
                        @click.stop="viewOrderDetails(order)"
                        class="action-btn view-btn"
                        :title="$t('view_details')"
                      >
                        <i class="fas fa-eye"></i>
                      </button>
                      <button
                        type="button"
                        v-if="order.status === 'READY'"
                        @click.stop="openAdvertisementVisibilityModal(order)"
                        class="action-btn hide-ad-btn"
                        :title="$t('hide_advertisement')"
                        :disabled="isTogglingVisibility"
                      >
                        <i class="fas fa-eye-slash"></i>
                      </button>
                      <button
                        type="button"
                        v-if="order.status === 'HIDDEN'"
                        @click.stop="openAdvertisementVisibilityModal(order)"
                        class="action-btn show-ad-btn"
                        :title="$t('show_advertisement')"
                        :disabled="isTogglingVisibility"
                      >
                        <i class="fas fa-bullhorn"></i>
                      </button>
                      <button 
                        type="button"
                        v-if="order.status === 'PENDING'"
                        @click.stop="deleteOrder(order)"
                        class="action-btn delete-btn"
                        :title="$t('delete_order')"
                        :disabled="isDeleting"
                      >
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Mobile Card View -->
            <div class="modern-mobile-orders">
              <div 
                v-for="order in orders" 
                :key="order.id"
                class="modern-mobile-order-card"
                @click="viewOrderDetails(order)"
              >
                <div class="mobile-card-header">
                  <div class="mobile-order-info">
                    <div class="mobile-order-ref">{{ order.shipment_code || order.order_ref }}</div>
                    <div class="mobile-created-date">{{ order.created_at_formatted }}</div>
                  </div>
                  <span :class="['mobile-status-badge', `status-${order.status}`]">
                    {{ getStatusText(order.status) }}
                  </span>
                </div>
                
                <div class="mobile-card-content">
                  <div class="mobile-route-section">
                    <div class="mobile-route-item">
                      <i class="fas fa-circle pickup-dot"></i>
                      <span class="location-text">{{ formatCompactAddress(order.pickup_info) }}</span>
                    </div>
                    <div class="mobile-route-arrow">
                      <i class="fas fa-arrow-down"></i>
                    </div>
                    <div class="mobile-route-item">
                      <i class="fas fa-circle delivery-dot"></i>
                      <span class="location-text">{{ formatCompactAddress(order.delivery_info) }}</span>
                      <span v-if="isUdropOrder(order)" class="mobile-delivery-type">
                        {{ $t('udrop') }}
                      </span>
                      <span v-else-if="order.delivery_type" class="mobile-delivery-type">
                        {{ getDeliveryTypeLabel(order.delivery_type, order.delivery_info?.droppoint_type) }}
                      </span>
                    </div>
                  </div>

                  <!-- Mobile info row - only show fragile badge if present -->
                  <div class="mobile-info-row" v-if="order.package_info.fragile">
                    <div class="mobile-fragile-badge">
                      <i class="fas fa-exclamation-triangle"></i>
                      <span>{{ $t('fragile') }}</span>
                    </div>
                  </div>
                </div>

                <div class="mobile-card-actions">
                    <button
                    type="button"
                      @click.stop="viewOrderDetails(order)"
                    class="mobile-action-btn primary"
                    >
                      <i class="fas fa-eye"></i>
                   
                    </button>
                    <button
                      type="button"
                      v-if="order.status === 'READY'"
                      @click.stop="openAdvertisementVisibilityModal(order)"
                      class="mobile-action-btn warning"
                      :disabled="isTogglingVisibility"
                      :title="$t('hide_advertisement')"
                    >
                      <i class="fas fa-eye-slash"></i>
                    </button>
                    <button
                      type="button"
                      v-if="order.status === 'HIDDEN'"
                      @click.stop="openAdvertisementVisibilityModal(order)"
                      class="mobile-action-btn success"
                      :disabled="isTogglingVisibility"
                      :title="$t('show_advertisement')"
                    >
                      <i class="fas fa-bullhorn"></i>
                    </button>
                    <button 
                    type="button"
                      v-if="order.status === 'PENDING'"
                      @click.stop="deleteOrder(order)"
                    class="mobile-action-btn danger"
                      :disabled="isDeleting"
                    >
                      <i class="fas fa-trash"></i>
                    </button>
                </div>
              </div>
            </div>

            <!-- Pagination -->
            <div v-if="meta.last_page > 1" class="pagination-section">
              <PaginationComponent
                :currentPage="currentPage"
                :totalPages="meta.last_page"
                :totalItems="meta.total"
                @pageChanged="handlePageChange"
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Order Details Modal -->
    <Modal 
      v-if="selectedOrder" 
      @close="closeOrderDetails" 
      :modalTitle="`${$t('order_details')} - ${selectedOrder.shipment_code || selectedOrder.order_ref || selectedOrder.id}`"
      :headerWithBorder="true"
      :modalWidth="'95vw'"
      :modalHeight="'95vh'"
      class="order-details-modal"
    >
      <template v-slot:body>
        <div class="modal-body">
          <div class="details-grid">
            <!-- Status and Basic Info -->
            <div class="detail-section">
              <h3>{{ $t('order_information') }}</h3>
              <div class="detail-item">
                <label>{{ $t('status') }}:</label>
                <span :class="['status-badge', `status-${selectedOrder.status}`]">
                  {{ getStatusText(selectedOrder.status) }}
                </span>
              </div>
              <div class="detail-item">
                <label>{{ $t('created_at') }}:</label>
                <span>{{ selectedOrder.created_at_formatted }}</span>
              </div>
              <div class="detail-item">
                <label>{{ $t('delivery_type') }}:</label>
                <span>{{ getDeliveryTypeLabel(selectedOrder.delivery_type, selectedOrder.delivery_info?.droppoint_type) }}</span>
              </div>
              <div class="detail-item">
                <label>{{ $t('shipment_code') }}:</label>
                <span>{{ selectedOrder.shipment_code || selectedOrder.order_ref }}</span>
              </div>
              <div class="detail-item">
                <label>{{ $t('order_price') }}:</label>
                <span class="price-value">€{{ Number(selectedOrder.price).toFixed(2) }}</span>
              </div>
            </div>

            <!-- Route Information -->
            <div class="detail-section">
              <h3>{{ $t('route_information') }}</h3>
              <div class="route-details">
                <div class="pickup-details">
                  <h4>{{ $t('pickup_location') }}</h4>
                  <div class="location-info">
                    <div v-if="selectedOrder.pickup_info.drop_point">
                      <i class="fas fa-building"></i>
                      <span>{{ formatFullAddress(selectedOrder.pickup_info) }}</span>
                    </div>
                    <div v-else-if="selectedOrder.pickup_info.address">
                      <i class="fas fa-map-marker-alt"></i>
                      <span>{{ formatFullAddress(selectedOrder.pickup_info) }}</span>
                    </div>
                    <div v-else-if="selectedOrder.pickup_info.city">
                      <i class="fas fa-city"></i>
                      <span>{{ selectedOrder.pickup_info.city }}</span>
                    </div>
                  </div>
                </div>
                
                <div class="delivery-details">
                  <h4>{{ $t('delivery_location') }}</h4>
                  <div class="location-info">
                    <div v-if="selectedOrder.delivery_info.drop_point">
                      <i class="fas fa-building"></i>
                      <span>{{ formatFullAddress(selectedOrder.delivery_info) }}</span>
                    </div>
                    <div v-else-if="selectedOrder.delivery_info.address">
                      <i class="fas fa-map-marker-alt"></i>
                      <span>{{ formatFullAddress(selectedOrder.delivery_info) }}</span>
                    </div>
                    <div v-else-if="selectedOrder.delivery_info.city">
                      <i class="fas fa-city"></i>
                      <span>{{ selectedOrder.delivery_info.city }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Contact Information -->
            <div class="detail-section">
              <h3>{{ $t('contact_information') }}</h3>
              <div class="contact-details">
                <div class="contact-item">
                  <label>{{ $t('sender_phone') }}:</label>
                  <span>{{ selectedOrder.contact_info.sender_phone }}</span>
                </div>
                <div class="contact-item">
                  <label>{{ $t('recipient_phone') }}:</label>
                  <span>{{ selectedOrder.contact_info.recipient_phone }}</span>
                </div>
              </div>
            </div>

            <!-- Package Information -->
            <div class="detail-section">
              <h3>{{ $t('package_information') }}</h3>
              <div class="package-details">
                <!-- Show weight only for non-udrop orders -->
                <div v-if="selectedOrder.package_info.weight && selectedOrder.package_info.weight > 0 && !isUdropOrder(selectedOrder)" class="package-item">
                  <label>{{ $t('weight') }}:</label>
                  <span>{{ Number(selectedOrder.package_info.weight) }}kg</span>
                </div>
                <!-- Show udrop size for udrop orders -->
                  <div v-if="isUdropOrder(selectedOrder)" class="package-item">
                    <label>{{ $t('package_size') }}:</label>
                    <span>{{ getUdropSizeLabel(selectedOrder.package_info.udrop_size, selectedOrder.package_info.udrop_info) }}</span>
                  </div>
                <!-- Show dimensions if available -->
                <div v-if="selectedOrder.package_info.length || selectedOrder.package_info.width || selectedOrder.package_info.height" class="package-item">
                  <label>{{ $t('shipment_dimensions') }}:</label>
                  <span>
                    {{ selectedOrder.package_info.length || 0 }} x 
                    {{ selectedOrder.package_info.width || 0 }} x 
                    {{ selectedOrder.package_info.height || 0 }} cm
                  </span>
                </div>
                <div v-if="selectedOrder.package_info.price" class="package-item">
                  <label>{{ $t('item_value') }}:</label>
                  <span>€{{ selectedOrder.package_info.price }}</span>
                </div>
                <div v-if="selectedOrder.package_info.description" class="package-item">
                  <label>{{ $t('description') }}:</label>
                  <span>{{ selectedOrder.package_info.description }}</span>
                </div>
                <div v-if="selectedOrder.package_info.fragile" class="package-item">
                  <label>{{ $t('fragile') }}:</label>
                  <span class="fragile-indicator">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ $t('yes') }}
                  </span>
                </div>
              </div>
            </div>
      

            <!-- Codes -->
            <div v-if="selectedOrder.codes.sender_code" class="detail-section">
              <h3>{{ $t('tracking_codes') }}</h3>
              <div class="codes-details">
                <div v-if="selectedOrder.codes.sender_code" class="code-item">
                  <label>{{ $t('sender_code') }}:</label>
                  <div class="code-display">
                    <span class="code-value">{{ selectedOrder.codes.sender_code }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </template>
    </Modal>

    <!-- Advertisement Visibility Confirmation Modal -->
    <Modal
      v-if="isVisibilityModalOpen && selectedOrderForVisibility"
      @close="cancelAdvertisementVisibilityToggle"
      :modalTitle="advertisementVisibilityModalTitle"
      :headerWithBorder="true"
      :modalWidth="'500px'"
      :modalHeight="'auto'"
      class="visibility-confirmation-modal"
    >
      <template v-slot:body>
        <div class="visibility-modal-body">
          <div class="warning-icon">
            <i :class="selectedOrderForVisibility.status === 'HIDDEN' ? 'fas fa-bullhorn' : 'fas fa-eye-slash'"></i>
          </div>
          <div class="warning-message">
            <h3>{{ advertisementVisibilityModalTitle }}</h3>
            <p>{{ advertisementVisibilityWarning }}</p>
            <div class="order-info">
              <strong>{{ $t('order_ref') }}:</strong> {{ selectedOrderForVisibility.shipment_code || selectedOrderForVisibility.order_ref }}
            </div>
          </div>
          <div class="modal-actions">
            <button
              type="button"
              @click="cancelAdvertisementVisibilityToggle"
              class="cancel-btn"
              :disabled="isTogglingVisibility"
            >
              {{ $t('cancel') }}
            </button>
            <button
              type="button"
              @click="confirmAdvertisementVisibilityToggle"
              class="confirm-visibility-btn"
              :class="{ show: selectedOrderForVisibility.status === 'HIDDEN' }"
              :disabled="isTogglingVisibility"
            >
              <i v-if="isTogglingVisibility" class="fas fa-spinner fa-spin"></i>
              <i v-else :class="selectedOrderForVisibility.status === 'HIDDEN' ? 'fas fa-bullhorn' : 'fas fa-eye-slash'"></i>
              {{ advertisementVisibilityConfirmText }}
            </button>
          </div>
        </div>
      </template>
    </Modal>

    <!-- Delete Confirmation Modal -->
    <Modal 
      v-if="isDeleteModalOpen && selectedOrderForDeletion" 
      @close="cancelDelete" 
      :modalTitle="$t('confirm_delete_order')"
      :headerWithBorder="true"
      :modalWidth="'500px'"
      :modalHeight="'auto'"
      class="delete-confirmation-modal"
    >
      <template v-slot:body>
        <div class="delete-modal-body">
          <div class="warning-icon">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div class="warning-message">
            <h3>{{ $t('confirm_delete_order') }}</h3>
            <p>{{ $t('delete_order_warning') }}</p>
            <div class="order-info">
              <strong>{{ $t('order_ref') }}:</strong> {{ selectedOrderForDeletion.shipment_code || selectedOrderForDeletion.order_ref }}
            </div>
          </div>
          <div class="modal-actions">
            <button
              type="button"
              @click="cancelDelete"
              class="cancel-btn"
              :disabled="isDeleting"
            >
              {{ $t('cancel') }}
            </button>
            <button
              type="button"
              @click="confirmDelete"
              class="confirm-delete-btn"
              :disabled="isDeleting"
            >
              <i v-if="isDeleting" class="fas fa-spinner fa-spin"></i>
              <i v-else class="fas fa-trash"></i>
              {{ $t('delete') }}
            </button>
          </div>
        </div>
      </template>
    </Modal>
  </div>
</template>

<script setup lang="ts">

import { ref, reactive, onMounted, computed } from 'vue'
import { useRoute } from 'vue-router'
import { useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'

import businessDashboardService, { BusinessOrder } from '../../../services/businessDashboardService'
import Modal from '../../../components/modal/Modal.vue'
import PaginationComponent from '../../../components/paginationComponent/PaginationComponent.vue'

const { t } = useI18n()

const router = useRouter()

// Reactive data
const orders = ref<BusinessOrder[]>([])
const selectedOrder = ref<BusinessOrder | null>(null)
const selectedOrderForDeletion = ref<BusinessOrder | null>(null)
const selectedOrderForVisibility = ref<BusinessOrder | null>(null)
const isLoading = ref(false)
const isDeleting = ref(false)
const isTogglingVisibility = ref(false)
const isDeleteModalOpen = ref(false)
const isVisibilityModalOpen = ref(false)
const currentPage = ref(1)
const meta = ref({
  current_page: 1,
  last_page: 1,
  per_page: 10,
  total: 0,
  from: 0,
  to: 0
})

const filters = reactive({
  status: '',
  dateFrom: '',
  dateTo: '',
  pickupType: ''
})

// Computed properties
const hasActiveFilters = computed(() => {
  return filters.status || filters.dateFrom || filters.dateTo || filters.pickupType
})

const advertisementVisibilityModalTitle = computed(() => {
  return selectedOrderForVisibility.value?.status === 'HIDDEN'
    ? t('show_advertisement')
    : t('hide_advertisement')
})

const advertisementVisibilityWarning = computed(() => {
  return selectedOrderForVisibility.value?.status === 'HIDDEN'
    ? t('show_advertisement_warning')
    : t('hide_advertisement_warning')
})

const advertisementVisibilityConfirmText = computed(() => {
  return selectedOrderForVisibility.value?.status === 'HIDDEN'
    ? t('show_advertisement_confirm')
    : t('hide_advertisement_confirm')
})

// Methods
const loadOrders = async () => {
  try {
    isLoading.value = true
    const response = await businessDashboardService.getOrdersList(currentPage.value, filters)
    orders.value = response.data
    meta.value = response.meta
  } catch (error) {
    console.error('Failed to load orders:', error)
    // Handle error - show notification
  } finally {
    isLoading.value = false
  }
}

const applyFilters = () => {
  currentPage.value = 1
  loadOrders()
}


const clearFilters = () => {
  filters.status = ''
  filters.dateFrom = ''
  filters.dateTo = ''
  filters.pickupType = ''
  applyFilters()
}

const handlePageChange = (page: number) => {
  currentPage.value = page
  loadOrders()
}

const viewOrderDetails = (order: BusinessOrder) => {
  selectedOrder.value = order
}

const closeOrderDetails = () => {
  selectedOrder.value = null
}

const refreshOrders = () => {
  loadOrders()
}

const navigateToCreateOrder = () => {
  router.push('/business-create-order')
}

const getStatusText = (status: string) => {
  const statusMap = {
    PENDING: t('business_status_pending'),
    READY: t('business_status_ready'),
    HIDDEN: t('business_status_hidden'),
    RESERVED: t('business_status_reserved'),
    IN_TRANSIT: t('business_status_in_transit'),
    DELIVERED: t('business_status_delivered'),
    COLLECTED: t('business_status_collected')
  }
  return statusMap[status as keyof typeof statusMap] || status
}

const formatFullAddress = (location: any): string => {
  const parts: string[] = []
  
  // For drop points, show full address (without drop_point_code)
  if (location.drop_point) {
    // Add drop point address if exists
    if (location.drop_point_address) {
      parts.push(location.drop_point_address)
    }
    
    // Add drop point zip code if exists
    if (location.drop_point_zip_code) {
      parts.push(location.drop_point_zip_code)
    }
    
    // Add drop point city if exists
    if (location.drop_point_city) {
      parts.push(location.drop_point_city)
    }
  } else {
    // For regular addresses, show address components
    if (location.address) {
      parts.push(location.address)
    }

    if (location.apartment) {
      parts.push(`Butas ${location.apartment}`)
    }
  
    // Add zip code for address if exists
    if (location.zip_code) {
      parts.push(location.zip_code)
    }
    
    if (location.city) {
      parts.push(location.city)
    }
  }
  
  return parts.join(', ') || t('not_specified')
}

const getUdropSizeLabel = (udropSizeId: string | number, udropInfo?: any): string => {
  // Use backend udrop info if available - same as DriverOrderResource
  if (udropInfo && udropInfo.label) {
    return `${udropInfo.label} (${udropInfo.dimensions || udropInfo.description})`
  }
  
  // If udropSizeId is already a label (XS, S, M, L, XL), show it directly
  if (typeof udropSizeId === 'string' && ['XS', 'S', 'M', 'L', 'XL'].includes(udropSizeId)) {
    return udropSizeId
  }
  
  // If no backend info, just show the size ID
  return `Size ${udropSizeId}`
}

const getDeliveryTypeLabel = (deliveryType: string, droppointType?: string): string => {
  const typeLabels: { [key: string]: string } = {
    'drop_point': t('drop_point'),
    'address': t('address'),
    'udrop': t('udrop')
  }
  
  // If droppoint_type is 'udrop', show udrop
  if (droppointType === 'udrop') {
    return typeLabels['udrop']
  }
  
  // Otherwise use delivery_type
  return typeLabels[deliveryType] || deliveryType
}

const isUdropOrder = (order: any): boolean => {
  // Check if this is an udrop order based on droppoint_type
  return order.delivery_info?.droppoint_type === 'udrop' || 
         order.package_info?.udrop_size !== null
}

const formatCompactAddress = (location: any): string => {
  // For mobile, show only the most important part (drop point or city)
  if (location.drop_point) {
    return location.drop_point
  }
  
  if (location.city) {
    return location.city
  }
  
  if (location.address) {
    // Truncate long addresses for mobile
    return location.address.length > 20 ? location.address.substring(0, 20) + '...' : location.address
  }
  
  return t('not_specified')
}


const deleteOrder = async (order: BusinessOrder) => {
  selectedOrderForDeletion.value = order
  isDeleteModalOpen.value = true
}

const openAdvertisementVisibilityModal = async (order: BusinessOrder) => {
  selectedOrderForVisibility.value = order
  isVisibilityModalOpen.value = true
}

const confirmAdvertisementVisibilityToggle = async () => {
  if (!selectedOrderForVisibility.value) return

  const order = selectedOrderForVisibility.value

  try {
    isTogglingVisibility.value = true

    if (order.status === 'HIDDEN') {
      await businessDashboardService.showOrderAdvertisement(order.id)
    } else {
      await businessDashboardService.hideOrderAdvertisement(order.id)
    }

    isVisibilityModalOpen.value = false
    selectedOrderForVisibility.value = null
    await loadOrders()
  } catch (error) {
    console.error('Failed to change advertisement visibility:', error)
  } finally {
    isTogglingVisibility.value = false
  }
}

const cancelAdvertisementVisibilityToggle = () => {
  isVisibilityModalOpen.value = false
  selectedOrderForVisibility.value = null
}

const confirmDelete = async () => {
  if (!selectedOrderForDeletion.value) return

  try {
    isDeleting.value = true
    await businessDashboardService.deleteOrder(selectedOrderForDeletion.value.id)
    
    // Remove order from local list
    const index = orders.value.findIndex(o => o.id === selectedOrderForDeletion.value!.id)
    if (index > -1) {
      orders.value.splice(index, 1)
    }
    
    // Close modal and reset
    isDeleteModalOpen.value = false
    selectedOrderForDeletion.value = null
    
    // Show success notification
    console.log('Order deleted successfully')
  } catch (error) {
    console.error('Failed to delete order:', error)
    // Show error notification
  } finally {
    isDeleting.value = false
  }
}

const cancelDelete = () => {
  isDeleteModalOpen.value = false
  selectedOrderForDeletion.value = null
}

// Lifecycle
onMounted(() => {
  // Check for query parameters and apply filters
  const route = useRoute()
  if (route.query.status) {
    filters.status = route.query.status as string
  }
  if (route.query.dateFrom) {
    filters.dateFrom = route.query.dateFrom as string
  }
  if (route.query.dateTo) {
    filters.dateTo = route.query.dateTo as string
  }
  if (route.query.pickupType) {
    filters.pickupType = route.query.pickupType as string
  }
  
  loadOrders()
})
</script>

<style scoped>
/* Theme tokens (scoped to this page) */
.modern-orders-page {
  --color-red: #e11d2e;
  --color-red-600: #dc2626;
  --color-red-700: #b91c1c;
  --color-white: #ffffff;
  --color-black: #111827;
  --color-gray-50: #f9fafb;
  --color-gray-100: #f3f4f6;
  --color-gray-200: #e5e7eb;
  --color-gray-300: #d1d5db;
  --color-gray-400: #9ca3af;
  --color-gray-500: #6b7280;
  --color-gray-600: #4b5563;
  --color-gray-700: #374151;
  /* Flattened look */
  --radius: 0px;
  --radius-sm: 0px;
  --shadow: none;
  --shadow-sm: none;
  background: var(--color-gray-50);
  min-height: 100vh;
}

/* Page container */
.page-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1rem;
}

/* Page header */
.modern-page-header {
  background: var(--color-white);
  border-bottom: 1px solid var(--color-gray-200);
}

.modern-header-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 1rem 0.5rem;
}

.modern-title-section .modern-page-title {
  color: var(--color-black);
  font-weight: 700;
  letter-spacing: -0.01em;
}

.modern-title-section .modern-page-subtitle {
  margin-top: 0.25rem;
  color: var(--color-gray-600);
}

.modern-header-actions {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}


/* Header buttons */
.modern-header-actions button {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.625rem 1rem;
  font-size: 0.875rem;
  font-weight: 600;
  border-radius: var(--radius-sm);
  transition: all 0.2s ease;
  cursor: pointer;
  border: 1px solid transparent;
  min-height: 40px;
}

.refresh-btn {
  background: var(--color-white);
  color: var(--color-gray-700);
  border-color: var(--color-gray-300);
}

.refresh-btn:hover:not(:disabled) {
  border-color: var(--color-gray-400);
  background: var(--color-gray-50);
}

.refresh-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.create-btn.primary {
  background: var(--color-red);
  color: var(--color-white);
  border-color: var(--color-red);
}

.create-btn.primary:hover {
  background: var(--color-red-700);
  border-color: var(--color-red-700);
}

.clear-btn {
  background: linear-gradient(135deg, var(--color-white) 0%, var(--color-gray-50) 100%);
  color: var(--color-gray-700);
  border: 1px solid var(--color-gray-300);
  min-height: 40px;
  padding: 0.625rem 1rem;
  border-radius: var(--radius-sm);
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
  font-weight: 600;
  transition: all 0.2s ease;
  cursor: pointer;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
  position: relative;
  overflow: hidden;
}

.clear-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
  transition: left 0.6s ease;
}

.clear-btn:hover:not(:disabled) {
  border-color: var(--color-gray-400);
  background: linear-gradient(135deg, var(--color-gray-50) 0%, var(--color-gray-100) 100%);
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  transform: translateY(-1px);
  color: var(--color-gray-800);
}

.clear-btn:hover:not(:disabled)::before {
  left: 100%;
}

.clear-btn:active:not(:disabled) {
  transform: translateY(0);
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.clear-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  background: var(--color-gray-100);
  color: var(--color-gray-400);
  border-color: var(--color-gray-200);
  box-shadow: none;
  transform: none;
}

.clear-btn:disabled::before {
  display: none;
}

.clear-btn i {
  transition: transform 0.2s ease;
}

.clear-btn:hover:not(:disabled) i {
  transform: rotate(90deg);
}

.create-first-btn {
  background: var(--color-red);
  color: var(--color-white);
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: var(--radius-sm);
  font-size: 0.875rem;
  font-weight: 600;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.2s ease;
  cursor: pointer;
}

.create-first-btn:hover {
  background: var(--color-red-700);
}

/* Filters */
.modern-filters-section { margin-top: 1rem; }
.modern-filters-card { border-radius: var(--radius); background: var(--color-white); box-shadow: var(--shadow-sm); border: 1px solid var(--color-gray-200); }
.modern-filters-content { padding: 1rem; }
.modern-filters-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
.filter-group { display: flex; flex-direction: column; gap: 0.5rem; }
.filter-label { font-size: 0.875rem; color: var(--color-gray-700); font-weight: 600; }
.clear-filters-group { display: flex; justify-content: flex-end; align-items: flex-end; }

.filter-select, .date-input {
  width: 100%;
  height: 40px;
  padding: 0 0.875rem;
  border: 1px solid var(--color-gray-300);
  border-radius: var(--radius-sm);
  background: var(--color-white);
  color: var(--color-black);
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.filter-select:focus, .date-input:focus {
  outline: none;
  border-color: var(--color-gray-500);
  box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.08);
}
.date-range-inputs { display: flex; align-items: center; gap: 0.5rem; }
.date-separator { color: var(--color-gray-400); }


/* Orders card */
.modern-orders-card { border-radius: var(--radius); background: var(--color-white); box-shadow: var(--shadow); border: 1px solid var(--color-gray-200); }
.loading-state { display: grid; place-items: center; gap: 0.75rem; color: var(--color-gray-600); padding: 2.5rem 1rem; }
.empty-state { text-align: center; color: var(--color-gray-600); padding: 3rem 1rem; }
.empty-state .empty-icon { font-size: 2rem; color: var(--color-gray-300); margin-bottom: 0.5rem; }

/* Table layout (desktop) - Improved Padding */
.modern-orders-table { 
  width: 100%; 
  border: 1px solid var(--color-gray-200); 
  border-radius: var(--radius); 
  overflow: hidden; 
  box-shadow: var(--shadow-sm);
}

.modern-orders-table .table-header {
  display: grid;
  grid-template-columns: 1.15fr 1fr 2.1fr 1.15fr 1.15fr 0.95fr 1fr;
  gap: 1.25rem;
  align-items: center;
  padding: 1rem 1.5rem;
  background: linear-gradient(135deg, var(--color-gray-50) 0%, #fafafa 100%);
  color: var(--color-gray-700);
  font-weight: 700;
  font-size: 0.875rem;
  border-bottom: 1px solid var(--color-gray-200);
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.modern-orders-table .table-body { 
  display: flex; 
  flex-direction: column; 
}

.modern-orders-table .table-row {
  display: grid;
  grid-template-columns: 1.15fr 1fr 2.1fr 1.15fr 1.15fr 0.95fr 1fr;
  gap: 1.25rem;
  align-items: center;
  padding: 1.25rem 1.5rem;
  background: var(--color-white);
  border-bottom: 1px solid var(--color-gray-100);
  cursor: pointer;
  transition: all 0.2s ease;
}

.modern-orders-table .table-row:hover { background: #fff7f7; }

.modern-orders-table .table-row:last-child {
  border-bottom: none;
}

.orders-header {
  padding: 1rem 1.5rem;
  background: var(--color-white);
  border-bottom: 1px solid var(--color-gray-100);
}

.orders-count .count-text { 
  color: var(--color-gray-600); 
  font-weight: 500;
  font-size: 0.875rem;
}

.order-ref { font-weight: 600; color: var(--color-black); }
.fragile-badge { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 999px; background: #fff3f3; color: var(--color-red); margin-left: 6px; }
.route-info { display: flex; align-items: center; gap: 0.5rem; color: var(--color-gray-700); }
.route-info .pickup-icon { color: var(--color-red); }
.route-info .delivery-icon { color: var(--color-gray-600); }
.route-arrow { color: var(--color-gray-400); }

.delivery-type-badge {
  display: inline-block;
  background: var(--color-gray-100);
  color: var(--color-gray-700);
  font-size: 0.75rem;
  font-weight: 600;
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  margin-left: 0.5rem;
  text-transform: uppercase;
  letter-spacing: 0.025em;
}

.mobile-delivery-type {
  display: inline-block;
  background: var(--color-gray-100);
  color: var(--color-gray-700);
  font-size: 0.7rem;
  font-weight: 600;
  padding: 0.2rem 0.4rem;
  border-radius: 4px;
  margin-left: 0.5rem;
  text-transform: uppercase;
  letter-spacing: 0.025em;
}
.phone-item { display: inline-flex; align-items: center; gap: 0.5rem; color: var(--color-gray-700); }
.created-date { color: var(--color-gray-600); }

/* Status badges */
.status-badge {
  display: inline-flex;
  align-items: center;
  height: 26px;
  padding: 0 14px;
  font-size: 12px;
  font-weight: 700;
  border-radius: 999px;
  letter-spacing: 0.02em;
  min-width: fit-content;
  white-space: nowrap;
}
.status-PENDING { background: var(--color-gray-100); color: var(--color-gray-700); }
.status-READY { background: #fef3c7; color: #92400e; }
.status-RESERVED { background: #eef2ff; color: #3730a3; }
.status-IN_TRANSIT { background: #fff7ed; color: #9a3412; }
.status-DELIVERED { background: #ecfdf5; color: #065f46; }
.status-COLLECTED { background: #f0f9ff; color: #0c4a6e; }
.status-HIDDEN { background: #f3f4f6; color: #4b5563; border: 1px solid #d1d5db; }

/* Row actions */
.action-buttons { display: inline-flex; align-items: center; gap: 0.5rem; }
.action-btn { width: 34px; height: 34px; display: inline-grid; place-items: center; border-radius: 8px; border: 1px solid var(--color-gray-300); background: var(--color-white); color: var(--color-gray-700); transition: border-color 0.15s ease, transform 0.05s ease; }
.action-btn:active { transform: scale(0.98); }
.view-btn:hover { border-color: var(--color-gray-400); }
.hide-ad-btn { border-color: #fecaca; color: var(--color-red-600); }
.hide-ad-btn:hover { border-color: var(--color-red-600); }
.show-ad-btn { border-color: #bbf7d0; color: #047857; }
.show-ad-btn:hover { border-color: #047857; }
.delete-btn { border-color: #fecaca; color: var(--color-red-600); }
.delete-btn:hover { border-color: var(--color-red-600); }

/* Mobile cards - Ultra Professional Design */
.modern-mobile-orders { 
  display: none; 
}

.modern-mobile-order-card {
  background: var(--color-white);
  border: 1px solid var(--color-gray-200);
  border-radius: var(--radius);
  box-shadow: var(--shadow-sm);
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  cursor: pointer;
  transition: background 0.2s ease, border-color 0.2s ease;
  position: relative;
  overflow: hidden;
}

.modern-mobile-order-card:hover { border-color: var(--color-gray-300); }

.modern-mobile-order-card:active {
  transform: scale(0.98);
}

/* Mobile Card Header - Clean & Simple */
.mobile-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid var(--color-gray-100);
}

.mobile-order-info {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  flex: 1;
}

.mobile-order-ref {
  font-weight: 700;
  font-size: 0.95rem;
  color: var(--color-black);
  line-height: 1.2;
}

.mobile-created-date {
  font-size: 0.75rem;
  color: var(--color-gray-500);
  font-weight: 500;
}

.mobile-status-badge {
  display: inline-flex;
  align-items: center;
  height: 22px;
  padding: 0 12px;
  font-size: 10px;
  font-weight: 600;
  border-radius: 999px;
  letter-spacing: 0.05em;
  flex-shrink: 0;
  min-width: fit-content;
  white-space: nowrap;
}

/* Mobile Card Content - Clean & Simple */
.mobile-card-content {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.mobile-route-section {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  background: var(--color-gray-50);
  padding: 0.75rem;
  border-radius: var(--radius-sm);
  border: 1px solid var(--color-gray-100);
}

.mobile-route-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.8rem;
  color: var(--color-gray-700);
  padding: 0.25rem 0;
}

.pickup-dot {
  color: var(--color-red);
  font-size: 8px;
  background: rgba(225, 29, 46, 0.1);
  padding: 3px;
  border-radius: 50%;
  width: 16px;
  height: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.delivery-dot {
  color: var(--color-gray-600);
  font-size: 8px;
  background: rgba(107, 114, 128, 0.1);
  padding: 3px;
  border-radius: 50%;
  width: 16px;
  height: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.location-text {
  font-weight: 600;
  line-height: 1.3;
  flex: 1;
}

.mobile-route-arrow {
  display: flex;
  justify-content: flex-start;
  margin: 0.25rem 0;
  padding-left: 10px;
}

.mobile-route-arrow i {
  color: var(--color-gray-400);
  font-size: 14px;
  background: var(--color-white);
  padding: 4px;
  border-radius: 4px;
  border: 1px solid var(--color-gray-200);
}

.mobile-info-row {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem;
  background: var(--color-white);
  border-radius: var(--radius-sm);
  border: 1px solid var(--color-gray-100);
}

.mobile-fragile-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.25rem;
  background: #fff3f3;
  color: var(--color-red);
  border-radius: 999px;
  padding: 0.25rem 0.5rem;
  font-size: 10px;
  font-weight: 600;
  border: 1px solid rgba(225, 29, 46, 0.2);
}

/* Mobile Card Actions - Clean & Simple */
.mobile-card-actions {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin-top: 0.5rem;
  padding-top: 0.75rem;
  border-top: 1px solid var(--color-gray-100);
}

.mobile-action-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 0.75rem;
  font-size: 0.75rem;
  font-weight: 600;
  border-radius: var(--radius-sm);
  transition: all 0.2s ease;
  cursor: pointer;
  border: 1px solid transparent;
  min-height: 32px;
}

.mobile-action-btn.primary {
  background: var(--color-red);
  color: var(--color-white);
  flex: 1;
  border: 1px solid var(--color-red);
}

.mobile-action-btn.primary:hover {
  background: var(--color-red-700);
  border-color: var(--color-red-700);
}

.mobile-action-btn.danger {
  background: #fee2e2;
  color: var(--color-red-600);
  border: 1px solid rgba(225, 29, 46, 0.3);
  width: 32px;
  padding: 0;
  justify-content: center;
}

.mobile-action-btn.danger:hover:not(:disabled) {
  background: #fecaca;
  border-color: var(--color-red-600);
  color: var(--color-red-700);
}

.mobile-action-btn.warning,
.mobile-action-btn.success {
  width: 32px;
  padding: 0;
  justify-content: center;
}

.mobile-action-btn.warning {
  background: #fee2e2;
  color: var(--color-red-600);
  border: 1px solid rgba(225, 29, 46, 0.3);
}

.mobile-action-btn.warning:hover:not(:disabled) {
  background: #fecaca;
  border-color: var(--color-red-600);
}

.mobile-action-btn.success {
  background: #dcfce7;
  color: #047857;
  border: 1px solid #bbf7d0;
}

.mobile-action-btn.success:hover:not(:disabled) {
  background: #bbf7d0;
  border-color: #047857;
}

.mobile-action-btn:active {
  transform: scale(0.98);
}

.mobile-action-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
}

/* Pagination */
.pagination-section { margin-top: 1rem; display: flex; justify-content: center; }

/* Order details modal - Clean Professional Design */
.order-details-modal :deep(.modal-container) {
  border-radius: var(--radius);
  border: 1px solid var(--color-gray-200);
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  background: var(--color-white);
  max-width: 1200px;
  width: 95vw;
  max-height: 95vh;
  margin: 2.5vh auto;
  display: flex;
  flex-direction: column;
}

.order-details-modal :deep(.modal-header) {
  padding: 1rem 1.5rem 0.75rem 1.5rem;
  background: linear-gradient(135deg, #fafafa 0%, #f5f5f5 100%);
  border-bottom: 1px solid var(--color-gray-200);
  border-radius: var(--radius) var(--radius) 0 0;
  flex-shrink: 0;
}

.order-details-modal :deep(.modal-header h2) {
  color: var(--color-black);
  font-weight: 700;
  font-size: 1.125rem;
  margin: 0;
  line-height: 1.4;
}

.order-details-modal :deep(.modal-body) {
  padding: 1.5rem;
  background: var(--color-white);
  overflow-y: auto;
  flex: 1;
  min-height: 0;
}

.order-details-modal .modal-body .details-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1rem;
}

.order-details-modal .modal-body .detail-section {
  background: var(--color-white);
  border: 1px solid var(--color-gray-200);
  border-radius: var(--radius);
  padding: 1rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  transition: all 0.2s ease;
}

.order-details-modal .modal-body .detail-section:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  border-color: var(--color-gray-300);
}

.order-details-modal .modal-body .detail-section h3 {
  margin: 0 0 0.75rem 0;
  color: var(--color-black);
  font-weight: 700;
  font-size: 0.95rem;
  padding-bottom: 0.375rem;
  border-bottom: 2px solid var(--color-gray-100);
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.order-details-modal .modal-body .detail-section h3::before {
  content: '';
  width: 4px;
  height: 16px;
  background: var(--color-red);
  border-radius: 2px;
}

.order-details-modal .modal-body .detail-item {
  display: flex;
  align-items: flex-start;
  gap: 0.5rem;
  padding: 0.5rem 0;
  border-bottom: 1px solid var(--color-gray-50);
}

.order-details-modal .modal-body .detail-item:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.order-details-modal .modal-body .detail-item label {
  font-weight: 600;
  color: var(--color-gray-600);
  min-width: 100px;
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.order-details-modal .modal-body .detail-item span {
  color: var(--color-gray-900);
  font-weight: 500;
  flex: 1;
  font-size: 0.875rem;
  line-height: 1.4;
}

.order-details-modal .modal-body .location-info {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  margin-top: 0.25rem;
}

.order-details-modal .modal-body .location-info > div {
  display: flex;
  align-items: center;
  gap: 0.375rem;
  padding: 0.375rem 0.5rem;
  background: var(--color-gray-50);
  border-radius: 4px;
  color: var(--color-gray-700);
  font-size: 0.8rem;
  border: 1px solid var(--color-gray-100);
}

.order-details-modal .modal-body .location-info i {
  color: var(--color-red);
  width: 12px;
  font-size: 0.75rem;
}

.order-details-modal .modal-body .route-details {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.order-details-modal .modal-body .pickup-details,
.order-details-modal .modal-body .delivery-details {
  background: var(--color-gray-50);
  padding: 0.75rem;
  border-radius: var(--radius-sm);
  border-left: 3px solid var(--color-red);
}

.order-details-modal .modal-body .pickup-details h4,
.order-details-modal .modal-body .delivery-details h4 {
  margin: 0 0 0.5rem 0;
  color: var(--color-black);
  font-weight: 700;
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  display: flex;
  align-items: center;
  gap: 0.375rem;
}

.order-details-modal .modal-body .pickup-details h4::before {
  content: '🔺';
  font-size: 0.7rem;
}

.order-details-modal .modal-body .delivery-details h4::before {
  content: '🏁';
  font-size: 0.7rem;
}

.order-details-modal .modal-body .contact-details,
.order-details-modal .modal-body .package-details {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.order-details-modal .modal-body .contact-item,
.order-details-modal .modal-body .package-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 0.75rem;
  background: var(--color-gray-50);
  border-radius: 6px;
  border: 1px solid var(--color-gray-100);
  font-size: 0.85rem;
}

.order-details-modal .modal-body .contact-item label,
.order-details-modal .modal-body .package-item label {
  font-weight: 600;
  color: var(--color-gray-600);
  min-width: 80px;
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.order-details-modal .modal-body .fragile-indicator {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  color: var(--color-red);
  font-weight: 700;
  background: #fff3f3;
  padding: 0.25rem 0.75rem;
  border-radius: 999px;
  font-size: 0.875rem;
}

.order-details-modal .modal-body .codes-details {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.order-details-modal .modal-body .code-item {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  padding: 0.75rem;
  background: var(--color-gray-50);
  border-radius: var(--radius-sm);
  border: 1px solid var(--color-gray-200);
}

.order-details-modal .modal-body .code-item label {
  font-weight: 600;
  color: var(--color-gray-700);
  font-size: 0.8rem;
  margin: 0;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.order-details-modal .modal-body .code-display {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.order-details-modal .modal-body .code-value {
  font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
  background: var(--color-white);
  border: 1px solid var(--color-gray-300);
  border-radius: 4px;
  padding: 0.5rem 0.75rem;
  font-weight: 600;
  color: var(--color-black);
  font-size: 0.8rem;
  flex: 1;
  letter-spacing: 0.5px;
}


/* Delete confirmation modal */
.delete-confirmation-modal :deep(.modal-container) {
  border-radius: var(--radius);
  border: 1px solid var(--color-gray-200);
  box-shadow: var(--shadow);
}
.delete-confirmation-modal .delete-modal-body { display: grid; grid-template-columns: auto 1fr; gap: 0.75rem; align-items: start; padding: 0.25rem 0; }
.delete-confirmation-modal .warning-icon { width: 40px; height: 40px; border-radius: 999px; background: #fff1f2; color: var(--color-red-600); display: grid; place-items: center; }
.delete-confirmation-modal .warning-message h3 { margin-bottom: 0.25rem; color: var(--color-black); }
.delete-confirmation-modal .warning-message p { color: var(--color-gray-700); }
.delete-confirmation-modal .order-info { margin-top: 0.25rem; color: var(--color-gray-700); }
.delete-confirmation-modal .modal-actions { display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem; margin-top: 1rem; }

.delete-confirmation-modal .cancel-btn,
.delete-confirmation-modal .confirm-delete-btn {
  padding: 0.625rem 1rem;
  font-size: 0.875rem;
  font-weight: 600;
  border-radius: var(--radius-sm);
  transition: all 0.2s ease;
  cursor: pointer;
  border: 1px solid transparent;
  min-height: 40px;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.delete-confirmation-modal .cancel-btn {
  background: var(--color-white);
  color: var(--color-gray-700);
  border-color: var(--color-gray-300);
}

.delete-confirmation-modal .cancel-btn:hover:not(:disabled) {
  background: var(--color-gray-50);
  border-color: var(--color-gray-400);
}

.delete-confirmation-modal .confirm-delete-btn {
  background: var(--color-red);
  color: var(--color-white);
  border-color: var(--color-red);
}

.delete-confirmation-modal .confirm-delete-btn:hover:not(:disabled) {
  background: var(--color-red-700);
  border-color: var(--color-red-700);
}

.delete-confirmation-modal .cancel-btn:disabled,
.delete-confirmation-modal .confirm-delete-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Advertisement visibility confirmation modal */
.visibility-confirmation-modal :deep(.modal-container) {
  border-radius: var(--radius);
  border: 1px solid var(--color-gray-200);
  box-shadow: var(--shadow);
}
.visibility-confirmation-modal .visibility-modal-body { display: grid; grid-template-columns: auto 1fr; gap: 0.75rem; align-items: start; padding: 0.25rem 0; }
.visibility-confirmation-modal .warning-icon { width: 40px; height: 40px; border-radius: 999px; background: #fff1f2; color: var(--color-red-600); display: grid; place-items: center; }
.visibility-confirmation-modal .warning-message h3 { margin-bottom: 0.25rem; color: var(--color-black); }
.visibility-confirmation-modal .warning-message p { color: var(--color-gray-700); }
.visibility-confirmation-modal .order-info { margin-top: 0.25rem; color: var(--color-gray-700); }
.visibility-confirmation-modal .modal-actions { display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem; margin-top: 1rem; }

.visibility-confirmation-modal .cancel-btn,
.visibility-confirmation-modal .confirm-visibility-btn {
  padding: 0.625rem 1rem;
  font-size: 0.875rem;
  font-weight: 600;
  border-radius: var(--radius-sm);
  transition: all 0.2s ease;
  cursor: pointer;
  border: 1px solid transparent;
  min-height: 40px;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.visibility-confirmation-modal .cancel-btn {
  background: var(--color-white);
  color: var(--color-gray-700);
  border-color: var(--color-gray-300);
}

.visibility-confirmation-modal .cancel-btn:hover:not(:disabled) {
  background: var(--color-gray-50);
  border-color: var(--color-gray-400);
}

.visibility-confirmation-modal .confirm-visibility-btn {
  background: var(--color-red);
  color: var(--color-white);
  border-color: var(--color-red);
}

.visibility-confirmation-modal .confirm-visibility-btn:hover:not(:disabled) {
  background: var(--color-red-700);
  border-color: var(--color-red-700);
}

.visibility-confirmation-modal .confirm-visibility-btn.show {
  background: #047857;
  border-color: #047857;
}

.visibility-confirmation-modal .confirm-visibility-btn.show:hover:not(:disabled) {
  background: #065f46;
  border-color: #065f46;
}

.visibility-confirmation-modal .cancel-btn:disabled,
.visibility-confirmation-modal .confirm-visibility-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Responsiveness */
@media (max-width: 1280px) {
  .modern-filters-row { grid-template-columns: repeat(2, 1fr); }
  .modern-orders-table .table-header,
  .modern-orders-table .table-row { grid-template-columns: 1.05fr 0.9fr 1.9fr 1.05fr 1.05fr 0.85fr 1fr; }
}

@media (max-width: 1024px) {
  .modern-orders-table { display: none !important; }
  .modern-mobile-orders { display: grid !important; gap: 1rem; }
  
  /* Modal responsive improvements */
  .order-details-modal :deep(.modal-container) {
    width: 98vw;
    max-height: 98vh;
    margin: 1vh auto;
  }
  
  .order-details-modal :deep(.modal-body) {
    padding: 1rem;
  }
  
  .order-details-modal .modal-body .details-grid { 
    grid-template-columns: 1fr; 
    gap: 1rem;
  }
  
  .order-details-modal .modal-body .detail-section {
    padding: 1rem;
    border: 1px solid var(--color-gray-200);
    border-radius: 8px;
    background: var(--color-white);
  }
  
  .order-details-modal .modal-body .detail-section h3 {
    font-size: 1rem;
    margin-bottom: 0.75rem;
    color: var(--color-black);
    font-weight: 700;
    border-bottom: 2px solid var(--color-gray-100);
    padding-bottom: 0.5rem;
  }
  
  .order-details-modal .modal-body .detail-item {
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--color-gray-50);
  }
  
  .order-details-modal .modal-body .detail-item:last-child {
    border-bottom: none;
  }
  
  .order-details-modal .modal-body .detail-item label {
    min-width: 100px;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--color-gray-600);
  }
  
  .order-details-modal .modal-body .detail-item span {
    font-size: 0.85rem;
    color: var(--color-gray-900);
  }
}

@media (max-width: 768px) {
  .page-container {
    padding: 0 0.5rem;
  }
  
  .modern-header-content { 
    flex-direction: column; 
    align-items: flex-start; 
    gap: 0.75rem; 
    padding: 1rem 0.5rem;
  }
  
  .modern-header-actions { 
    width: 100%; 
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 0.5rem;
  }
  
  .modern-filters-row { 
    grid-template-columns: 1fr; 
    gap: 0.75rem;
  }
  
  .modern-filters-content { 
    padding: 0.75rem; 
  }
  
  .modern-orders-section {
    margin-top: 0.75rem;
  }
  
  /* Modal mobile styles - Clean & Simple */
  .order-details-modal :deep(.modal-container) {
    width: 100vw;
    height: 100vh;
    max-height: 100vh;
    margin: 0;
    border-radius: 0;
  }
  
  .order-details-modal :deep(.modal-header) {
    padding: 1rem;
    background: var(--color-white);
    border-bottom: 1px solid var(--color-gray-200);
    border-radius: 0;
  }
  
  .order-details-modal :deep(.modal-header h2) {
    font-size: 1.1rem;
    font-weight: 700;
  }
  
  .order-details-modal :deep(.modal-body) {
    padding: 1rem;
    background: var(--color-gray-50);
    overflow-y: auto;
    flex: 1;
  }
  
  .order-details-modal .modal-body .details-grid {
    gap: 1rem;
    display: flex;
    flex-direction: column;
  }
  
  .order-details-modal .modal-body .detail-section {
    padding: 1rem;
    background: var(--color-white);
    border-radius: 8px;
    border: 1px solid var(--color-gray-200);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  }
  
  .order-details-modal .modal-body .detail-section h3 {
    font-size: 1rem;
    margin-bottom: 0.75rem;
    color: var(--color-black);
    font-weight: 700;
    border-bottom: 2px solid var(--color-red);
    padding-bottom: 0.5rem;
  }
  
  .order-details-modal .modal-body .detail-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--color-gray-100);
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
  }
  
  .order-details-modal .modal-body .detail-item:last-child {
    border-bottom: none;
  }
  
  .order-details-modal .modal-body .detail-item label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--color-gray-600);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin: 0;
  }
  
  .order-details-modal .modal-body .detail-item span {
    font-size: 0.9rem;
    color: var(--color-gray-900);
    font-weight: 500;
  }
  
  .order-details-modal .modal-body .code-value {
    font-size: 0.8rem;
    padding: 0.5rem;
    background: var(--color-gray-50);
    border: 1px solid var(--color-gray-200);
    border-radius: 4px;
    font-family: monospace;
  }
  
  
  .modern-mobile-order-card { 
    padding: 0.875rem;
    margin-bottom: 0.75rem;
    gap: 0.75rem;
  }
  
  .mobile-card-header {
    gap: 0.75rem;
    padding-bottom: 0.625rem;
  }
  
  .mobile-order-ref {
    font-size: 0.95rem;
  }
  
  .mobile-created-date {
    font-size: 0.7rem;
  }
  
  .mobile-route-section {
    padding: 0.75rem;
  }
  
  .mobile-route-item {
    font-size: 0.8rem;
    padding: 0.25rem 0;
  }
  
  .pickup-dot,
  .delivery-dot {
    width: 18px;
    height: 18px;
  }
  
  .mobile-info-row {
    padding: 0.5rem;
  }
  
  .mobile-action-btn {
    font-size: 0.75rem;
    padding: 0.5rem 0.875rem;
    min-height: 34px;
  }
  
  .mobile-action-btn.secondary,
  .mobile-action-btn.danger,
  .mobile-action-btn.warning,
  .mobile-action-btn.success {
    width: 34px;
  }
}

@media (max-width: 480px) {
  .page-container {
    padding: 0 0.25rem;
  }
  
  .modern-header-content {
    padding: 0.75rem 0.25rem;
  }
  
  .modern-filters-content {
    padding: 0.5rem;
  }
  
  .filter-select, .date-input { 
    height: 38px; 
    font-size: 16px; /* Prevent zoom on iOS */
  }
  
  .action-btn { 
    width: 32px; 
    height: 32px; 
  }
  
  /* Keep mobile modal simple and clean */
  .order-details-modal .modal-body .detail-section h3::before {
    display: none;
  }
  
  .order-details-modal .modal-body .location-info {
    margin-top: 0.5rem;
  }
  
  .order-details-modal .modal-body .location-info > div {
    padding: 0.5rem;
    background: var(--color-gray-50);
    border-radius: 4px;
    margin-bottom: 0.25rem;
    font-size: 0.85rem;
  }
  
  .order-details-modal .modal-body .pickup-details,
  .order-details-modal .modal-body .delivery-details {
    background: var(--color-gray-50);
    padding: 0.75rem;
    border-radius: 6px;
    margin-bottom: 0.5rem;
  }
  
  .order-details-modal .modal-body .pickup-details h4,
  .order-details-modal .modal-body .delivery-details h4 {
    font-size: 0.8rem;
    margin-bottom: 0.5rem;
    color: var(--color-black);
    font-weight: 600;
  }
  
  .order-details-modal .modal-body .contact-item,
  .order-details-modal .modal-body .package-item {
    padding: 0.5rem;
    background: var(--color-gray-50);
    border-radius: 4px;
    margin-bottom: 0.25rem;
  }
  
  .order-details-modal .modal-body .contact-item label,
  .order-details-modal .modal-body .package-item label {
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--color-gray-600);
  }
  
  .order-details-modal .modal-body .code-item {
    padding: 0.75rem;
    background: var(--color-gray-50);
    border-radius: 6px;
    margin-bottom: 0.5rem;
  }
  
  .order-details-modal .modal-body .code-item label {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--color-gray-700);
    margin-bottom: 0.25rem;
  }
  
  .order-details-modal .modal-body .code-display {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .order-details-modal .modal-body .code-value {
    font-size: 0.8rem;
    padding: 0.5rem;
    background: var(--color-white);
    border: 1px solid var(--color-gray-200);
    border-radius: 4px;
    font-family: monospace;
  }
  
  
  .modern-mobile-order-card {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    border-radius: 8px;
    gap: 0.625rem;
  }
  
  .mobile-card-header {
    padding-bottom: 0.5rem;
    gap: 0.625rem;
  }
  
  .mobile-order-ref {
    font-size: 0.9rem;
  }
  
  .mobile-created-date {
    font-size: 0.65rem;
  }
  
  .mobile-status-badge {
    height: 20px;
    font-size: 10px;
    padding: 0 10px;
    min-width: fit-content;
    white-space: nowrap;
  }
  
  .mobile-route-section {
    padding: 0.625rem;
  }
  
  .mobile-route-item {
    font-size: 0.75rem;
    padding: 0.125rem 0;
  }
  
  .pickup-dot,
  .delivery-dot {
    width: 16px;
    height: 16px;
    font-size: 8px;
  }
  
  .mobile-info-row {
    padding: 0.375rem;
    gap: 0.75rem;
  }
  
  .mobile-info-item {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
  }
  
  .mobile-fragile-badge {
    font-size: 10px;
    padding: 0.25rem 0.5rem;
  }
  
  .mobile-card-actions {
    gap: 0.625rem;
    padding-top: 0.75rem;
  }
  
  .mobile-action-btn {
    font-size: 0.7rem;
    padding: 0.5rem 0.75rem;
    min-height: 32px;
  }
  
  .mobile-action-btn.secondary,
  .mobile-action-btn.danger,
  .mobile-action-btn.warning,
  .mobile-action-btn.success {
    width: 32px;
  }
}
</style>
