<template>
  <Modal
    v-if="isModalOpen"
    @close="$emit('closeModal')"
    :headerWithBorder="true"
    :modalTitle="$t('filter_1')"
    :modalWidth="'24.563rem'"
    :modalHeight="'auto'"
    :iconSrc="'/icons/small-icons/mi_filter.svg'"
  >
    <template v-slot:body>
      <div class="fiter-modal-content">
        <p class="filter-title">{{ $t('date') }}</p>
        <div class="dates-container-wrapper">
          <div class="date-group">
            <span class="date-group-title">{{ $t('since') }}</span>
            <div class="date-container" @click="openCalendar(1, $event)">
              <span class="date-numbers">{{ filterDateFrom }}</span>
              <img :src="'/icons/small-icons/calendar-icon-small.svg'" class="date-icon" />
            </div>
            <CalendarComponent
              v-if="isFromCalendarOpened"
              @close-component="closeCalendar(1)"
              @date-selected="setFilterFromDate"
              :date="filterDateFrom"
            />
          </div>
          <div class="date-group">
            <span class="date-group-title">{{ $t('until') }}</span>
            <div class="date-container" @click="openCalendar(2, $event)">
              <span class="date-numbers">{{ filterDateTo }}</span>
              <img :src="'/icons/small-icons/calendar-icon-small.svg'" class="date-icon" />
            </div>
            <CalendarComponent
              v-if="isToCalendarOpened"
              @close-component="closeCalendar(2)"
              @date-selected="setFilterToDate"
              :isToCalendar="true"
              :date="filterDateTo"
              :fromDate="filterDateFrom"
            />
          </div>
        </div>
        <div class="filter-modal-divider"></div>
        <p class="filter-title">{{ $t('shipment_type') }}</p>
        <div class="filter-checkboxes-group" v-for="item in deliveryTypes" :key="item.type">
          <CheckBoxComponent
            :isChecked="item.isChecked"
            :id="`delivery-type-${item.type}`"
            :name="`delivery-type-${item.type}`"
            @onClick="handleDeliveryTypeChange(item)"
            class="grey-Checkbox-component"
          />
          <label class="filter-checkbox-label" :for="`delivery-type-${item.type}`">
            {{ $t(item.text) }}</label
          >
        </div>
        <div class="filter-modal-divider"></div>
        <p class="filter-title">{{ $t('status') }}</p>
        <div class="filter-statuses-checkboxes-wrapper">
          <div class="filter-checkboxes-group" v-for="item in ordersStatuses" :key="item.status">
            <CheckBoxComponent
              :isChecked="item.isChecked"
              :id="`delivery-type-${item.text}`"
              :name="`delivery-type-${item.text}`"
              @click="handleStatusCheckboxChange(item)"
              class="grey-Checkbox-component"
            />
            <label class="filter-checkbox-label" :for="`delivery-type-${item.text}`">
              {{ $t(item.text) }}</label
            >
          </div>
        </div>
        <div class="filter-modal-divider"></div>
        <div class="filter-modal-footer">
          <ButtonComponent
            v-for="(item, index) in modalButtons"
            :key="index"
            v-bind:class="item.class"
            v-on:click="handleModalButtonsClick(item.action)"
            :btnTitle="$t(item.title)"
            :btnWidth="index !== 0 ? '11.063rem' : 'fit-content'"
            :btnHeight="index !== 0 ? '2.688rem' : 'auto'"
          />
        </div>
      </div>
    </template>
  </Modal>
</template>

<script lang="ts">
import { computed, defineComponent, ref } from 'vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import CalendarComponent from '../../../../../components/calendarComponent/CalendarComponent.vue';
import CheckBoxComponent from '../../../../../components/checkBox/CheckBoxComponent.vue';
import Modal from '../../../../../components/modal/Modal.vue';
import { useStore } from 'vuex';
import { calendars, modalButtons } from './data';
import './styles.scss';
import moment from 'moment';

