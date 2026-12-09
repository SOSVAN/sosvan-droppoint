<template>
  <div class="work-hours-inputs" data-work-hours-form>
    <div
      v-for="day in workDays"
      :key="day.key"
      class="work-day-row"
      :class="{ 'work-day-row--closed': day.closed }"
      :data-work-day="day.key"
    >
      <span class="work-day-name">{{ $t(`dp_day_${day.key}`) }}</span>
      <label class="work-day-toggle">
        <input type="checkbox" :checked="!day.closed" @change="toggleDay(day, $event)" />
        <span>{{ day.closed ? $t('dp_day_closed') : $t('dp_day_open') }}</span>
      </label>
      <div class="work-day-times" v-if="!day.closed">
        <input type="time" v-model="day.from" :aria-label="$t('from')" />
        <span class="work-day-dash">–</span>
        <input type="time" v-model="day.to" :aria-label="$t('until1')" />
      </div>
      <div class="work-day-times work-day-times--closed" v-else>{{ $t('dp_day_closed') }}</div>
      <button
        v-if="day.key === 'monday'"
        type="button"
        class="work-day-copy"
        data-copy-weekdays
        @click="copyMondayToWeekdays"
      >
        {{ $t('dp_copy_to_weekdays') }}
      </button>
    </div>

    <div class="work-day-row work-day-row--lunch" data-work-lunch>
      <span class="work-day-name">{{ $t('dp_lunch_break') }}</span>
      <label class="work-day-toggle">
        <input type="checkbox" v-model="lunch.enabled" />
        <span>{{ lunch.enabled ? $t('dp_lunch_yes') : $t('dp_lunch_no') }}</span>
      </label>
      <div class="work-day-times" v-if="lunch.enabled">
        <input type="time" v-model="lunch.from" :aria-label="$t('from')" />
        <span class="work-day-dash">–</span>
        <input type="time" v-model="lunch.to" :aria-label="$t('until1')" />
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, reactive, ref, watch } from 'vue';
import {
  WEEKDAYS,
  WORK_DAYS,
  WorkDay,
  buildPayload,
  getDays,
  getLunch,
  toDayHours,
} from '../../helpers/workHours';
import './workHoursInputComponent.scss';

interface DayRow {
  key: WorkDay;
  closed: boolean;
  from: string;
  to: string;
}

export default defineComponent({
  name: 'WorkHoursInputComponent',
  props: {
    initialWorkHours: {
      type: [Object, String],
      default: () => ({}),
    },
  },
  emits: ['updateWorkHours'],
  setup(props, { emit }) {
    const workDays = ref<DayRow[]>(
      WORK_DAYS.map((key) => ({ key, closed: false, from: '', to: '' })),
    );
    const lunch = reactive({ enabled: false, from: '12:00', to: '13:00' });
    let lastEmitted = '';

    const currentPayload = () => {
      const days = {} as Record<WorkDay, DayRow>;
      workDays.value.forEach((day) => {
        days[day.key] = day;
      });
      return buildPayload(days, lunch);
    };

    // Užpildome formą iš išsaugotų duomenų (naujas arba senas I–V / VI / VII formatas)
    watch(
      () => props.initialWorkHours,
      (value) => {
        if (value && JSON.stringify(value) === lastEmitted) {
          return;
        }

        const days = getDays(value);
        workDays.value.forEach((day) => {
          const hours = toDayHours(days[day.key]);
          day.closed = hours.closed;
          day.from = hours.from;
          day.to = hours.to;
        });

        const lunchValue = getLunch(value);
        lunch.enabled = !!lunchValue;
        if (lunchValue) {
          const [from, to] = lunchValue.split(' - ');
          lunch.from = from;
          lunch.to = to;
        }
      },
      { immediate: true },
    );

    watch(
      [workDays, lunch],
      () => {
        const payload = currentPayload();
        lastEmitted = JSON.stringify(payload);
        emit('updateWorkHours', payload);
      },
      { deep: true },
    );

    const toggleDay = (day: DayRow, event: Event) => {
      day.closed = !(event.target as HTMLInputElement).checked;
      if (!day.closed && !day.from && !day.to) {
        day.from = '09:00';
        day.to = '18:00';
      }
    };

    const copyMondayToWeekdays = () => {
      const monday = workDays.value[0];
      workDays.value.forEach((day) => {
        if (day.key !== 'monday' && WEEKDAYS.includes(day.key)) {
          day.closed = monday.closed;
          day.from = monday.from;
          day.to = monday.to;
        }
      });
    };

    return {
      workDays,
      lunch,
      toggleDay,
      copyMondayToWeekdays,
    };
  },
});
</script>
