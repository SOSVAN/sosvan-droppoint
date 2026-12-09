<template>
  <div class="business-warehouses-page">
    <!-- Header -->
    <div class="page-header">
      <div class="header-content">
        <button @click="goBack" class="back-button">
          <i class="fas fa-arrow-left"></i>
          {{ $t('go_back') }}
        </button>
        <h1>{{ $t('warehouses') }}</h1>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="loading-container">
      <i class="fas fa-spinner fa-spin loading-icon"></i>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="error-container">
      <div class="error-message">
        <i class="fas fa-exclamation-triangle"></i>
        <p>{{ error }}</p>
        <button @click="loadWarehouses" class="retry-button">
          {{ $t('try_again') }}
        </button>
      </div>
    </div>

    <!-- Warehouses List -->
    <div v-else class="warehouses-container">
      <!-- Empty State -->
      <div v-if="warehouses.length === 0" class="empty-state">
        <div class="empty-icon">
          <i class="fas fa-warehouse"></i>
        </div>
        <h3>{{ $t('no_warehouses_found') }}</h3>
        <p>{{ $t('no_warehouses_description') }}</p>
        <ButtonComponent 
          @click="openAddWarehouseModal"
          :btnTitle="$t('add_warehouse')"
          :btnWidth="'12rem'"
          :btnHeight="'2.5rem'"
          :btnColor="'#dc2626'"
          class="add-warehouse-empty-button"
        />
      </div>

      <!-- Warehouses Table -->
      <div v-else class="warehouses-table-container">
    <div class="table-header">
      <h2>{{ $t('my_warehouses') }} ({{ warehouses.length }}/50)</h2>
      <ButtonComponent 
        @click="openAddWarehouseModal"
        :btnTitle="$t('add_warehouse')"
        :btnWidth="'12rem'"
        :btnHeight="'2.5rem'"
        :btnColor="'#dc2626'"
        class="add-warehouse-button desktop-only"
      />
    </div>
    
    <!-- Mobile Add Button -->
    <div class="mobile-add-button">
      <ButtonComponent 
        @click="openAddWarehouseModal"
        :btnTitle="$t('add_warehouse')"
        :btnWidth="'100%'"
        :btnHeight="'2.5rem'"
        :btnColor="'#dc2626'"
      />
    </div>

        <div class="table-wrapper">
          <table class="warehouses-table">
            <thead>
              <tr>
                <th>{{ $t('address') }}</th>
                <th>{{ $t('city') }}</th>
                <th>{{ $t('zip_code') }}</th>
                <th>{{ $t('actions') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="warehouse in paginatedWarehouses" :key="warehouse.id">
                <td>{{ warehouse.address }}</td>
                <td>{{ warehouse.city }}</td>
                <td>{{ warehouse.zip_code }}</td>
                <td class="actions">
                  <button 
                    @click="deleteWarehouse(warehouse.id)"
                    class="delete-button"
                    :disabled="isDeleting === warehouse.id"
                  >
                    <i v-if="isDeleting === warehouse.id" class="fas fa-spinner fa-spin"></i>
                    <i v-else class="fas fa-trash"></i>
                    {{ $t('delete') }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="totalPages > 1" class="pagination">
          <button 
            @click="currentPage = Math.max(1, currentPage - 1)"
            :disabled="currentPage === 1"
            class="pagination-button"
          >
            <i class="fas fa-chevron-left"></i>
          </button>
          
          <span class="pagination-info">
            {{ $t('page') }} {{ currentPage }} {{ $t('of') }} {{ totalPages }}
          </span>
          
          <button 
            @click="currentPage = Math.min(totalPages, currentPage + 1)"
            :disabled="currentPage === totalPages"
            class="pagination-button"
          >
            <i class="fas fa-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Add Warehouse Modal -->
    <div v-if="isAddModalOpen" class="modal-overlay" @click="closeAddWarehouseModal">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <h3>{{ $t('add_warehouse') }}</h3>
          <button @click="closeAddWarehouseModal" class="close-button">
            <i class="fas fa-times"></i>
          </button>
        </div>
        
        <div class="modal-body">
          <div class="form-group">
            <label>{{ $t('address') }}</label>
            <GoogleAddressInput 
              :placeholder="$t('enter_delivery_address')"
              :initialAddress="newWarehouse.address"
              :initialCity="newWarehouse.city"
              :initialZipCode="newWarehouse.zipCode"
              @updateAddressData="handleAddressData"
            />
          </div>
          
          <div class="input-row">
            <div class="input-group">
              <label class="input-label">{{ $t('city') }}</label>
              <InputComponent 
                ref="cityInput"
                name-input="city"
                data-type="text"
                :placeholder="$t('enter_city')"
                v-model:data="newWarehouse.city"
                @input="updateWarehouseData"
              />
            </div>
            
            <div class="input-group">
              <label class="input-label">{{ $t('zip_code') }}</label>
              <InputComponent 
                name-input="zipCode"
                data-type="text"
                :placeholder="$t('enter_zip_code')"
                v-model:data="newWarehouse.zipCode"
                @input="updateWarehouseData"
              />
            </div>
          </div>
        </div>
        
        <div class="modal-footer">
          <ButtonComponent 
            @click="closeAddWarehouseModal"
            :btnTitle="$t('cancel_button')"
            :btnWidth="'8rem'"
            :btnHeight="'2.5rem'"
            class="cancel-button"
          />
          <ButtonComponent 
            @click="saveWarehouse"
            :btnTitle="$t('save_warehouse')"
            :btnWidth="'10rem'"
            :btnHeight="'2.5rem'"
            :disabled="!canSaveWarehouse || isSaving"
            :isLoading="isSaving"
            class="save-button"
          />
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="isDeleteModalOpen" class="modal-overlay" @click="cancelDeleteWarehouse">
      <div class="modal-content delete-modal" @click.stop>
        <div class="modal-header">
          <h3>{{ $t('confirm_delete') }}</h3>
          <button @click="cancelDeleteWarehouse" class="close-button">
            <i class="fas fa-times"></i>
          </button>
        </div>
        
        <div class="modal-body">
          <div class="delete-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <p>{{ $t('confirm_delete_warehouse') }}</p>
          </div>
        </div>
        
        <div class="modal-footer">
          <button 
            @click="cancelDeleteWarehouse"
            class="cancel-button"
          >
            {{ $t('cancel_button') }}
          </button>
          <button 
            @click="confirmDeleteWarehouse"
            :disabled="isDeleting !== null"
            class="delete-confirm-button"
          >
            {{ isDeleting !== null ? '...' : $t('delete') }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import apiService from '../../../services/apiService'
import GoogleAddressInput from '../../../components/GoogleInput/GoogleAddressInput.vue'
import ButtonComponent from '../../../components/button/ButtonComponent.vue'
import InputComponent from '../../../components/input/InputComponent.vue'

const router = useRouter()
const { t } = useI18n()

// Reactive data
const warehouses = ref<any[]>([])
const isLoading = ref(false)
const error = ref('')
const isDeleting = ref<number | null>(null)
const currentPage = ref(1)
const itemsPerPage = ref(10)

// Modal data
const isAddModalOpen = ref(false)
const isSaving = ref(false)
const isDeleteModalOpen = ref(false)
const warehouseToDelete = ref<number | null>(null)
const newWarehouse = ref({
  address: '',
  city: '',
  zipCode: '',
  latitude: null as number | null,
  longitude: null as number | null
})

// Computed properties
const totalPages = computed(() => Math.ceil(warehouses.value.length / itemsPerPage.value))

const paginatedWarehouses = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return warehouses.value.slice(start, end)
})

const canSaveWarehouse = computed(() => {
  const canSave = newWarehouse.value.address.trim() && 
                  newWarehouse.value.city.trim() && 
                  newWarehouse.value.zipCode.trim()
  
  console.log('Can save warehouse:', canSave, {
    address: newWarehouse.value.address,
    city: newWarehouse.value.city,
    zipCode: newWarehouse.value.zipCode,
    latitude: newWarehouse.value.latitude,
    longitude: newWarehouse.value.longitude
  })
  
  return canSave
})

// Methods
const goBack = () => {
  router.push('/business-dashboard')
}


const loadWarehouses = async () => {
  isLoading.value = true
  error.value = ''
  
  try {
    const response = await apiService.get('/business-sender/warehouses')
    warehouses.value = response.data.data || []
  } catch (err: any) {
    console.error('Error loading warehouses:', err)
    error.value = err.response?.data?.message || t('error_loading_warehouses')
  } finally {
    isLoading.value = false
  }
}

const deleteWarehouse = (warehouseId: number) => {
  warehouseToDelete.value = warehouseId
  isDeleteModalOpen.value = true
}

const confirmDeleteWarehouse = async () => {
  if (!warehouseToDelete.value) return
  
  isDeleting.value = warehouseToDelete.value
  
  try {
    await apiService.delete(`/business-sender/warehouses/${warehouseToDelete.value}`)
    
    // Remove from local array
    warehouses.value = warehouses.value.filter(w => w.id !== warehouseToDelete.value)
    
    // Show success message
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.success(t('warehouse_deleted_successfully'), { position: 'top', duration: 3000 })
    
  } catch (err: any) {
    console.error('Error deleting warehouse:', err)
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.error(err.response?.data?.message || t('error_deleting_warehouse'), { position: 'top', duration: 5000 })
  } finally {
    isDeleting.value = null
    isDeleteModalOpen.value = false
    warehouseToDelete.value = null
  }
}

const cancelDeleteWarehouse = () => {
  isDeleteModalOpen.value = false
  warehouseToDelete.value = null
}

const formatCoordinate = (coord: number) => {
  return coord ? coord.toFixed(6) : '-'
}

// Modal methods
const openAddWarehouseModal = () => {
  isAddModalOpen.value = true
  resetNewWarehouse()
}

const closeAddWarehouseModal = () => {
  isAddModalOpen.value = false
  resetNewWarehouse()
}

const resetNewWarehouse = () => {
  newWarehouse.value = {
    address: '',
    city: '',
    zipCode: '',
    latitude: null,
    longitude: null
  }
}

const handleAddressData = (data: any) => {
  console.log('Address data received:', data)
  newWarehouse.value.address = data.address || ''
  newWarehouse.value.city = data.city || ''
  newWarehouse.value.zipCode = data.zip_code || ''
  newWarehouse.value.latitude = data.latitude || null
  newWarehouse.value.longitude = data.longitude || null
  
  // Force reactivity update
  newWarehouse.value = { ...newWarehouse.value }
}

const updateWarehouseData = () => {
  // This method is called when InputComponent values change
  // The v-model:data binding handles the actual data updates
}

const getAddressValidationMessage = () => {
  if (!newWarehouse.value.address) return t('address_required')
  if (!newWarehouse.value.city) return t('city_required')
  if (!newWarehouse.value.zipCode) return t('zip_code_required')
  return ''
}

const saveWarehouse = async () => {
  if (!canSaveWarehouse.value) return
  
  isSaving.value = true
  
  try {
    const payload = {
      address: newWarehouse.value.address,
      city: newWarehouse.value.city,
      zip_code: newWarehouse.value.zipCode,
      latitude: newWarehouse.value.latitude,
      longitude: newWarehouse.value.longitude
    }
    
    const response = await apiService.post('/business-sender/warehouses', payload)
    
    // Add to local array
    warehouses.value.unshift(response.data.data)
    
    // Show success message
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.success(t('warehouse_added_successfully'), { position: 'top', duration: 3000 })
    
    // Close modal
    closeAddWarehouseModal()
    
  } catch (err: any) {
    console.error('Error saving warehouse:', err)
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.error(err.response?.data?.message || t('error_saving_warehouse'), { position: 'top', duration: 5000 })
  } finally {
    isSaving.value = false
  }
}

// Lifecycle
onMounted(() => {
  loadWarehouses()
})
</script>

<style lang="scss" scoped>
.business-warehouses-page {
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
  min-height: 100vh;
  background: #f8fafc;
  padding: 2rem;
}

.page-header {
  margin-bottom: 2rem;
  
  .header-content {
    display: flex;
    align-items: center;
    gap: 1rem;
    
    .back-button {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      background: none;
      border: none;
      color: #6b7280;
      cursor: pointer;
      font-size: 0.875rem;
      transition: color 0.2s ease;
      
      &:hover {
        color: #374151;
      }
    }
    
    h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #111827;
      margin: 0;
    }
  }
}

.loading-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 400px;
  
  .loading-icon {
    font-size: 2rem;
    color: #3b82f6;
  }
}

