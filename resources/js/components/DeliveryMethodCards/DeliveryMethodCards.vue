<template>
  <div class="delivery-methods" data-delivery-methods>
    <button
      v-for="method in methods"
      :key="method.type"
      type="button"
      class="delivery-method"
      :class="{ 'delivery-method--selected': selected === method.type }"
      :data-delivery-method="method.type"
      @click="$emit('select', method.type)"
    >
      <span class="delivery-method__photo">
        <img :src="method.image" alt="" />
      </span>
      <span class="delivery-method__info">
        <img class="delivery-method__icon" :src="method.icon" alt="" />
        <span class="delivery-method__text">
          <span class="delivery-method__title">{{ $t(method.title) }}</span>
          <span class="delivery-method__hint">{{ $t(method.hint) }}</span>
        </span>
      </span>
      <span class="delivery-method__button" :class="{ 'delivery-method__button--outline': !method.primary }">
        <span>{{ $t(method.button) }}</span>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 3 5 5-5 5" /></svg>
      </span>
    </button>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import './styles.scss';

export default defineComponent({
  name: 'DeliveryMethodCards',
  props: {
    // pažymėtas būdas (naudojama ten, kur pasirinkimas patvirtinamas atskiru mygtuku)
    selected: {
      type: String,
      default: null,
    },
  },
  emits: ['select'],
  data() {
    return {
      methods: [
        {
          type: 'drop_point',
          image: '/images/delivery_method_point.jpg',
          icon: '/icons/dp-store.svg',
          title: 'dp_method_point_title',
          hint: 'dp_method_point_hint',
          button: 'dp_method_point_button',
          primary: true,
        },
        {
          type: 'address',
          image: '/images/delivery_method_address.jpg',
          icon: '/icons/dp-home.svg',
          title: 'dp_method_address_title',
          hint: 'dp_method_address_hint',
          button: 'dp_method_address_button',
          primary: false,
        },
      ],
    };
  },
});
</script>
