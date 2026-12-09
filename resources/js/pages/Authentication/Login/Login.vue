<template>
  <div class="page">
    <LoginForm />
  </div>
</template>

<script lang="ts">
import { useStore } from 'vuex';
import LoginForm from './components/LoginForm/LoginForm.vue';

export default {
  components: {
    LoginForm,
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
