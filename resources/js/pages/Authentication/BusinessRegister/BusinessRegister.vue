<template>
  <div class="page">
    <BusinessRegisterForm />
  </div>
</template>

<script lang="ts">
import { useStore } from 'vuex';
import BusinessRegisterForm from './components/BusinessRegisterForm/BusinessRegisterForm.vue';

export default {
  components: {
    BusinessRegisterForm,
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
