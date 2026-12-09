<template>
  <ModalComponent
    v-if="isModalShowing"
    @close="$emit('closeModal')"
    :modalWidth="'26rem'"
    :modalHeight="'auto'"
    :modal-title-wihout-border="true"
    additionalClass="drop-point-map-modal"
  >
    <template v-slot:body>
      <DropPointCard v-if="currentPoint" :point="currentPoint" :show-phone="true">
        <template #actions>
          <div class="button-wrapper">
            <ButtonComponent v-on:click="handleChooseLocation" class="confirm-button">
              <template #btnContent>{{ $t('select1') }}</template>
            </ButtonComponent>
          </div>
        </template>
      </DropPointCard>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import ModalComponent from '../../../modal/Modal.vue';
import ButtonComponent from '../../../button/ButtonComponent.vue';
import DropPointCard from '../../../DropPointCard/DropPointCard.vue';
import ObjectData from './types';
import './styles.scss';
export default defineComponent({
  name: 'GoogleMapModal',
  components: {
    ModalComponent,
    ButtonComponent,
    DropPointCard,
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
  computed: {
    currentPoint() {
      const point = this.objectData?.[this.arrIndex];
      if (!point) {
        return null;
      }
      return {
        id: point.id,
        address: point.address,
        city_name: point.city_name,
        user_name: point.title,
        user_phone: point.phone,
        work_hours: point.work_hours,
        accepted_shipment_types: point.accepted_shipment_types,
        photo: point.photo,
      };
    },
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
