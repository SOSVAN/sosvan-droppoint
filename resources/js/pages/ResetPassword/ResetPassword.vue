<template>
  <div class="page">
    <ResetPasswordForm />
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import ResetPasswordForm from './components/ResetPasswordForm/ResetPasswordForm.vue';

export default defineComponent({
  name: 'ResetPasswordPage',
  components: {
    ResetPasswordForm,
  },
  setup() {
    const store = useStore();
    return {
      store,
    };
  },
});
</script>
