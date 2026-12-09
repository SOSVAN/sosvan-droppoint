<template>
  <CardComponent
    class="shipment-type-card"
    :id="`shipmentType + ${arrayIndex}`"
    :cardHeight="windowWidth <= 400 ? 170 : 130"
    :isToggleBtn="true"
  >
    <template #cardContent>
      <div class="shipment-type-card-content">
        <div class="shipment-title-wrapper">
          <p class="shipment-title">{{ $t('shipment_purpose') }}</p>
        </div>
        <div class="radio-input-wrapper">
          <RadioInputComponent
            ref="radioInput"
            v-for="(item, index) in data"
            :key="index"
            :isIcon="true"
            :iconSrc="item.icon"
            :labelText="$t(item.name)"
            :value="item.value"
            :isChecked="selectedValue === item.value"
            @valueChecked="handleShipmentTypeSelection"
          />
        </div>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import RadioInputComponent from '../../../../../components/RadioInput/RadioInput.vue';
import data from './data';
import './styles.scss';

export default defineComponent({
  name: 'ShipmentType',
  components: {
    CardComponent,
    RadioInputComponent,
  },
  props: {
    shipmentType: {
      type: String,
      default: 'Personal',
    },
    arrayIndex: {
      type: Number,
    },
  },
  data() {
    return {
      data: data,
      windowWidth: window.innerWidth,
      selectedValue: this.shipmentType,
    };
  },
  emits: ['update:shipmentType'],
  mounted() {
    this.$nextTick(() => {
      window.addEventListener('resize', this.onResize);
    });
  },
  onBeforeUnmount() {
    window.removeEventListener('resize', this.onResize);
  },
  methods: {
    handleShipmentTypeSelection(value: string) {
      if (this.selectedValue !== value) {
        this.selectedValue = value;
        this.$emit('update:shipmentType', value);
      }
    },
    onResize() {
      this.windowWidth = window.innerWidth;
    },
    validateIsTypeChecked() {
      //TODO:refactor, radio button should always have default value
      return true;
    },
  },
  watch: {
    shipmentType(newVal) {
      this.selectedValue = newVal;
    },
  },
});
</script>
