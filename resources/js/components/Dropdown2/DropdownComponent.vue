<template>
  <div ref="toggle" class="dropdown2-container">
    <span v-if="title" class="dropdown-title">{{ title }}:</span>
    <div
      class="dropdown-button"
      :class="{ disabled: disable }"
      :style="[style, isSelectionEmpty ? 'border: 1px solid #C4262D' : '']"
      @click="disable ? null : setDropdownOpen()"
    >
      <span>{{ useTranslations ? capitalizeFirstLetter($t(selectedValue.name.toLowerCase())) : selectedValue.name }}</span>
      <img :src="arrowIcon" alt="Arrow Icon" />
    </div>
    <div class="dropdown-selection" :style="style" v-if="isOpen">
      <div class="search-input">
        <img :src="searchIcon" alt="Search Icon" />
        <input type="text" v-model="searchQuery" />
      </div>
      <div class="dropdown-selection-data">
        <span
          v-for="(item, index) in filteredData()"
          :key="index"
          class="dropdown-selection-data-element"
          @click="setSelectedValue(item)"
        >
          <img v-if="item.type" :src="getDropPointIcon(item.type)" :alt="item.type" class="drop-point-icon" />
          {{ useTranslations ? $t(item.name) : item.name }}
        </span>
      </div>
    </div>
    <div class="error-wrapper">
      <span class="error-color font-small" v-if="error">{{ error }}</span>
    </div>
   
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, toRaw } from 'vue';
import searchIcon from '/images/search-icon.svg';
import arrowUpIcon from '/images/arrow-up-icon.svg';
import arrowDownIcon from '/images/arrow-down-icon.svg';
import './styles.scss';
import { useI18n } from 'vue-i18n';

interface DropdownItem {
  id: string | number;
  name: string;
  type?: string;
}

export default defineComponent({
  name: 'DropdownComponent',
  props: {
    title: {
      type: String,
      required: false,
    },
    data: {
      type: Array as () => DropdownItem[],
      required: true,
    },
    dropdownWidth: {
      type: String,
    },
    activeItem: {
      type: String,
    },
    useTranslations: {
    type: [Boolean,String],
    default: false,
    },
    disable: {
      type: Boolean,
      default: false,
    },
    error: {
      type: String,
      default: '',
    }
},
  setup(props) {
    const { t } = useI18n();

    const translatedData = computed(() => {
      if (props.useTranslations) {
        return props.data.map(item => ({
          ...item,
          name: t(item.name)
        }));
      }
      return props.data;
    });

    function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

    return {
      translatedData,
      capitalizeFirstLetter,
      t
    };
  },
  computed: {
    style() {
      return ['width:' + this.dropdownWidth];
    },
  },
  data() {
    return {
      isOpen: false,
      searchIcon: searchIcon,
      arrowUpIcon: arrowUpIcon,
      arrowDownIcon: arrowDownIcon,
      arrowIcon: arrowDownIcon,
      searchQuery: undefined,
      selectedValue: { id: '', name: '' },
      isSelectionEmpty: undefined,
    };
  },
  created() {
    if (this.activeItem) {
      this.selectedValue.name = this.activeItem;
    }
    window.addEventListener('click', this.handleClickOutside);
  },
  watch: {
    activeItem(newVal) {
      // Sync internal selection with parent-provided active item. If cleared, reset.
      if (!newVal) {
        this.selectedValue = { id: '', name: '' };
      } else {
        this.selectedValue.name = newVal;
      }
    },
    data() {
      // If current selected id/name is not present in new data, clear selection
      const exists = Array.isArray(this.data) && this.data.some((i) => i.name === this.selectedValue.name || i.id === this.selectedValue.id);
      if (!exists) {
        this.selectedValue = { id: '', name: '' };
      }
    }
  },
  beforeUnmount() {
    window.removeEventListener('click', this.handleClickOutside);
  },
  methods: {
    setArrowIcon() {
      if (this.isOpen) {
        this.arrowIcon = this.arrowUpIcon;
      } else {
        this.arrowIcon = this.arrowDownIcon;
      }
    },
    setDropdownOpen() {
      this.isOpen = !this.isOpen;
      this.setArrowIcon();
    },
    setSelectedValue(value: any) {
      this.selectedValue = { id: value.id, name: value.name, type: value.type };
      this.setDropdownOpen();
      // Clear validation error when value is selected
      this.isSelectionEmpty = false;
      // console.log('Dropdown selected value:', value);
      // console.log('Dropdown selected value type:', value.type);
      this.$emit('selectedValue', value);
    },
    filteredData() {
    const dataToFilter = this.useTranslations 
      ? toRaw(this.data).map(item => ({
          ...item,
          name: this.t(item.name.toLowerCase())
        }))
      : toRaw(this.data);

    if (!this.searchQuery) {
      return dataToFilter;
    }

    const lowerCaseQuery = this.searchQuery.toLowerCase();
    return dataToFilter.filter(
      (item) => item.name.toLowerCase().includes(lowerCaseQuery)
    );
  },
    handleClickOutside(e: Event) {
      if (!this.$refs.toggle.contains(e.target)) {
        this.isOpen = false;
        this.setArrowIcon();
        return;
      }
    },
    isValueSelected() {
      if (this.selectedValue.id === '' && this.selectedValue.name === '') {
        this.isSelectionEmpty = true;
        return false;
      }
      this.isSelectionEmpty = false;
      return true;
    },
    getDropPointIcon(type: string) {
      // console.log('Getting dropdown icon for type:', type);
      if (type === 'udrop') {
        // console.log('Using LP Paštas icon in dropdown');
        return '/icons/ltpastas.svg';
      }
      // console.log('Using default sosvan marker icon in dropdown');
      return '/icons/sosvan-marker.svg'; // default for drop_point
    },
    clearValidationError() {
      this.isSelectionEmpty = false;
    },
  },
});
</script>
