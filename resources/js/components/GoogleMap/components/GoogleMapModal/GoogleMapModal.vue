<template>
  <ModalComponent
    v-if="isModalShowing"
    @close="$emit('closeModal')"
    :modalWidth="'20rem'"
    :modalHeight="'24.25rem'"
    :modal-title-wihout-border="true"
  >
    <template v-slot:header>
      <h3 class="title">{{ objectData[arrIndex]?.title }}</h3>
    </template>
    <template v-slot:body>
      <div class="modal-body-wrapper">
        <div class="icon-text-wrapper">
          <img src="/icons/location-icon.svg" alt="clock" />
          <p class="main-paragraph">{{ $t('address') }}:</p>
        </div>
        <p class="paragraph address">{{ objectData[arrIndex]?.address }}</p>
        <div class="icon-text-wrapper">
          <img src="/icons/clock-icon.svg" alt="clock" />
          <p class="main-paragraph">{{ $t('work_hours') }}:</p>
        </div>
        <div class="work-hours-container">
          <div class="work-hours-wrapper">
            <p class="main-paragraph">I-V</p>
            <p class="paragraph">{{ getWorkHours('mondayFriday') }}</p>
          </div>
          <div class="work-hours-wrapper">
            <p class="main-paragraph">VI</p>
            <p class="paragraph">{{ getWorkHours('saturday') }}</p>
          </div>
          <div class="work-hours-wrapper">
            <p class="main-paragraph">VII</p>
            <p class="paragraph">{{ getWorkHours('sunday') }}</p>
          </div>
        </div>
        <div class="contact-info">
          <img src="/icons/phone-icon.svg" alt="clock" />
          <div class="contact-wrapper">
            <p class="main-paragraph">{{ $t('tel_nr_short') }}:</p>
            <p class="paragraph">
              {{ objectData[arrIndex]?.phone }}
            </p>
          </div>
        </div>
      </div>
    </template>
    <template v-slot:button>
      <div class="button-wrapper">
        <ButtonComponent v-on:click="handleChooseLocation" class="confirm-button">
          <template #btnContent>{{ $t('select1') }}</template>
        </ButtonComponent>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import ModalComponent from '../../../modal/Modal.vue';
import ButtonComponent from '../../../button/ButtonComponent.vue';
import ObjectData from './types';
import './styles.scss';
export default defineComponent({
  name: 'GoogleMapModal',
  components: {
    ModalComponent,
    ButtonComponent,
  },
  props: {
    isModalShowing: {
      type: Boolean,
    },
    arrIndex: {
      type: Number,
    },
    objectData: {
      type: Array as () => ObjectData[],
    },
  },
  emits: ['closeModal', 'selectDropPoint'],
  data() {
    return {};
  },
  methods: {
    handleChooseLocation() {
      this.$emit('selectDropPoint', {
        id: this.objectData[this.arrIndex].id,
        name: this.objectData[this.arrIndex].address,
      });
    },
    getWorkHours(day) {
      if (!this.objectData[this.arrIndex]?.work_hours) {
        return this.$t('not_specified');
      }
      
      const workHours = this.objectData[this.arrIndex].work_hours[day];
      
      if (!workHours) {
        return this.$t('not_specified');
      }
      
      // If workHours is a string (drop_point format), return it directly
      if (typeof workHours === 'string') {
        return workHours;
      }
      
      // If workHours is an object (udrop format), format it
      if (typeof workHours === 'object') {
        // If closed, return dash or closed message
        if (workHours.closed === true) {
          return '-';
        }
        
        // If both from and to exist, format as "from - to"
        if (workHours.from && workHours.to) {
          return `${workHours.from} - ${workHours.to}`;
        }
        
        // If only one exists, return it
        if (workHours.from) {
          return workHours.from;
        }
        
        if (workHours.to) {
          return workHours.to;
        }
        
        // If object but no valid data, return not specified
        return this.$t('not_specified');
      }
      
      // Fallback
      return this.$t('not_specified');
    },
  },
});
</script>
