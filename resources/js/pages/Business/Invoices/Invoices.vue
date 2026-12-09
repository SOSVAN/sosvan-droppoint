<template>
  <div class="business-invoices-page">
    <!-- Header -->
    <div class="page-header">
      <div class="header-content">
        <button @click="goBack" class="back-button">
          <i class="fas fa-arrow-left"></i>
          {{ $t('go_back') }}
        </button>
        <h1>{{ $t('uzsakymu_saskaitos') }}</h1>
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
        <button @click="loadInvoices" class="retry-button">
          {{ $t('try_again') }}
        </button>
      </div>
    </div>

    <!-- Invoices List -->
    <div v-else class="invoices-container">
      <!-- Empty State -->
      <div v-if="invoices.length === 0" class="empty-state">
        <div class="empty-icon">
          <i class="fas fa-receipt"></i>
        </div>
        <h3>{{ $t('no_invoices_found') }}</h3>
        <p>{{ $t('no_invoices_description') }}</p>
      </div>

      <!-- Invoices Table -->
      <div v-else class="invoices-table-container">
        <div class="table-header">
          <h2>{{ $t('my_invoices') }} ({{ invoices.length }})</h2>
        </div>
        
        <div class="table-wrapper">
          <table class="invoices-table">
            <thead>
              <tr>
                <th>Sąskaitos Nr.</th>
                <th>Tipas</th>
                <th>Statusas</th>
                <th>Laikotarpis</th>
                <th>{{ $t('shipment_numbers') }}</th>
                <th>{{ $t('date') }}</th>
                <th>{{ $t('total_transport_price') }}</th>
                <th>{{ $t('actions') }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="invoice in paginatedInvoices" :key="getInvoiceRef(invoice)">
                <td class="payment-ref">
                  <div class="ref-cell">
                    <i class="fas fa-receipt"></i>
                    <span>{{ getInvoiceRef(invoice) }}</span>
                  </div>
                </td>
                <td>
                  <span class="type-badge" :class="invoice.invoice_type">
                    {{ getInvoiceTypeLabel(invoice) }}
                  </span>
                </td>
                <td>
                  <span class="status-badge" :class="invoice.status">
                    {{ getStatusLabel(invoice.status) }}
                  </span>
                </td>
                <td>
                  {{ invoice.period_label || '—' }}
                </td>
                <td class="shipment-numbers">
                  <div class="numbers-cell" :title="getShipmentCodesTitle(invoice)">
                    <span v-for="(order, index) in getVisibleShipmentOrders(invoice)" :key="index" class="shipment-code">
                      {{ order.code }}
                    </span>
                    <span v-if="getHiddenShipmentCount(invoice) > 0" class="shipment-code more-code">
                      +{{ getHiddenShipmentCount(invoice) }}
                    </span>
                  </div>
                </td>
                <td class="date">
                  <div class="date-cell">
                    {{ formatDate(getInvoiceDate(invoice)) }}
                  </div>
                </td>
                <td class="price">
                  <div class="price-cell">
                    €{{ Number(invoice.total_price).toFixed(2) }}
                  </div>
                </td>
                <td class="actions">
                  <button 
                    @click="exportInvoice(invoice)"
                    class="export-button"
                    :class="{ 'not-ready': !canExportInvoice(invoice) }"
                    :disabled="isExporting === getInvoiceRef(invoice) || !canExportInvoice(invoice)"
                    :title="getExportButtonTitle(invoice)"
                  >
                    <i v-if="isExporting === getInvoiceRef(invoice)" class="fas fa-spinner fa-spin"></i>
                    <i v-else-if="!canExportInvoice(invoice)" class="fas fa-clock"></i>
                    <i v-else class="fas fa-download"></i>
                    {{ canExportInvoice(invoice) ? $t('export_invoice') : $t('invoice_not_issued_short') }}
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
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useStore } from 'vuex'
import businessDashboardService from '../../../services/businessDashboardService'

const router = useRouter()
const { t } = useI18n()
const store = useStore()

// Reactive data
const invoices = ref<any[]>([])
const isLoading = ref(false)
const error = ref('')
const isExporting = ref<string | null>(null)
const currentPage = ref(1)
const itemsPerPage = ref(10)
const visibleShipmentCodesLimit = 3

// Computed properties
const totalPages = computed(() => Math.ceil(invoices.value.length / itemsPerPage.value))

const paginatedInvoices = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return invoices.value.slice(start, end)
})

// Methods
const goBack = () => {
  router.push('/business-dashboard')
}

const loadInvoices = async () => {
  isLoading.value = true
  error.value = ''
  
  try {
    const response = await businessDashboardService.getInvoices()
    invoices.value = response.data.data || []
  } catch (err: any) {
    console.error('Error loading invoices:', err)
    error.value = err.response?.data?.message || t('error_loading_invoices')
  } finally {
    isLoading.value = false
  }
}

const getInvoiceRef = (invoice: any) => {
  return invoice.invoice_ref || invoice.payment_ref
}

const getInvoiceDate = (invoice: any) => {
  return invoice.issued_at || invoice.paid_at || invoice.created_at
}

const getInvoiceOrders = (invoice: any) => {
  return Array.isArray(invoice.orders) ? invoice.orders : []
}

