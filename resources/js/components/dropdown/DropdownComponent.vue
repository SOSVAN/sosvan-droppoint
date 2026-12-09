<template>
  <div class="dropdown-container">
    <span class="dropdown-title">{{ title }}:</span>
    <div class="dropdown-button" @click="setOpenDropdown" :class="{ 'loading': loading }">
      <span v-if="!loading">{{ selectedValue.name }}</span>
      <span v-else class="loading-text">{{ $t('loading') }}...</span>
      <div v-if="loading" class="spinner-small"></div>
      <img v-else :src="arrowIcon" alt="Arrow Icon" />
    </div>
    <div class="dropdown-selection" v-if="isOpened">
      <div class="search-input">
        <img :src="searchIcon" alt="Search Icon" />
        <input type="text" v-model="searchQuery" />
      </div>
      <div class="dropdown-selection-data">
        <span
          v-for="(item, index) in filteredData"
          :key="index"
          class="dropdown-selection-data-element"
          @click="setSelectedValue({ id: item.id, name: item.name })"
        >
          {{ item.name }}
        </span>
      </div>
    </div>
    
    <!-- Error message -->
    <div v-if="error" class="error-message">
      {{ error }}
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import searchIcon from '/images/search-icon.svg';
import arrowUpIcon from '/images/arrow-up-icon.svg';
import arrowDownIcon from '/images/arrow-down-icon.svg';
import './dropdown.scss';

export default {
  props: {
    title: {
      type: String,
      required: true,
    },
    data: {
      type: Array,
      required: true,
      validator: (value) =>
        value.every(
          (item) =>
            typeof item === 'object' &&
            item.hasOwnProperty('id') &&
            item.hasOwnProperty('name') &&
            typeof item.id === 'number' &&
            typeof item.name === 'string',
        ),
    },
    selectedValue: {
      type: Object,
      default: () => ({ id: null, name: '' }),
    },
    loading: {
      type: Boolean,
      default: false,
    },
    error: {
      type: String,
      default: '',
    }
  },
  setup(props, { emit }) {
    const isOpened = ref(false);
    const arrowIcon = ref(arrowDownIcon);
    const selectedValue = ref({ id: '', name: '' });
    const searchQuery = ref('');

    const filteredData = computed(() => {
      if (!searchQuery.value) {
        return props.data;
      }
      const lowerCaseQuery = searchQuery.value.toLowerCase();
      return props.data.filter((item) => item.name.toLowerCase().includes(lowerCaseQuery));
    });

    const setOpenDropdown = () => {
      isOpened.value = !isOpened.value;
      setArrowIcon();
    };

    const setArrowIcon = () => {
      if (isOpened.value) {
        arrowIcon.value = arrowUpIcon;
      } else {
        arrowIcon.value = arrowDownIcon;
      }
    };

    const setSelectedValue = (val) => {
      selectedValue.value = val;
      setOpenDropdown();
      emit('update:selectedValue', val);
    };

    const handleClickOutside = (event) => {
      if (!document.querySelector('.dropdown-container').contains(event.target) && isOpened.value) {
        isOpened.value = false;
        setArrowIcon();
        return;
      }
    };
    onMounted(() => {
      document.addEventListener('click', handleClickOutside);
    });

    onUnmounted(() => {
      document.removeEventListener('click', handleClickOutside);
    });

    watch(() => props.selectedValue, (newValue) => {
    if (newValue && newValue.id && newValue.name) {
      selectedValue.value = newValue;
    }
  }, { immediate: true });

    return {
      arrowIcon,
      setOpenDropdown,
      isOpened,
      searchIcon,
      selectedValue,
      setSelectedValue,
      searchQuery,
      filteredData,
      title: props.title,
    };
  },
};
</script>
