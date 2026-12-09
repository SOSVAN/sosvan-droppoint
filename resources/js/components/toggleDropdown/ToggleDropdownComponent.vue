<template>
  <div class="action-dropdown">
    <button class="dropdown-toggle" type="button" @click="toggleDropdown">
      <i class="fas fa-ellipsis-v"></i>
    </button>
    <div v-if="isDropdownOpen" class="dropdown-menu">
      <slot name="toggleDropdownContent"></slot>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, watch } from 'vue';
import './toggleDropdownComponent.scss';

export default defineComponent({
  name: 'ToggleDropdownComponent',
  props: {
    isOpen: Boolean,
  },
  setup(props, { emit }) {
    const isDropdownOpen = ref(props.isOpen);

    watch(
      () => props.isOpen,
      (newValue) => {
        isDropdownOpen.value = newValue;
      },
    );

    const toggleDropdown = () => {
      emit('update:isOpen', !isDropdownOpen.value);
    };

    return {
      isDropdownOpen,
      toggleDropdown,
    };
  },
});
</script>