export default defineComponent({
  name: 'OrdersFilterModal',
  components: { Modal, ButtonComponent, CalendarComponent, CheckBoxComponent },
  props: {
    isModalOpen: {
      type: Boolean,
      default: false,
    },
  },
  emits: ['closeModal'],
  setup(props, { emit }) {
    const store = useStore();

    const calendarState = ref(calendars);
    const isFromCalendarOpened = ref(false);
    const isToCalendarOpened = ref(false);
    const filterDateFrom = ref(store.state.filter.fromDate);
    const filterDateTo = ref(store.state.filter.toDate);

    const deliveryTypes = computed(() => {
      return store.getters.getFilterDeliveryTypes;
    });
    
    const ordersStatuses = computed(() => {
      return store.getters.getAdminOrderStatuses;
    });
    const isMobileDevice = computed(() => {
      return store.getters.getIsMobileDevice;
    });
    const selectedOrderStatuses = ref(ordersStatuses);
    const filterDeliveryTypes = ref(deliveryTypes);
    const openCalendar = (id: number, event: Event) => {
      event.stopPropagation();
      switch (id) {
        case 1:
          if (isFromCalendarOpened.value) {
            isFromCalendarOpened.value = false;
            return;
          }
          isFromCalendarOpened.value = true;
          if (isToCalendarOpened.value) closeCalendar(2);
          break;
        case 2:
          if (isToCalendarOpened.value) {
            isToCalendarOpened.value = false;
            return;
          }
          isToCalendarOpened.value = true;
          if (isFromCalendarOpened.value) closeCalendar(1);
          break;
      }
    };
    const closeCalendar = (id: number) => {
      switch (id) {
        case 1:
          isFromCalendarOpened.value = false;
          break;
        case 2:
          isToCalendarOpened.value = false;
          break;
      }
    };
    const setFilterFromDate = (date: string) => {
      filterDateFrom.value = date;
      closeCalendar(1);
    };
    const setFilterToDate = (date: string) => {
      filterDateTo.value = date;
      closeCalendar(2);
    };
    const handleDeliveryTypeChange = (type: any) => {
      type.isChecked = !type.isChecked;
    };
    const handleStatusCheckboxChange = (status) => {
      status.isChecked = !status.isChecked;
    };
    const aplyOrdersFilter = async () => {
      const statuses = [];
      const deliveryTypes = [];
      const selectedStatuses = selectedOrderStatuses.value.filter(
        (item) => item.isChecked === true,
      );
      selectedStatuses.map((item) => statuses.push(item.status));
      const selectedDeliveryTypes = filterDeliveryTypes.value.filter(
        (item) => item.isChecked === true,
      );
      selectedDeliveryTypes.map((item) => deliveryTypes.push(item.type));
      const filter = {
        date_from: filterDateFrom.value,
        date_to: filterDateTo.value,
        delivery_type: deliveryTypes,
        status: statuses,
      };
      if (isMobileDevice) {
        await store.dispatch('clearMobileOrders');
        await store.dispatch('setCurrentPage', 1);
      }
      await store.dispatch('setOrdersFilter', { ...filter });
      await store.dispatch('fetchAllOrders', { filter: filter, page: 1 });
      emit('closeModal');
    };
    const restoreOrdersFilter = async () => {
      filterDateFrom.value = null;
      filterDateTo.value = null;
      selectedOrderStatuses.value.forEach((element) => {
        element.isChecked = false;
      });
      deliveryTypes.value.forEach((element) => {
        element.isChecked = false;
      });
      if (isMobileDevice) {
        await store.dispatch('clearMobileOrders');
        await store.dispatch('setCurrentPage', 1);
      }
      await store.dispatch('resetOrdersFilter');
      await store.dispatch('resetFilter');
      await store.dispatch('fetchAllOrders', { filter: {}, page: 1 });
      emit('closeModal');
    };
    const handleModalButtonsClick = (action: string) => {
      switch (action) {
        case 'restore':
          restoreOrdersFilter();
          break;
        case 'filter':
          aplyOrdersFilter();
          break;
      }
    };
    return {
      store,
      calendarState,
      modalButtons,
      deliveryTypes,
      ordersStatuses,
      handleDeliveryTypeChange,
      handleStatusCheckboxChange,
      handleModalButtonsClick,
      openCalendar,
      closeCalendar,
      isFromCalendarOpened,
      isToCalendarOpened,
      setFilterFromDate,
      setFilterToDate,
      filterDateFrom,
      filterDateTo,
    };
  },
});
</script>
