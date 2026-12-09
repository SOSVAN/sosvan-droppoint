<template>
  <div class="page">
    <DropPointRegistration />
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import DropPointRegistration from './components/DropPointRegistrationForm/DropPointRegistration.vue';

export default defineComponent({
  name: 'DropPointRegistrationPage',
  components: {
    DropPointRegistration,
  },
  setup() {
    const store = useStore();

    return {
      store,
    };
  },
});
</script>
