<template>
  <div class="page">
    <div class="pending-verification-container">
      <div class="verification-card">
        <div class="verification-header">
          <h1 class="verification-title">{{ $t('business_account_pending_verification') }}</h1>
        </div>
        
        <div class="verification-content">
          <!-- <p class="verification-message">
            {{ $t('business_account_pending_message') }}
          </p> -->
        </div>
        
        <div class="verification-actions">
          <ButtonComponent
            @click="refreshStatus"
            :btnTitle="$t('check_status')"
            :btnWidth="'16rem'"
            :btnHeight="'2.813rem'"
            :isLoading="isCheckingStatus"
            class="check-status-btn"
          />
          
          <ButtonComponent
            @click="logout"
            :btnTitle="$t('logout')"
            :btnWidth="'12rem'"
            :btnHeight="'2.813rem'"
            class="logout-btn"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'
import { useI18n } from 'vue-i18n'
import ButtonComponent from '../../components/button/ButtonComponent.vue'
import businessDashboardService from '../../services/businessDashboardService'
import './PendingVerification.scss'

const store = useStore()
const router = useRouter()
const { t } = useI18n()
const isCheckingStatus = ref(false)
const error = ref<string | null>(null)

// Show message when component mounts
import { onMounted } from 'vue'
import { useToast } from 'vue-toast-notification'

onMounted(() => {
  // Show toast notification about pending verification
  const $toast = useToast()
  $toast.info(t('business_account_pending_message'), { 
    position: 'top', 
    duration: 10000 
  })
})

const refreshStatus = async () => {
  isCheckingStatus.value = true
  error.value = null
  
  try {
    // Use the same API endpoint as business dashboard
    const verificationResponse = await fetch('/api/business/dashboard/verification-status', {
      headers: {
        'Authorization': `Bearer ${store.state.token}`,
        'Accept': 'application/json',
      },
    });
    
    if (verificationResponse.ok) {
      const verificationData = await verificationResponse.json();
      
      if (verificationData.data.is_verified) {
        // Paskyra patvirtinta - nukreipkite į dashboard
        router.push('/business-dashboard')
      } else {
        // Paskyra dar nepatvirtinta
        console.log('Account not yet verified:', verificationData.data.message)
        
        // Show toast with the message from backend
        const $toast = useToast()
        $toast.info(verificationData.data.message, { 
          position: 'top', 
          duration: 10000 
        })
      }
    } else {
      // If verification check fails
      error.value = t('failed_to_check_status')
    }
  } catch (err: any) {
    console.error('Status check error:', err)
    error.value = t('failed_to_check_status')
  } finally {
    isCheckingStatus.value = false
  }
}

const logout = async () => {
  try {
    await store.dispatch('logout')
    router.push('/business-login')
  } catch (error) {
    console.error('Logout error:', error)
  }
}
</script>
