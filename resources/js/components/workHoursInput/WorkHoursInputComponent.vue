<template>
  <div class="work-hours-inputs">
    <div class="work-days-container" v-for="(day, index) in workDays" :key="index">
      <div>
        <span>{{ day.label }}</span>
        <input type="time" v-model="day.start" />
      </div>
      <div>
        <span>{{ $t('until1') }}</span>
        <input type="time" v-model="day.end" />
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, watch } from 'vue';
import './workHoursInputComponent.scss';

export default defineComponent({
  name: 'WorkHoursInputComponent',
  props: {
    initialWorkHours: {
      type: Object,
      default: () => ({ mondayFriday: '', saturday: '', sunday: '' }),
    },
  },
  emits: ['updateWorkHours'],
  setup(props, { emit }) {
    const workDays = ref([
      { label: 'I-V', start: '', end: '' },
      { label: 'VI', start: '', end: '' },
      { label: 'VII', start: '', end: '' },
    ]);

    watch(
      () => props.initialWorkHours,
      (newValue) => {
        if (newValue) {
          // split hours and minutes if work_hours not empty
          const [mondayFridayStart, mondayFridayEnd] = newValue.mondayFriday.split(' - ');
          const [saturdayStart, saturdayEnd] = newValue.saturday.split(' - ');
          const [sundayStart, sundayEnd] = newValue.sunday.split(' - ');

          //update work hours values with new values
          workDays.value[0].start = mondayFridayStart || '';
          workDays.value[0].end = mondayFridayEnd || '';
          workDays.value[1].start = saturdayStart || '';
          workDays.value[1].end = saturdayEnd || '';
          workDays.value[2].start = sundayStart || '';
          workDays.value[2].end = sundayEnd || '';
        }
      },
      { immediate: true },
    );

    //watch work hours changes
    watch(
      workDays,
      (newVal) => {
        const formattedWorkHours = {
          mondayFriday: `${newVal[0].start} - ${newVal[0].end}`,
          saturday: `${newVal[1].start} - ${newVal[1].end}`,
          sunday: `${newVal[2].start} - ${newVal[2].end}`,
        };
        emit('updateWorkHours', formattedWorkHours);
      },
      { deep: true },
    );
    return {
      workDays,
    };
  },
});
</script>

<style scoped>
.work-hours-input {
  display: flex;
  flex-direction: column;
}

.work-day {
  display: flex;
  align-items: center;
  margin-bottom: 10px;
}

.work-day span {
  margin: 0 10px;
}

input[type='time'] {
  border: 1px solid #ccc;
  padding: 5px;
  border-radius: 5px;
}
</style>
