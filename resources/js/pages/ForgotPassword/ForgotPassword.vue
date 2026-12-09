<template>
  <div class="page">
    <ForgotPasswordForm />
  </div>
</template>

<script lang="ts">
import { useStore } from 'vuex';
import ForgotPasswordForm from './components/ForgotPasswordForm/ForgotPasswordForm.vue';

export default {
  components: {
    ForgotPasswordForm,
  },
  setup() {
    const store = useStore();

    return {
      store,
    };
  },
  data() {
    return {};
  },
  methods: {},
};
</script>
