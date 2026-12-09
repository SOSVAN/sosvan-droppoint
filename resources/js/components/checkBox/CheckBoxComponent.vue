<template>
  <div>
    <input type="checkbox" @change="$emit('onClick', $event)" v-bind:checked="isChecked" :id="id" />
    <div class="checkbox-text-container">
      <label :for="id">
        <slot name="checkbox-text"></slot>
      </label>
    </div>
  </div>
</template>

<script lang="ts">
import './checkbox.scss';
import { defineComponent, computed } from 'vue';

export default defineComponent({
  name: 'CheckBoxComponent',
  emits: ['onClick'],
  props: {
    isChecked: {
      type: Boolean,
      required: false,
    },
    id: {
      type: String,
    },
  },
  setup(props) {
    const isChecked = computed(() => props.isChecked);
    return { isChecked };
  },
  data() {
    return {};
  },
});
</script>

<style lang="scss">
@import '../../../sass/variables';
</style>