.error-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 400px;
  
  .error-message {
    text-align: center;
    
    i {
      font-size: 3rem;
      color: #ef4444;
      margin-bottom: 1rem;
    }
    
    p {
      font-size: 1.125rem;
      color: #6b7280;
      margin-bottom: 1.5rem;
    }
    
    .retry-button {
      background: #3b82f6;
      color: white;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 0.5rem;
      cursor: pointer;
      font-weight: 500;
      transition: background 0.2s ease;
      
      &:hover {
        background: #2563eb;
      }
    }
  }
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  
  .empty-icon {
    i {
      font-size: 4rem;
      color: #9ca3af;
      margin-bottom: 1.5rem;
    }
  }
  
  h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
  }
  
  p {
    color: #6b7280;
    margin-bottom: 2rem;
  }
  
  .add-warehouse-empty-button {
    margin-top: 1rem;
  }
}

.warehouses-table-container {
  background: white;
  border-radius: 0.75rem;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
  overflow: hidden;
  
.table-header {
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  justify-content: space-between;
  align-items: center;
  
  h2 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
  }
  
  .desktop-only {
    display: block;
  }
}

.mobile-add-button {
  display: none;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #e5e7eb;
}
  
  .table-wrapper {
    overflow-x: auto;
  }
  
  .warehouses-table {
    width: 100%;
    border-collapse: collapse;
    
    th {
      background: #f9fafb;
      padding: 1rem;
      text-align: left;
      font-weight: 600;
      color: #374151;
      border-bottom: 1px solid #e5e7eb;
    }
    
    td {
      padding: 1rem;
      border-bottom: 1px solid #f3f4f6;
      
      &.warehouse-name {
        .name-cell {
          display: flex;
          align-items: center;
          gap: 0.5rem;
          
          i {
            color: #6b7280;
          }
        }
      }
      
      &.coordinates {
        .coords-cell {
          font-family: monospace;
          font-size: 0.875rem;
          
          .no-coords {
            color: #9ca3af;
            font-style: italic;
          }
        }
      }
      
      &.actions {
        .delete-button {
          background: #ef4444;
          color: white;
          border: none;
          padding: 0.5rem 1rem;
          border-radius: 0.375rem;
          cursor: pointer;
          font-size: 0.875rem;
          display: flex;
          align-items: center;
          gap: 0.5rem;
          transition: background 0.2s ease;
          
          &:hover:not(:disabled) {
            background: #dc2626;
          }
          
          &:disabled {
            background: #9ca3af;
            cursor: not-allowed;
          }
        }
      }
    }
    
    tr:hover {
      background: #f9fafb;
    }
  }
}


