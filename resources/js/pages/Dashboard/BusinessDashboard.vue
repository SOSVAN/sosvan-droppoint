<template>
  <div class="page">
    <div class="business-dashboard-container">
      <!-- Dashboard Header -->
      <div class="dashboard-header">
        <div class="header-content">
          <div class="welcome-section">
            <h1>{{ $t('welcome_business_partner') }}, {{ userData.name }}!</h1>
          </div>
          <div class="notifications-section">
            <div class="notification-toggle">
              <label class="toggle-label">
                <input 
                  type="checkbox" 
                  v-model="notificationsEnabled" 
                  @change="toggleNotifications"
                  class="toggle-input"
                />
                <span class="toggle-slider"></span>
                <span class="toggle-text">{{ $t('notifications') }}</span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="action-buttons">
        <ButtonComponent
          @click="navigateToCreateOrder"
          :btnTitle="$t('create_shipment')"
          :btnWidth="'18rem'"
          :btnHeight="'3rem'"
          class="action-btn create-btn"
        />
        <ButtonComponent
          @click="navigateToOrders"
          :btnTitle="$t('active_completed_orders')"
          :btnWidth="'18rem'"
          :btnHeight="'3rem'"
          class="action-btn orders-btn"
        />
        <ButtonComponent
          @click="navigateToCourierCall"
          :btnTitle="$t('call_courier')"
          :btnWidth="'18rem'"
          :btnHeight="'3rem'"
          class="action-btn courier-btn"
        />
        <ButtonComponent
          @click="navigateToHandover"
          :btnTitle="$t('handover_shipments')"
          :btnWidth="'18rem'"
          :btnHeight="'3rem'"
          class="action-btn handover-btn"
        />
        <ButtonComponent
          @click="navigateToWarehouses"
          :btnTitle="$t('warehouses')"
          :btnWidth="'18rem'"
          :btnHeight="'3rem'"
          class="action-btn warehouses-btn"
        />
        <ButtonComponent
          @click="navigateToInvoices"
          :btnTitle="$t('order_invoices')"
          :btnWidth="'18rem'"
          :btnHeight="'3rem'"
          class="action-btn invoices-btn"
        />
      </div>

      <!-- Dashboard Content  -->
      <div class="dashboard-content">

        <!-- Statistics Grid -->
        <div class="stats-grid">
          <div class="stat-card clickable" @click="navigateToOrdersWithFilter('total')">
            <div class="stat-icon">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 5H7C6.46957 5 5.96086 5.21071 5.58579 5.58579C5.21071 5.96086 5 6.46957 5 7V19C5 19.5304 5.21071 20.0391 5.58579 20.4142C5.96086 20.7893 6.46957 21 7 21H17C17.5304 21 18.0391 20.7893 18.4142 20.4142C18.7893 20.0391 19 19.5304 19 19V7C19 6.46957 18.7893 5.96086 18.4142 5.58579C18.0391 5.21071 17.5304 5 17 5H15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9 3H15V7H9V3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div class="stat-content">
              <h3 class="stat-number">{{ stats.totalOrders }}</h3>
              <p class="stat-label">{{ $t('total_orders') }}</p>
            </div>
          </div>

          <div class="stat-card clickable" @click="navigateToOrdersWithFilter('active')">
            <div class="stat-icon">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 5H7C5.89543 5 5 5.89543 5 7V19C5 20.1046 5.89543 21 7 21H17C18.1046 21 19 20.1046 19 19V7C19 5.89543 18.1046 5 17 5H15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9 3H15V7H9V3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9 9H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M9 13H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M9 17H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="stat-content">
              <h3 class="stat-number">{{ stats.activeOrders }}</h3>
              <p class="stat-label">{{ $t('active_orders') }}</p>
            </div>
          </div>

          <div class="stat-card clickable" @click="navigateToOrdersWithFilter('completed')">
            <div class="stat-icon">
              <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C21 7.02944 21 12Z" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <div class="stat-content">
              <h3 class="stat-number">{{ stats.completedOrders }}</h3>
              <p class="stat-label">{{ $t('completed_orders') }}</p>
            </div>
          </div>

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
import ButtonComponent from '../../components/button/ButtonComponent.vue'
import businessDashboardService, { 
  type BusinessStats, 
  type BusinessProfile 
} from '../../services/businessDashboardService'
import apiService from '../../services/apiService'
import businessPushNotificationService from '../../services/businessPushNotificationService'
import './BusinessDashboard.scss'

const store = useStore()
const router = useRouter()
const { t } = useI18n()

const userData = ref<BusinessProfile>({
  id: 0,
  name: '',
  surname: '',
  email: '',
  phone: '',
  business_name: '',
  business_code: '',
  business_address: '',
  business_city: '',
  business_zip_code: '',
  vat_number: ''
})

