<template>
  <div class="card" :id="id">
    <button v-if="isToggleBtn" class="arrow-button" @click="handleOpenDropdown">
      <img :src="iconSrc" alt="arrow" />
    </button>
    <div class="card-container" @click="handleOpenDropdownContent">
      <slot name="cardContent"></slot>
    </div>
  </div>
</template>

<script lang="ts">
import './cardComponent.scss';

export default {
  name: 'CardComponent',
  components: {},
  props: {
    id: {
      type: [String],
    },
    cardHeight: {
      type: [Number, String],
    },
    isToggleBtn: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      iconSrc: '/icons/arrow-down.svg',
    };
  },
  methods: {
    handleOpenDropdownContent() {
      const card = document.getElementById(`${this.id}`);
      const minHeight = 60;
      if (card) {
        if (card.clientHeight) {
          if (card.clientHeight > minHeight) {
            // console.log(`Disable on content`);
          } else {
            card.style.overflow = 'visible';
            card.style.height = this.cardHeight === 'auto' ? 'auto' : `${this.cardHeight}px`;
            this.iconSrc = '/icons/arrow-up.svg';

            if (this.id.includes('shipmentDeliveryInfo')) {
              setTimeout(() => {
                card.style.overflow = 'visible';
              }, 500);
            }
          }
        }
      }
    },
    handleOpenDropdown() {
      const card = document.getElementById(`${this.id}`);
      const minHeight = 60;

      if (card.clientHeight > minHeight) {
        card.style.overflow = 'hidden';
        this.iconSrc = '/icons/arrow-down.svg';
        card.style.height = `${minHeight}px`;
      } else {
        card.style.overflow = 'visible';
        card.style.height = this.cardHeight === 'auto' ? 'auto' : `${this.cardHeight}px`;
        this.iconSrc = '/icons/arrow-up.svg';

        if (this.id.includes('shipmentDeliveryInfo')) {
          setTimeout(() => {
            card.style.overflow = 'visible';
          }, 500);
        }
      }
    },
  },
};
</script>
