<template>
  <div class="page">
    <BusinessLoginForm />
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import BusinessLoginForm from './components/BusinessLoginForm/BusinessLoginForm.vue';

export default defineComponent({
  name: 'BusinessLoginPage',
  components: {
    BusinessLoginForm,
  },
});
</script>