.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  padding: 1.5rem;
  border-top: 1px solid #e5e7eb;
  
  .pagination-button {
    background: #f3f4f6;
    border: none;
    padding: 0.5rem;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: background 0.2s ease;
    
    &:hover:not(:disabled) {
      background: #e5e7eb;
    }
    
    &:disabled {
      background: #f9fafb;
      color: #9ca3af;
      cursor: not-allowed;
    }
  }
  
  .pagination-info {
    color: #6b7280;
    font-size: 0.875rem;
  }
}

// Modal styles
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 0.75rem;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  justify-content: space-between;
  align-items: center;
  
  h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
  }
  
  .close-button {
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 0.375rem;
    
    &:hover {
      background: none !important;
      color: #6b7280 !important;
      transform: none !important;
      box-shadow: none !important;
    }
  }
}

.modal-body {
  padding: 1.5rem;
  
  .input-group {
    margin-bottom: 1.5rem;
    
    .input-label {
      display: block;
      font-weight: 500;
      color: #374151;
      margin-bottom: 0.5rem;
    }
  }
  
  .input-row {
    display: flex;
    gap: 1rem;
    
    .input-group {
      flex: 1;
      margin-bottom: 0;
    }
  }
}

.modal-footer {
  padding: 1.5rem;
  border-top: 1px solid #e5e7eb;
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}

