<template>
  <div class="driver-advertisements-filter-modal">
    <div class="modal-overlay" @click="$emit('close')"></div>
    <div class="modal-content">
      <div class="modal-header">
        <h3>{{ $t('filter') }}</h3>
        <button @click="$emit('close')" class="close-btn">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div class="modal-body">
        <div class="filter-grid">
          <!-- Iš kokio miesto -->
          <div class="filter-item">
            <label>{{ $t('from_city') }}</label>
            <select v-model="filters.pickupCity" class="filter-select">
              <option value="">{{ $t('all_cities') }}</option>
              <option v-for="city in cities" :key="city.id" :value="city.id">
                {{ city.name }}
              </option>
            </select>
          </div>

          <!-- Į kokį miestą -->
          <div class="filter-item">
            <label>{{ $t('to_city') }}</label>
            <select v-model="filters.deliveryCity" class="filter-select">
              <option value="">{{ $t('all_cities') }}</option>
              <option v-for="city in cities" :key="city.id" :value="city.id">
                {{ city.name }}
              </option>
            </select>
          </div>

          <!-- Iš kur paimti -->
          <div class="filter-item">
            <label>{{ $t('pickup_from') }}</label>
            <select v-model="filters.pickupType" class="filter-select">
              <option value="">{{ $t('all_types') }}</option>
              <option value="office">{{ $t('office') }}</option>
              <option value="drop_point">{{ $t('drop_point') }}</option>
            </select>
          </div>

          <!-- Į kur pristatyti -->
          <div class="filter-item">
            <label>{{ $t('deliver_to') }}</label>
            <select v-model="filters.deliveryType" class="filter-select">
              <option value="">{{ $t('all_types') }}</option>
              <option value="drop_point">{{ $t('drop_point') }}</option>
              <option value="udrop">{{ $t('udrop') }}</option>
              <option value="address">{{ $t('address') }}</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button @click="clearFilters" class="btn-clear">
          {{ $t('clear_filter') }}
        </button>
        <button @click="applyFilters" class="btn-apply">
          {{ $t('apply_filter') }}
        </button>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, computed } from 'vue';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'DriverAdvertisementsFilterModal',
  props: {
    initialFilters: {
      type: Object,
      default: () => ({
        pickupCity: '',
        deliveryCity: '',
        pickupType: '',
        deliveryType: ''
      })
    }
  },
  emits: ['close', 'filter'],
  setup(props, { emit }) {
    const { t } = useI18n();
    const store = useStore();

    const filters = ref({
      pickupCity: props.initialFilters.pickupCity || '',
      deliveryCity: props.initialFilters.deliveryCity || '',
      pickupType: props.initialFilters.pickupType || '',
      deliveryType: props.initialFilters.deliveryType || ''
    });

    const cities = computed(() => store.getters.getCities || []);

    const clearFilters = () => {
      filters.value = {
        pickupCity: '',
        deliveryCity: '',
        pickupType: '',
        deliveryType: ''
      };
    };

    const applyFilters = () => {
      emit('filter', { ...filters.value });
      emit('close');
    };

    return {
      filters,
      cities,
      clearFilters,
      applyFilters
    };
  }
});
</script>

<style scoped>
.driver-advertisements-filter-modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
}

.modal-content {
  position: relative;
  background: white;
  border-radius: 12px;
  width: 90%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 24px;
  border-bottom: 1px solid #e5e7eb;
}

.modal-header h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
  color: #111827;
}

.close-btn {
  background: none;
  border: none;
  font-size: 18px;
  color: #6b7280;
  cursor: pointer;
  padding: 4px;
  border-radius: 4px;
  transition: background-color 0.2s;
}

.close-btn:hover {
  background-color: #f3f4f6;
}

.modal-body {
  padding: 24px;
}

.filter-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.filter-item {
  display: flex;
  flex-direction: column;
}

.filter-item label {
  font-weight: 500;
  color: #374151;
  margin-bottom: 8px;
  font-size: 14px;
}

.filter-select {
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 14px;
  background-color: white;
  transition: border-color 0.2s;
}

.filter-select:focus {
  outline: none;
  border-color: #ef4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  padding: 20px 24px;
  border-top: 1px solid #e5e7eb;
}

.btn-clear, .btn-apply {
  padding: 10px 20px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  border: none;
}

.btn-clear {
  background-color: #f3f4f6;
  color: #374151;
}

.btn-clear:hover {
  background-color: #e5e7eb;
}

.btn-apply {
  background-color: #ef4444;
  color: white;
}

.btn-apply:hover {
  background-color: #dc2626;
}

@media (max-width: 768px) {
  .filter-grid {
    grid-template-columns: 1fr;
  }
  
  .modal-content {
    width: 95%;
    margin: 20px;
  }
}
</style>
