<template>
  <ModalComponent
    v-if="isDroppointsMapOpen"
    @close="$emit('closeModal')"
    :modalWidth="'56.25rem'"
    :modalHeight="'35.625rem'"
  >
    <template v-slot:body>
      <GoogleMap :markers="droppointData" 
      @selectDropPoint="handleSelectDropPoint"
      />
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent, toRefs } from 'vue';
import ModalComponent from '../../../../../components/modal/Modal.vue';
import GoogleMap from '../../../../../components/GoogleMap/GoogleMap.vue';
import { useState } from '../../../../../hooks/useState';
import { useStore } from 'vuex';

export default defineComponent({
  name: 'DroppointsMap',
  components: { ModalComponent, GoogleMap },
  props: {
    isDroppointsMapOpen: {
      type: Boolean,
      default: false,
    },
    droppointData: {
      Array,
      default: () => [],
    },
  },
  emits: ['closeModal', 'selectDropPoint'],
  setup(props, { emit }) {
    const { droppointData } = toRefs(props);

    const handleSelectDropPoint = (dropPoint) => {
      // Close modal first
      emit('closeModal');
      // Emit selection after a small delay to ensure modal is closed
      setTimeout(() => {
        emit('selectDropPoint', dropPoint);
      }, 50);
    };
    return { droppointData, handleSelectDropPoint };
  },
});
</script>
