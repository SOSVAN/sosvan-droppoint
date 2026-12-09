<template>
  <div class="page">
    <LoginForm />
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import LoginForm from '../DropPoint/components/DropPointLoginForm/LoginForm.vue';

export default defineComponent({
  name: 'DropPointLoginPage',
  components: {
    LoginForm,
  },
  setup() {
    const store = useStore();

    return {
      store,
    };
  },
});
</script>
