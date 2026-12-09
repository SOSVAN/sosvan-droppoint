<template>
    <div class="page">
      <DriverSettingsComponent />
    </div>
  </template>
  
  <script lang="ts">
import { defineComponent } from 'vue';
import DriverSettingsComponent from './DriverSettings/DriverSettingsComponent.vue';

  export default defineComponent( {
    name: 'DriverSettings',
    components: {
      DriverSettingsComponent,
    },
  });
  </script>
  