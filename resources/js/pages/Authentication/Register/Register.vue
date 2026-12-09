<template>
  <div class="page">
    <RegisterForm />
  </div>
</template>

<script lang="ts">
//import axios from 'axios';
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import RegisterForm from './components/RegisterForm/RegisterForm.vue';

export default defineComponent({
  name: 'RegistrationPage',
  components: {
    RegisterForm,
  },
  setup() {
    const store = useStore();
    return {
      store,
    };
  },
});
</script>
