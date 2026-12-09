<template>
  <div class="static-dropdown-container">
    <span class="dropdown-title">{{ title }}:</span>
    <div class="search-input">
      <img :src="searchIcon" alt="Search Icon" />
      <input type="text" v-model="searchQuery" />
    </div>
    <div class="static-dropdown-selection">
      <div class="static-dropdown-selection-data">
        <div v-if="filteredData.length > 0" class="select-all-checkbox">
          <CheckBoxComponent
            :id="selectAllCheckboxId"
            :isChecked="selectAll"
            @onClick="toggleSelectAll"
            class="grey-Checkbox-component"
          >
            <template #checkbox-text>{{ $t('all') }}</template>
          </CheckBoxComponent>
        </div>
        <template v-if="filteredData.length > 0">
          <div
            v-for="(item, index) in filteredData"
            :key="index"
            class="dropdown-selection-data-element"
          >
            <CheckBoxComponent
              :id="'checkbox-' + item.id"
              :isChecked="isSelected(item.id)"
              @onClick="() => toggleSelectedValue(item)"
              class="grey-Checkbox-component"
            >
              <template #checkbox-text>{{ item.name }}</template>
            </CheckBoxComponent>
          </div>
        </template>

        <div v-else class="no-results">
          {{ $t('no_results') }}
        </div>
      </div>
    </div>
    <div v-if="filteredData.length > 0" class="selected-items-container">
      <div v-for="(selectedItem, index) in selectedValues" :key="index" class="selected-item">
        <p>{{ selectedItem.name }}</p>
        <ButtonComponent @click="() => removeSelectedValue(selectedItem)">
          <template #btnContent>
            <i class="fa fa-close"></i>
          </template>
        </ButtonComponent>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue';
import searchIcon from '/images/search-icon.svg';
import './staticDropdown.scss';
import CheckBoxComponent from '../../components/checkBox/CheckBoxComponent.vue';
import ButtonComponent from '../../components/button/ButtonComponent.vue';

export default {
  components: {
    CheckBoxComponent,
    ButtonComponent,
  },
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
    savedSelections: {
      type: Array,
      default: () => [],
    },
    selectAllCheckboxId: {
      type: String,
      required: false,
    },
  },
  setup(props, { emit }) {
    const selectedValues = ref([]);
    const selectAll = computed(() => selectedValues.value.length === props.data.length);

    const toggleSelectAll = () => {
      if (selectAll.value) {
        selectedValues.value = [];
      } else {
        selectedValues.value = [...props.data];
      }
      emit('update:selectedValues', [...selectedValues.value]);
    };

    watch(
      () => props.savedSelections,
      (newSavedSelections) => {
        if (props.data) {
          selectedValues.value = newSavedSelections
            .map((id) => props.data.find((item) => item.id === parseInt(id)))
            .filter((item) => item != null);
        }
      },
      { immediate: true },
    );

    const searchQuery = ref('');

    const filteredData = computed(() => {
      if (!searchQuery.value) {
        return props.data;
      }
      const lowerCaseQuery = searchQuery.value.toLowerCase();
      return props.data.filter((item) => item.name.toLowerCase().includes(lowerCaseQuery));
    });

    onMounted(() => {
      if (props.savedSelections && props.data) {
        selectedValues.value = props.savedSelections
          .map((id) => props.data.find((item) => item.id === parseInt(id)))
          .filter((item) => item != null);
      }
    });

    const isSelected = (id) => {
      const savedSelectionsAsNumbers = props.savedSelections.map((x) => parseInt(x));
      return (
        savedSelectionsAsNumbers.includes(id) || selectedValues.value.some((item) => item.id === id)
      );
    };

    const toggleSelectedValue = (item) => {
      const index = selectedValues.value.findIndex((selectedItem) => selectedItem.id === item.id);
      if (index >= 0) {
        selectedValues.value.splice(index, 1);
      } else {
        if (!selectedValues.value.some((selectedItem) => selectedItem.id === item.id)) {
          selectedValues.value.push(item);
        }
      }
      emit('update:selectedValues', [...selectedValues.value]);
    };

    const removeSelectedValue = (item) => {
      selectedValues.value = selectedValues.value.filter(
        (selectedItem) => selectedItem.id !== item.id,
      );
      emit('update:selectedValues', selectedValues.value);
    };

    return {
      searchIcon,
      selectedValues,
      searchQuery,
      filteredData,
      title: props.title,
      removeSelectedValue,
      isSelected,
      toggleSelectedValue,
      selectAll,
      toggleSelectAll,
    };
  },
};
</script>
