<template>
  <div class="radio-input-wrapper">
    <input
      type="radio"
      :value="value"
      @change="handleChecked"
      :checked="isChecked"
    />
    <img v-if="isIcon" :src="iconSrc" alt="small-icon" />
    <label class="radio-input-label">{{ labelText }}</label>
    <img class="image-right" v-if="isIconRight" :src="iconSrc" alt="small-icon" />
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import './styles.scss';

export default defineComponent({
  name: 'RadioInputComponent',
  props: {
    labelText: {
      type: String,
    },
    isIcon: {
      type: Boolean,
    },
    isIconRight: {
      type: Boolean,
    },
    iconSrc: {
      type: String,
    },
    value: {
      type: String,
    },
    isChecked: {
        type: Boolean
    }
  },
  emits: ['valueChecked'],
    methods: {
        handleChecked() {
            this.$emit('valueChecked', this.value);
        },
    },
});
</script>
