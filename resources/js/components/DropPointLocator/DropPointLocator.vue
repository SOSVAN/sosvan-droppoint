<template>
  <section class="dp-locator" data-drop-point-locator>
    <header class="dp-locator__header">
      <h2>{{ $t('dp_loc_title') }}</h2>
      <p>{{ $t('dp_loc_subtitle') }}</p>
    </header>

    <div
      v-for="row in rows"
      :key="row.key"
      class="dp-locator__row"
      :class="{
        'dp-locator__row--active': activeRow === row.key,
        'dp-locator__row--done': isRowDone(row.key),
      }"
      :data-locator-row="row.key"
    >
      <p v-if="row.key === 'address'" class="dp-locator__or"><span>{{ $t('dp_loc_or') }}</span></p>

      <label class="dp-locator__label" :for="`dp-locator-input-${row.key}`">
        <span class="dp-locator__step" aria-hidden="true">
          <svg v-if="isRowDone(row.key)" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m3.5 8.5 3 3 6-7" /></svg>
          <img v-else :src="row.icon" alt="" />
        </span>
        <span>
          <strong>{{ $t(row.title) }}</strong>
          <small>{{ $t(row.hint) }}</small>
        </span>
      </label>

      <!-- Pasirinktas punktas -->
      <div v-if="row.key !== 'address' && state[row.key].selected" class="dp-locator__chosen" :data-locator-chosen="row.key">
        <div>
          <strong>{{ pointTitle(state[row.key].selected) }}</strong>
          <span>{{ pointAddress(state[row.key].selected) }}</span>
          <span v-if="state[row.key].selected.distance !== null" class="dp-locator__distance">
            {{ formatDistance(state[row.key].selected.distance) }}
          </span>
        </div>
        <button type="button" class="dp-locator__link" @click="clearSelection(row.key)">{{ $t('dp_loc_change') }}</button>
      </div>

      <template v-else>
        <div class="dp-locator__field">
          <svg class="dp-locator__field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
          <input
            :id="`dp-locator-input-${row.key}`"
            :ref="(el) => setInputRef(row.key, el)"
            type="text"
            autocomplete="off"
            :placeholder="$t(row.key === 'dropoff' ? 'dp_loc_placeholder' : 'dp_loc_placeholder_recipient')"
            v-model="state[row.key].query"
            @focus="activeRow = row.key"
            @input="handleInput(row.key)"
            @keydown.enter.prevent="searchTypedAddress(row.key)"
          />
          <button
            v-if="row.key !== 'address' && canGeolocate"
            type="button"
            class="dp-locator__locate"
            :title="$t('dp_loc_use_location')"
            :aria-label="$t('dp_loc_use_location')"
            @click="useMyLocation(row.key)"
          >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="3.2" /><circle cx="12" cy="12" r="7.5" /><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22" /></svg>
          </button>
        </div>

        <p v-if="state[row.key].error" class="dp-locator__message dp-locator__message--error" role="alert" :data-locator-error="row.key">
          {{ $t(state[row.key].error) }}
          <template v-if="state[row.key].error === 'dp_loc_cities_only'">
            <br /><span>{{ $t('dp_loc_cities_only_hint') }}</span>
          </template>
        </p>

        <p v-if="row.key === 'address' && state.address.valid" class="dp-locator__message dp-locator__message--ok" data-locator-address-ok>
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m3.5 8.5 3 3 6-7" /></svg>
          {{ $t('dp_loc_address_ok') }}: {{ state.address.city }}
        </p>
        <p v-if="row.key === 'address' && state.address.valid" class="dp-locator__message dp-locator__message--note" data-locator-apartment-note>
          {{ $t('dp_loc_apartment_next') }}
        </p>

        <!-- Artimiausi punktai -->
        <div v-if="row.key !== 'address' && state[row.key].results.length" class="dp-locator__results" :data-locator-results="row.key">
          <p class="dp-locator__results-title">{{ $t('dp_loc_nearest') }}</p>
          <ul>
            <li v-for="point in state[row.key].results" :key="point.id" :data-locator-result="point.id">
              <button type="button" class="dp-locator__result-info" @click="$emit('focus-point', point)" :title="$t('dp_loc_show_on_map')">
                <span class="dp-locator__result-top">
                  <strong>{{ pointTitle(point) }}</strong>
                  <span class="dp-locator__distance">{{ formatDistance(point.distance) }}</span>
                </span>
                <span class="dp-locator__result-address">{{ pointAddress(point) }}</span>
                <span class="dp-locator__result-hours" v-if="todayHours(point)">{{ $t('dp_loc_today') }}: {{ todayHours(point) }}</span>
              </button>
              <button type="button" class="dp-locator__select" @click="selectPoint(row.key, point)">{{ $t('dp_loc_select') }}</button>
            </li>
          </ul>
        </div>
      </template>
    </div>

    <footer class="dp-locator__footer">
      <button type="button" class="dp-locator__continue" :disabled="!canContinue" data-locator-continue @click="continueOrder">
        <span>{{ $t('dp_loc_continue') }}</span>
        <svg width="18" height="18" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 3 5 5-5 5" /></svg>
      </button>
      <p v-if="!canContinue" class="dp-locator__footer-hint">{{ $t('dp_loc_continue_hint') }}</p>
    </footer>
  </section>
