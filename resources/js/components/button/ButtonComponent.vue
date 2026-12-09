<template>
  <button
    :class="[
      {
        'button-default': !isIcon,
        'button-with-icon': isIcon,
        selected: isSelectable && isSelected,
      },
    ]"
    :style="style"
    @click="handleClick"
    @mouseenter="isHovered = true"
    @mouseleave="isHovered = false"
    :disabled="disabled || isLoading"
  >
    <div v-if="hover && isHovered && hoverText" class="hover-text">{{ hoverText }}</div>
    <slot name="btnContent"></slot>
    <img v-if="isIcon" :src="iconSrc" alt="icon" style="margin-right: 7px" />
    
    <span>
      {{ btnTitle }}
    </span>
    <MoonLoader class="button-loader" v-if="isLoading" :isLoading="isLoading"/>
  </button>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import MoonLoader from '../MoonLoader/MoonLoader.vue';
import './button.scss';

export default defineComponent({
  name: 'ButtonComponent',
  components: {
    MoonLoader
  },
  props: {
    btnWidth: {
      type: String,
    },
    btnHeight: {
      type: String,
    },
    btnColor: {
      type: String,
    },
    btnTitle: {
      type: String,
    },
    isIcon: {
      type: Boolean,
    },
    iconSrc: {
      type: String,
    },
    isSelected: Boolean,
    isSelectable: {
      type: Boolean,
      default: false,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
    hoverText: {
      type: String,
    },
    hover: {
      type: Boolean,
      default: false,
    },
    isLoading: {
      type: Boolean,
      default: false
    }
  },
  methods: {
    handleClick() {
      if (this.isSelectable) {
        this.$emit('selected', !this.isSelected);
      }
      this.$emit('clicked');
    },
  },
  computed: {
    style() {
      return [
        'max-width:' + this.btnWidth,
        'height:' + this.btnHeight,
        'background:' + this.btnColor,
      ];
    },
  },
  data() {
    return {
      isHovered: false,
    };
  },
});
</script>
