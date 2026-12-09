<template>
  <Loader v-if="isLoading" class="moonloader-spinner" />
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import Loader from 'vue-spinner/src/MoonLoader.vue';
import './style.scss';

export default defineComponent({
  name: 'MoonLoader',
  components: {
    Loader,
  },
  props: {
    isLoading: Boolean,
  },
});
</script>
