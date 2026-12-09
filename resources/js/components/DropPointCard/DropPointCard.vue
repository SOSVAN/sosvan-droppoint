<template>
  <article class="dp-card" data-drop-point-card>
    <div class="dp-card__photo">
      <img v-if="point.photo && !photoFailed" :src="point.photo" :alt="title" @error="photoFailed = true" />
      <div v-else class="dp-card__photo-placeholder">
        <svg viewBox="0 0 32 32" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3.5 27 9.2v13.6L16 28.5 5 22.8V9.2L16 3.5Z" /><path d="M5 9.2 16 15l11-5.8" /><path d="M16 15v13.5" /><path d="m10.5 6.4 11 5.8v4.3" /></svg>
        <span>SOSVAN<br />{{ $t('dp_parcel_point') }}</span>
      </div>
      <button v-if="closable" type="button" class="dp-card__close" :aria-label="$t('close')" @click="$emit('close')">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M3 3l12 12M15 3 3 15" /></svg>
      </button>
    </div>

    <div class="dp-card__body">
      <h3 class="dp-card__title">{{ title }}</h3>

      <div class="dp-card__row">
        <svg class="dp-card__icon" viewBox="0 0 24 24" fill="#E30613"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.6A2.6 2.6 0 1 1 12 6.4a2.6 2.6 0 0 1 0 5.2Z" /></svg>
        <div>
          <p class="dp-card__address">{{ point.address }}</p>
          <p class="dp-card__city" v-if="point.city_name">{{ point.city_name }}</p>
        </div>
      </div>

      <div class="dp-card__row">
        <svg class="dp-card__icon" viewBox="0 0 24 24" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
        <div class="dp-card__hours">
          <p class="dp-card__label">{{ $t('work_hours') }}</p>
          <template v-if="hasHours">
            <div class="dp-card__hours-line" v-for="group in groups" :key="group.label">
              <span>{{ group.label }}</span>
              <span>{{ formatHours(group.hours) }}</span>
            </div>
            <div class="dp-card__hours-line dp-card__hours-line--lunch" v-if="lunch">
              <span>{{ $t('dp_lunch_break') }}</span>
              <span>{{ lunch.replace(' - ', ' – ') }}</span>
            </div>
          </template>
          <p v-else class="dp-card__muted">{{ $t('not_specified') }}</p>
        </div>
      </div>

      <div class="dp-card__row" v-if="showPhone && point.user_phone">
        <svg class="dp-card__icon" viewBox="0 0 24 24" fill="#111827"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.1 21 3 13.9 3 5a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1L6.6 10.8Z" /></svg>
        <a class="dp-card__phone" :href="`tel:${point.user_phone}`">{{ point.user_phone }}</a>
      </div>

      <div class="dp-card__row dp-card__row--last">
        <img class="dp-card__icon" src="/icons/shipment-standard.svg" alt="" />
        <div>
          <p class="dp-card__label">{{ $t('dp_accepted_shipments') }}</p>
          <div class="dp-card__chips">
            <span class="dp-card__chip" v-for="type in shipmentTypes" :key="type.value" :data-shipment-type="type.value">
              <img :src="type.icon" alt="" />
              {{ $t(type.label) }}
            </span>
          </div>
        </div>
      </div>

      <slot name="actions"></slot>
    </div>
  </article>
</template>

<script lang="ts">
import { computed, defineComponent, PropType, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { CLOSED, getGroups, getLunch, hasWorkHours } from '../../helpers/workHours';
import './styles.scss';

export interface DropPointCardData {
  id?: number;
  address: string;
  city_name?: string | null;
  user_name?: string | null;
  user_phone?: string | null;
  work_hours?: unknown;
  accepted_shipment_types?: string[] | null;
  photo?: string | null;
}

const SHIPMENT_TYPES = [
  { value: 'standard', label: 'dp_shipments_standard', icon: '/icons/shipment-standard.svg' },
  { value: 'non_standard', label: 'dp_shipments_non_standard', icon: '/icons/shipment-non-standard.svg' },
];

export default defineComponent({
  name: 'DropPointCard',
  props: {
    point: {
      type: Object as PropType<DropPointCardData>,
      required: true,
    },
    closable: {
      type: Boolean,
      default: false,
    },
    showPhone: {
      type: Boolean,
      default: false,
    },
  },
  emits: ['close'],
  setup(props) {
    const { t } = useI18n();
    const photoFailed = ref(false);

    watch(
      () => props.point?.photo,
      () => {
        photoFailed.value = false;
      },
    );

    const title = computed(() => {
      const name = (props.point?.user_name || '').trim();
      return name || `SOSVAN ${t('dp_parcel_point').toLowerCase()}`;
    });

    const groups = computed(() => getGroups(props.point?.work_hours));
    const lunch = computed(() => getLunch(props.point?.work_hours));
    const hasHours = computed(() => hasWorkHours(props.point?.work_hours));

    const shipmentTypes = computed(() => {
      const accepted = props.point?.accepted_shipment_types;
      const selected = SHIPMENT_TYPES.filter((type) => (accepted || []).includes(type.value));
      return selected.length ? selected : [SHIPMENT_TYPES[0]];
    });

    const formatHours = (hours: string | null) => {
      if (hours === CLOSED) {
        return t('dp_day_closed');
      }
      return hours || t('not_specified');
    };

    return { photoFailed, title, groups, lunch, hasHours, shipmentTypes, formatHours };
  },
});
</script>