const getVisibleShipmentOrders = (invoice: any) => {
  return getInvoiceOrders(invoice).slice(0, visibleShipmentCodesLimit)
}

const getHiddenShipmentCount = (invoice: any) => {
  return Math.max(getInvoiceOrders(invoice).length - visibleShipmentCodesLimit, 0)
}

const getShipmentCodesTitle = (invoice: any) => {
  return getInvoiceOrders(invoice)
    .map((order: any) => order.code)
    .filter(Boolean)
    .join(', ')
}

const canExportInvoice = (invoice: any) => {
  if (typeof invoice.can_export === 'boolean') {
    return invoice.can_export
  }

  return invoice.invoice_type === 'payment' || ['issued', 'paid'].includes(invoice.status)
}

const getExportButtonTitle = (invoice: any) => {
  return canExportInvoice(invoice) ? t('export_invoice') : t('invoice_not_issued_yet')
}

const getInvoiceTypeLabel = (invoice: any) => {
  return invoice.invoice_type === 'monthly' ? 'Mėnesinė' : 'Apmokėjimas'
}

const getStatusLabel = (status: string) => {
  const labels: Record<string, string> = {
    open: 'Atvira',
    issued: 'Išrašyta',
    paid: 'Apmokėta',
    cancelled: 'Atšaukta',
  }

  return labels[status] || status || '—'
}

const formatDate = (dateString?: string) => {
  if (!dateString) {
    return '—'
  }

  const date = new Date(dateString)
  return date.toLocaleDateString('lt-LT', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const exportInvoice = async (invoice: any) => {
  const invoiceRef = getInvoiceRef(invoice)

  if (!canExportInvoice(invoice)) {
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.error(t('invoice_not_issued_yet'), { position: 'top', duration: 5000 })
    return
  }

  isExporting.value = invoiceRef
  
  try {
    const token = store.state.token
    
    // Create a temporary link and trigger download
    const url = `/api/business/invoices/${invoiceRef}/export`
    
    // Add authorization header via fetch and create blob
    const response = await fetch(url, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/pdf'
      }
    })
    
    if (!response.ok) {
      let message = t('error_exporting_invoice')

      try {
        const errorData = await response.json()
        message = errorData.message || message
      } catch (error) {
        // PDF endpoint may return a non-JSON error page.
      }

      throw new Error(message)
    }
    
    const blob = await response.blob()
    const blobUrl = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = blobUrl
    link.setAttribute('download', `saskaita_faktura_${invoiceRef}.pdf`)
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(blobUrl)
    
    // Show success message
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.success(t('invoice_exported_successfully'), { position: 'top', duration: 3000 })
    
  } catch (err: any) {
    console.error('Error exporting invoice:', err)
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.error(err.message || err.response?.data?.message || t('error_exporting_invoice'), { position: 'top', duration: 5000 })
  } finally {
    isExporting.value = null
  }
}

// Lifecycle
onMounted(() => {
  loadInvoices()
})
</script>

<style lang="scss" scoped>
.business-invoices-page {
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
}

.invoices-table-container {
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
  }
  
  .table-wrapper {
    overflow-x: auto;
  }
  
  .invoices-table {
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
      
      &.payment-ref {
        .ref-cell {
          display: flex;
          align-items: center;
          gap: 0.5rem;
          
          i {
            color: #dc2626;
          }
          
          span {
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-weight: 600;
            color: #111827;
          }
        }
      }
      
      &.shipment-numbers {
        .numbers-cell {
          display: flex;
          flex-wrap: wrap;
          gap: 0.25rem;
          
          .shipment-code {
            background: #f3f4f6;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
          }

          .more-code {
            background: #fee2e2;
            color: #991b1b;
          }
        }
      }
      
      &.date {
        .date-cell {
          color: #6b7280;
          font-size: 0.875rem;
        }
      }

      .type-badge,
      .status-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 0.25rem 0.625rem;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
      }

      .type-badge.monthly {
        background: #eff6ff;
        color: #1d4ed8;
      }

      .type-badge.payment {
        background: #f3f4f6;
        color: #374151;
      }

      .status-badge.open {
        background: #fef3c7;
        color: #92400e;
      }

      .status-badge.issued {
        background: #e0f2fe;
        color: #075985;
      }

      .status-badge.paid {
        background: #dcfce7;
        color: #166534;
      }

      .status-badge.cancelled {
        background: #fee2e2;
        color: #991b1b;
      }
      
      &.price {
        .price-cell {
          font-weight: 600;
          color: #059669;
          font-size: 1rem;
        }
      }
      
      &.actions {
        .export-button {
          background: #dc2626;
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
            background: #b91c1c;
          }
          
          &:disabled {
            background: #9ca3af;
            cursor: not-allowed;
          }

          &.not-ready:disabled {
            background: #e5e7eb;
            color: #6b7280;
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

// Mobile Responsive
@media (max-width: 768px) {
  .business-invoices-page {
    padding: 1rem;
  }
  
  .invoices-table {
    th, td {
      padding: 0.75rem 0.5rem;
      font-size: 0.875rem;
    }
  }
  
  .invoices-table-container {
    margin: 0;
    border-radius: 0;
  }
  
  .table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  
  .invoices-table {
    min-width: 900px;
  }
}
</style>
