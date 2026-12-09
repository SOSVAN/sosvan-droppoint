<template>
  <div class="dropdown">
    <button class="dropdownMenuButton" @click="handleDropdown">
      <img
        class="current-language-image"
        :src="'/images/' + this.store.state.locale + '.png'"
        alt="language-img"
      />
      <span class="current-language-name">{{ this.store.state.locale.toUpperCase() }}</span>
      <img
        class="arrow-down-icon"
        :src="'/icons/small-icons/arrow-down-white-small.svg'"
        alt="arrow-img"
      />
    </button>
    <div v-if="isDropdownOpen" class="language-select-dropdown-items">
      <ul>
        <li
          v-for="(item, index) in languages"
          :key="index"
          @click="handleLanguageChange(item.lang)"
        >
          <img class="language-image" :src="`/images/${item.lang}.png`" alt="language-image" />
          {{ item.lang.toUpperCase() }}
        </li>
      </ul>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import './language.scss';

export default defineComponent({
  name: 'LanguageSelectComponent',
  setup() {
    const store = useStore();

    return {
      store,
    };
  },
  data() {
    return {
      languages: [{ lang: 'lt' }, { lang: 'en' }, { lang: 'ru' }],
      isDropdownOpen: false,
    };
  },
  methods: {
    handleDropdown() {
      this.isDropdownOpen = !this.isDropdownOpen;
    },
    handleLanguageChange(language: string) {
      this.store.dispatch('changeLocale', language);
      this.$i18n.locale = this.store.state.locale;
      this.handleDropdown();
    },
    handleClickOutside(event) {
      if (!event.target.closest('.dropdown')) {
        this.isDropdownOpen = false;
        return;
      }
    },
  },
  created() {
    window.addEventListener('click', this.handleClickOutside);
  },
  beforeUnmount() {
    window.removeEventListener('click', this.handleClickOutside);
  },
});
</script>