</template>

<script lang="ts">
import { computed, defineComponent, onBeforeUnmount, onMounted, PropType, reactive, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import { addressForm, droppointForm } from '../../constants/orderForms';
import { distanceKm, formatDistance as formatKm, isAddressDeliveryCity } from '../../helpers/deliveryCities';
import { CLOSED, getDays } from '../../helpers/workHours';
import { routesConst } from '../../routes';
import { DeliveryTypes } from '../../store/sender/types';
import './styles.scss';

declare const google: any;

type PointRow = 'dropoff' | 'pickup';
type RowKey = PointRow | 'address';

interface LocatorPoint {
  id: number;
  city: number;
  city_name?: string | null;
  address: string;
  type?: string | null;
  user_name?: string | null;
  work_hours?: unknown;
  coordinates?: { latitude: string | number; longitude: string | number } | null;
  distance?: number | null;
}

const MAX_RESULTS = 5;
const DAY_KEYS = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

export default defineComponent({
  name: 'DropPointLocator',
  props: {
    points: {
      type: Array as PropType<LocatorPoint[]>,
      default: () => [],
    },
  },
  emits: ['located', 'focus-point', 'selection-changed'],
  setup(props, { emit, expose }) {
    const { t, locale } = useI18n();
    const store = useStore();
    const router = useRouter();

    const rows: { key: RowKey; title: string; hint: string; icon: string }[] = [
      { key: 'dropoff', title: 'dp_loc_dropoff', hint: 'dp_loc_dropoff_hint', icon: '/icons/shipment-standard.svg' },
      { key: 'pickup', title: 'dp_loc_pickup', hint: 'dp_loc_pickup_hint', icon: '/icons/dp-store.svg' },
      { key: 'address', title: 'dp_loc_address', hint: 'dp_loc_address_hint', icon: '/icons/dp-home.svg' },
    ];

    const activeRow = ref<RowKey>('dropoff');
    const state = reactive({
      dropoff: { query: '', error: '', results: [] as LocatorPoint[], selected: null as LocatorPoint | null },
      pickup: { query: '', error: '', results: [] as LocatorPoint[], selected: null as LocatorPoint | null },
      address: { query: '', error: '', valid: false, address: '', apartment: '', city: '', zip_code: '' },
    });

    const inputs: Partial<Record<RowKey, HTMLInputElement>> = {};
    const autocompletes: Partial<Record<RowKey, any>> = {};
    let retryTimer: ReturnType<typeof setTimeout> | null = null;

    const canGeolocate = typeof navigator !== 'undefined' && 'geolocation' in navigator;

    const pointTitle = (point: LocatorPoint) =>
      (point.user_name || '').trim() || `SOSVAN ${t('dp_parcel_point').toLowerCase()}`;

    const pointAddress = (point: LocatorPoint) =>
      [point.address, point.city_name].filter(Boolean).join(', ');

    const formatDistance = (km: number | null | undefined) =>
      km === null || km === undefined ? '' : formatKm(km, locale.value);

    const todayHours = (point: LocatorPoint): string => {
      const hours = getDays(point.work_hours)[DAY_KEYS[new Date().getDay()]];
      if (!hours) {
        return '';
      }
      return hours === CLOSED ? t('dp_day_closed') : hours.replace(' - ', '–');
    };

    const isRowDone = (key: RowKey) =>
      key === 'address' ? state.address.valid : !!state[key].selected;

    const canContinue = computed(
      () => !!state.dropoff.selected || !!state.pickup.selected || state.address.valid,
    );

    const nearestPoints = (location: { lat: number; lng: number }): LocatorPoint[] =>
      props.points
        .filter((point) => point.type !== 'udrop' && point.coordinates?.latitude && point.coordinates?.longitude)
        .map((point) => ({
          ...point,
          distance: distanceKm(location, {
            lat: parseFloat(String(point.coordinates.latitude)),
            lng: parseFloat(String(point.coordinates.longitude)),
          }),
        }))
        .sort((a, b) => a.distance - b.distance)
        .slice(0, MAX_RESULTS);

    const showNearest = (key: PointRow, location: { lat: number; lng: number }) => {
      const results = nearestPoints(location);
      state[key].results = results;
      state[key].error = results.length ? '' : 'dp_loc_no_points';
      emit('located', { row: key, location, nearest: results });
    };

    const clearAddressRow = () => {
      Object.assign(state.address, { query: '', error: '', valid: false, address: '', apartment: '', city: '', zip_code: '' });
    };

    const clearPickupRow = () => {
      Object.assign(state.pickup, { query: '', error: '', results: [], selected: null });
    };

    const applyAddressPlace = (place: any) => {
      const parts = { street: '', number: '', apartment: '', city: '', zip_code: '' };
      (place.address_components || []).forEach((component: any) => {
        const types: string[] = component.types || [];
        if (types.includes('route')) parts.street = component.short_name;
        else if (types.includes('street_number')) parts.number = component.short_name;
        else if (types.includes('subpremise')) parts.apartment = component.short_name;
        else if (types.includes('locality')) parts.city = component.long_name;
        else if (types.includes('postal_code')) parts.zip_code = component.long_name;
      });

      state.address.valid = false;
      if (!isAddressDeliveryCity(parts.city)) {
        state.address.error = 'dp_loc_cities_only';
        return;
      }
      if (!parts.street || !parts.number) {
        state.address.error = 'dp_loc_need_house_number';
        return;
      }

      // adresas ir atsiėmimas punkte – vienas kito alternatyvos
      clearPickupRow();
      Object.assign(state.address, {
        error: '',
        valid: true,
        address: `${parts.street} ${parts.number}`.trim(),
        apartment: parts.apartment,
        city: parts.city,
        zip_code: parts.zip_code,
      });
      state.address.query = [state.address.address, parts.city].join(', ');
      emit('selection-changed');
    };

    const handlePlace = (key: RowKey, place: any) => {
      if (!place || !place.geometry || !place.geometry.location) {
        state[key].error = 'dp_loc_pick_from_list';
        return;
      }
      if (key === 'address') {
        applyAddressPlace(place);
        return;
      }
      showNearest(key, { lat: place.geometry.location.lat(), lng: place.geometry.location.lng() });
    };

    const attachAutocomplete = (key: RowKey) => {
      const input = inputs[key];
      if (!input || autocompletes[key] === input) {
        return;
      }
      const autocomplete = new google.maps.places.Autocomplete(input, {
        componentRestrictions: { country: 'lt' },
        fields: ['geometry', 'address_components', 'formatted_address'],
        types: key === 'address' ? ['address'] : ['geocode'],
      });
      autocomplete.addListener('place_changed', () => handlePlace(key, autocomplete.getPlace()));
      autocompletes[key] = input;
    };

    const attachAll = () => {
      if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
        retryTimer = setTimeout(attachAll, 300);
        return;
      }
      rows.forEach((row) => attachAutocomplete(row.key));
    };

    const setInputRef = (key: RowKey, el: any) => {
      if (el) {
        inputs[key] = el as HTMLInputElement;
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
          attachAutocomplete(key);
        }
      } else {
        delete inputs[key];
        delete autocompletes[key];
      }
    };

    const handleInput = (key: RowKey) => {
      state[key].error = '';
      if (key === 'address') {
        state.address.valid = false;
      } else if (!state[key].query) {
        state[key].results = [];
      }
    };

    // Enter be pasirinkimo iš sąrašo – bandome surasti įrašytą adresą
    const searchTypedAddress = (key: RowKey) => {
      const query = state[key].query.trim();
      if (!query || typeof google === 'undefined' || !google.maps.Geocoder) {
        return;
      }
      new google.maps.Geocoder().geocode(
        { address: query, componentRestrictions: { country: 'lt' } },
        (results: any[], status: string) => {
          if (status === 'OK' && results && results[0]) {
            handlePlace(key, results[0]);
          } else {
            state[key].error = 'dp_loc_pick_from_list';
          }
        },
      );
    };

    const useMyLocation = (key: PointRow) => {
      activeRow.value = key;
      navigator.geolocation.getCurrentPosition(
        (position) => {
          state[key].query = t('dp_loc_my_location');
          showNearest(key, { lat: position.coords.latitude, lng: position.coords.longitude });
        },
        () => {
          state[key].error = 'dp_loc_location_failed';
        },
        { enableHighAccuracy: false, timeout: 8000 },
      );
    };

    const selectPoint = (key: PointRow, point: LocatorPoint) => {
      const known = state[key].results.find((item) => item.id === point.id);
      state[key].selected = { ...point, distance: known?.distance ?? point.distance ?? null };
      state[key].error = '';
      if (key === 'pickup') {
        clearAddressRow();
      }
      activeRow.value = key === 'dropoff' && !state.pickup.selected && !state.address.valid ? 'pickup' : key;
      emit('selection-changed');
    };

    const clearSelection = (key: PointRow) => {
      state[key].selected = null;
      activeRow.value = key;
      emit('selection-changed');
    };

    const continueOrder = async () => {
      if (!canContinue.value) {
        return;
      }
      const type = state.address.valid ? DeliveryTypes.ADDRESS : DeliveryTypes.DROP_POINT;
      const form: Record<string, any> = { ...(type === DeliveryTypes.ADDRESS ? addressForm : droppointForm), images: [] };
      form.delivery_type = type;

      const from = state.dropoff.selected;
      if (from) {
        form.pickup_city_id = from.city;
        form.pickup_city_name = from.city_name || '';
        form.pickup_id = from.id;
        form.pickup_name = from.address;
      }

      const to = state.pickup.selected;
      if (type === DeliveryTypes.ADDRESS) {
        form.delivery_city_name = state.address.city;
        form.drop_off_address = state.address.address;
        form.drop_off_apartment = state.address.apartment;
        form.drop_off_zip_code = state.address.zip_code;
      } else if (to) {
        form.delivery_city_id = to.city;
        form.delivery_city_name = to.city_name || '';
        form.drop_off_id = to.id;
        form.drop_off_name = to.address;
        form.droppoint_type = to.type || 'drop_point';
      }

      await store.dispatch('resetOrderData');
      await store.dispatch('setDeliveryType', type);
      store.getters.getSenderOrderData.push(form);
      // Pristatant adresu forma atsidaro ties buto numerio lauku.
      router.push({
        name: routesConst.SenderUnauthorizedNewOrder,
        query: type === DeliveryTypes.ADDRESS ? { focus: 'apartment' } : undefined,
      });
    };

    onMounted(attachAll);
    onBeforeUnmount(() => {
      if (retryTimer) clearTimeout(retryTimer);
    });

    expose({ selectPoint });

    return {
      rows,
      activeRow,
      state,
      canGeolocate,
      canContinue,
      pointTitle,
      pointAddress,
      formatDistance,
      todayHours,
      isRowDone,
      setInputRef,
      handleInput,
      searchTypedAddress,
      useMyLocation,
      selectPoint,
      clearSelection,
      continueOrder,
    };
  },
});
</script>