const stats = ref<BusinessStats>({
  totalOrders: 0,
  activeOrders: 0,
  completedOrders: 0
})

const isLoading = ref(false)
const notificationsEnabled = ref(true)

onMounted(async () => {
  // Check if user is verified before loading dashboard
  await checkUserVerification()
})

const checkUserVerification = async () => {
  try {
    // Check if user is verified
    const verificationResponse = await fetch('/api/business/dashboard/verification-status', {
      headers: {
        'Authorization': `Bearer ${store.state.token}`,
        'Accept': 'application/json',
      },
    });
    
    if (verificationResponse.ok) {
      const verificationData = await verificationResponse.json();
      
      if (verificationData.data.is_verified) {
        // User is verified - load dashboard
        await loadDashboardData();
      } else {
        // User is not verified - redirect to pending verification
        router.push('/pending-verification');
      }
    } else {
      // If verification check fails, redirect to pending verification
      router.push('/pending-verification');
    }
  } catch (error) {
    console.error('Verification check error:', error);
    // If verification check fails, redirect to pending verification
    router.push('/pending-verification');
  }
}

const loadDashboardData = async () => {
  isLoading.value = true
  
  try {
    // Load business profile
    const profile = await businessDashboardService.getProfile()
    userData.value = profile
    
    // Load business statistics
    const businessStats = await businessDashboardService.getStats()
    stats.value = businessStats
    
    // Load notifications setting
    await loadNotificationsSetting()
    
  } catch (err: any) {
    console.error('Failed to load dashboard data:', err)
    
    // Fallback data if API fails
    stats.value = {
      totalOrders: 0,
      activeOrders: 0,
      completedOrders: 0
    }
  } finally {
    isLoading.value = false
  }
}

const navigateToCreateOrder = () => {
  router.push('/business-create-order')
}

const navigateToOrders = () => {
  router.push('/business-orders')
}

const navigateToCourierCall = () => {
  router.push('/business-courier-call')
}

const navigateToHandover = () => {
  router.push('/business-handover-shipments')
}

const navigateToWarehouses = () => {
  router.push('/business-warehouses')
}

const navigateToInvoices = () => {
  router.push('/business-invoices')
}

const navigateToOrdersWithFilter = (filterType: string) => {
  let status = ''
  
  switch (filterType) {
    case 'active':
      status = 'RESERVED'
      break
    case 'completed':
      status = 'DELIVERED'
      break
    case 'total':
    default:
      // Visi užsakymai - be status filtro
      break
  }
  
  if (status) {
    router.push(`/business-orders?status=${status}`)
  } else {
    router.push('/business-orders')
  }
}

const loadNotificationsSetting = async () => {
  try {
    const response = await apiService.get('/business/notifications/setting')
    notificationsEnabled.value = response.data.data.notifications_enabled
  } catch (error) {
    console.error('Failed to load notifications setting:', error)
  }
}

const toggleNotifications = async () => {
  const newValue = notificationsEnabled.value
  
  try {
    if (newValue) {
      // User nori įjungti notifications
      
      // 1. Tikrinama ar naršyklė palaiko
      if (!businessPushNotificationService.isSupported()) {
        const { useToast } = await import('vue-toast-notification')
        const $toast = useToast()
        $toast.error(t('notifications_not_supported'), { position: 'top', duration: 5000 })
        notificationsEnabled.value = false
        return
      }
      
      // 2. Klausiam browser permission
      const result = await businessPushNotificationService.enableNotifications()
      
      if (result.success && result.permission === 'granted') {
        // 3. Permission granted - update DB
        await apiService.post('/business/notifications/toggle', {
          notifications_enabled: true
        })
        
        const { useToast } = await import('vue-toast-notification')
        const $toast = useToast()
        $toast.success(t('notifications_enabled_success'), { position: 'top', duration: 3000 })
      } else {
        // Permission denied
        notificationsEnabled.value = false
        const { useToast } = await import('vue-toast-notification')
        const $toast = useToast()
        $toast.warning(t('notifications_permission_denied'), { position: 'top', duration: 5000 })
      }
      
    } else {
      // User nori išjungti notifications
      
      // 1. Unsubscribe
      await businessPushNotificationService.disableNotifications()
      
      // 2. Update DB
      await apiService.post('/business/notifications/toggle', {
        notifications_enabled: false
      })
      
      const { useToast } = await import('vue-toast-notification')
      const $toast = useToast()
      $toast.info(t('notifications_disabled_success'), { position: 'top', duration: 3000 })
    }
    
  } catch (error) {
    // Revert on error
    notificationsEnabled.value = !notificationsEnabled.value
    console.error('Failed to toggle notifications:', error)
    
    const { useToast } = await import('vue-toast-notification')
    const $toast = useToast()
    $toast.error(t('notifications_toggle_error'), { position: 'top', duration: 5000 })
  }
}

</script>
