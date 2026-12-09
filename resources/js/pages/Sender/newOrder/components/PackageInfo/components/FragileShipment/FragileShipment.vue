<template>
  <div class="checkbox-wrapper">
    <CheckboxComponent
      :id="'fragileShipmentCheckbox'"
      @onClick="handleCheckboxChecked"
      :isChecked="isChecked"
      class="grey-Checkbox-component"
    >
      <template v-slot:checkbox-text>
        {{ $t('fragile_shipment') }}
      </template>
    </CheckboxComponent>
    <!-- <div class="info-icon-wrapper" @click="handleOpenModal">
      <img src="/icons/small-icons/questionmark-small.svg" />
    </div> -->
  </div>
  <!-- <FragileShipmentModal :showModal="isModalOpen" @closeModal="handleCloseModal" /> -->
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import CheckboxComponent from '../../../../../../../components/checkBox/CheckBoxComponent.vue';
import FragileShipmentModal from '../FragileShipmentModal/FragileShipmentModal.vue';
import './style.scss';

export default defineComponent({
  name: 'FragileShipment',
  components: { CheckboxComponent, FragileShipmentModal },
  emits: ['isChecked'],
  data() {
    return {
      isModalOpen: false,
      isChecked: this.initialCheckedState,
    };
  },
  watch: {
    initialCheckedState(newValue) {
      this.isChecked = newValue;
    },
  },
  props: {
    arrayIndex: {
      type: Number,
    },
    initialCheckedState: Boolean,
  },
  methods: {
    handleCheckboxChecked(event: Event) {
      if (this.selectedValue !== (event.target as HTMLInputElement).checked) {
        this.selectedValue = (event.target as HTMLInputElement).checked;
      }
      this.$emit('isChecked', this.arrayIndex, this.selectedValue);
    },
    handleOpenModal() {
      this.isModalOpen = true;
    },
    handleCloseModal() {
      this.isModalOpen = false;
    },
  },
});
</script>