.cancel-button,
.delete-confirm-button {
  padding: 0.75rem 1rem;
  border: none;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 2.5rem;
}

.cancel-button {
  background-color: #6b7280;
  color: white;
  
  &:hover {
    background-color: #4b5563;
  }
}

.delete-confirm-button {
  background-color: #ef4444;
  color: white;
  
  &:hover:not(:disabled) {
    background-color: #dc2626;
  }
  
  &:disabled {
    background-color: #9ca3af;
    cursor: not-allowed;
  }
}

.delete-modal {
  max-width: 400px;
  
  .delete-warning {
    text-align: center;
    padding: 1rem 0;
    
    i {
      font-size: 3rem;
      color: #f59e0b;
      margin-bottom: 1rem;
    }
    
    p {
      font-size: 1rem;
      color: #374151;
      margin: 0;
    }
  }
}

@media (max-width: 768px) {
  .business-warehouses-page {
    padding: 1rem;
  }
  
  .warehouses-table {
    th, td {
      padding: 0.75rem 0.5rem;
      font-size: 0.875rem;
    }
  }
  
  .modal-content {
    width: 95%;
    margin: 1rem;
  }
  
  .modal-header,
  .modal-body,
  .modal-footer {
    padding: 1rem;
  }
}

// Mobile Responsive
@media (max-width: 768px) {
  .table-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
    
    .desktop-only {
      display: none;
    }
  }
  
  .mobile-add-button {
    display: block;
  }
  
  .modal-footer {
    flex-direction: row;
    justify-content: space-between;
    gap: 1rem;
    
    .cancel-button,
    .delete-confirm-button {
      flex: 1;
    }
  }
  
  .warehouses-table-container {
    margin: 0;
    border-radius: 0;
  }
  
  .table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  
  .warehouses-table {
    min-width: 600px;
  }
}
</style>
