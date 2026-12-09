<template>
  <div class="page">
    <div class="create-order-container">
        <BusinessOrderForm />
    </div>
  </div>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n'
import BusinessOrderForm from './components/BusinessOrderForm/BusinessOrderForm.vue'
import './styles.scss'

const { t } = useI18n()
</script>
