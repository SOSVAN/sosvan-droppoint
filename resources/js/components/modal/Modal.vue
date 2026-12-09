<template>
  <div class="modal-mask" @click="handleBackgroundClick">
    <div class="modal-wrapper" :class="additionalClass">
      <div class="modal-container" :class="additionalClass" :style="style" @click.stop>
        <!-- ----------- Header without border ------------- -->
        <div v-if="!headerWithBorder" class="modal-close-button-wrapper">
          <button class="modal-close-button" @click="$emit('close')">
            <img src="/icons/cross-icon.svg" alt="close" />
          </button>
        </div>
        <!-- ------------- Header with border --------------- -->
        <div v-if="headerWithBorder" class="modal-close-button-wrapper-border">
          <div class="modal-header">
            <img v-if="iconSrc" :src="iconSrc" alt="modal-icon" class="modal-icon" />
            <h3>{{ modalTitle }}</h3>
            <p v-if="fragileContent"><img :src="'/icons/small-icons/fragile.svg'" />{{ fragileContent }}</p>
          </div>
          <button class="modal-close-button" @click="$emit('close')">
            <img src="/icons/cross-icon.svg" alt="close" />
          </button>
        </div>
        <div v-if="modalTitleWihoutBorder">
          <slot name="header"></slot>
        </div>
        <div class="modal-body">
          <slot name="body"></slot>
          <slot name="button"></slot>
        </div>
        <div v-if="showButton" class="modal-button-container">
          <slot name="modal-button"></slot>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import './modal.scss';

export default defineComponent({
  name: 'ModalComponent',
  props: ['modalTitle', 'fragileContent', 'modalWidth', 'modalHeight', 'headerWithBorder', 'padding', 'iconSrc', 'showButton', 'additionalClass', 'modalTitleWihoutBorder'],
  computed: {
    style() {
      return [
        'max-width:' + this.modalWidth,
        'height:' + this.modalHeight,
        'padding:' + this.padding,
      ];
    },
  },
  setup() {
    const store = useStore();

    return {
      store,
    };
  },
  methods: {
    handleBackgroundClick() {
      this.$emit('close');
    },
  },
});
</script>
