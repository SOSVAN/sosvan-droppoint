<template>
  <teleport to="body">
    <div class="filter-orders-component">
      <div class="filter-orders-bg" @click="closeFilter"></div>
      <div class="filter-orders-container">
        <div class="filter-orders-container-header">
          <div class="filter-title">
            <i class="fas fa-sliders-h"></i>
            <p>{{ $t('filter_1') }}</p>
          </div>
          <i class="fa-solid fa-x" @click="closeFilter"></i>
        </div>
        <div class="filter-orders-content">
          <div class="date-container">
            <span class="title">{{ $t('date') }}</span>
            <div class="date-groups">
              <div class="date-group">
                <span class="date-group-title">{{ $t('since') }}</span>
                <div class="date-input" @click="openCalendar(1, $event)">
                  <span class="date-numbers">{{ fromDate }}</span>
                  <img :src="CalendarIcon" />
                </div>
                <CalendarComponent
                  v-if="isFromCalendarOpened"
                  @close-component="closeCalendar(1)"
                  @date-selected="setFromDate"
                  :date="fromDate"
                />
              </div>
              <div class="date-group">
                <span class="date-group-title">{{ $t('until') }}</span>
                <div class="date-input" @click="openCalendar(2, $event)">
                  <span class="date-numbers">{{ toDate }}</span>
                  <img :src="CalendarIcon" />
                </div>
                <CalendarComponent
                  v-if="isToCalendarOpened"
                  @close-component="closeCalendar(2)"
                  @date-selected="setToDate"
                  :isToCalendar="true"
                  :date="toDate"
                  :fromDate="fromDate"
                />
              </div>
            </div>
          </div>
          <div class="shipment-types-container">
            <span class="title">{{ $t('shipment_type') }}</span>

            <div
              class="shipment-types-checkboxes-group"
              v-for="item in deliveryTypes"
              :key="item.type"
            >
              <CheckBoxComponent
                :isChecked="item.isChecked"
                :id="`delivery-type-${item.type}`"
                :name="`delivery-type-${item.type}`"
                @onClick="handleDeliveryTypeChange(item)"
                class="grey-Checkbox-component"
              />
              <label :for="`delivery-type-${item.type}`">
                {{
                  item.type == 'address'
                    ? $t('from_drop_point_to_address')
                    : $t('from_drop_point_to_drop_point') && item.type == 'drop_point'
                    ? $t('from_drop_point_to_drop_point')
                    : $t('from_drop_point_to_address')
                }}</label
              >
            </div>
          </div>
          <div class="order-status-container">
            <span class="title">{{ $t('status') }}</span>
            <div class="order-status-checkboxes">
              <div
                class="order-status-checkboxes-group"
                v-for="order in filteredOrdersStatuses"
                :key="order.status"
              >
                <CheckBoxComponent
                  :isChecked="order.isChecked"
                  :id="order.status"
                  :name="order.status"
                  @onClick="handleStatusCheckboxChange(order)"
                  class="grey-Checkbox-component"
                />
                <label :for="order.status">
                  {{ $t(`${order.status.toLowerCase()}`) }}
                </label>
              </div>
            </div>
          </div>
        </div>
        <div class="filter-orders-buttons">
          <span class="restore-btn" @click="resetFilter">{{ $t('restore') }}</span>
          <ButtonComponent class="typeSubmitButton" @click="applyFilter">
            <template #btnContent>
              <span>{{ $t('filter') }}</span>
            </template>
          </ButtonComponent>
        </div>
      </div>
    </div>
  </teleport>
</template>

<script lang="ts">
import './filterOrdersComponent.scss';
import CalendarIcon from '/images/calendar-icon.png';
import { computed, ref, watch } from 'vue';
import { useStore } from 'vuex';
import ButtonComponent from '../../components/button/ButtonComponent.vue';
import CalendarComponent from '../calendarComponent/CalendarComponent.vue';
import CheckBoxComponent from '../checkBox/CheckBoxComponent.vue';
import moment from 'moment';

export default {
  name: 'FilterOrdersComponent',
  components: { ButtonComponent, CalendarComponent, CheckBoxComponent },

  emits: ['close-filter', 'filter-orders'],
  props: {
    isForDriver: {
      type: Boolean,
      default: false,
    },
  },
  setup(props, context) {
    const store = useStore();
    const isFromCalendarOpened = ref(false);
    const isToCalendarOpened = ref(false);
    const fromDate = ref(store.state.filter.fromDate);
    const toDate = ref(store.state.filter.toDate);
    const ordersStatuses = computed(() => {
      return store.getters.getOrderStatuses;
    });
    const deliveryTypes = computed(() => {
      return store.getters.getFilterDeliveryTypes;
    });
    const user = computed(() => {
      return store.getters.getUser;
    });
    const isMobileDevice = computed(() => {
      return store.getters.getIsMobileDevice;
    });

    const closeFilter = () => {
      context.emit('close-filter');
    };

    watch(fromDate, (newFromDateValue) => {
      if (newFromDateValue > toDate.value) {
        toDate.value = newFromDateValue;
      }
    });

    const setFromDate = (date: string) => {
      fromDate.value = date;
    };

    const setToDate = (date: string) => {
      toDate.value = date;
    };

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

    const handleDeliveryTypeChange = (item: { type: string; text: string; isChecked: boolean }) => {
      item.isChecked = !item.isChecked;
    };

    const handleStatusCheckboxChange = (order: {
      status: string;
      text: string;
      isChecked: boolean;
    }) => {
      order.isChecked = !order.isChecked;
    };

    const applyFilter = async () => {
      const localDeliveryTypes = ref(
        deliveryTypes.value.map((type) => ({
          type: type.type,
          text:
            type.type === 'address'
              ? 'from_drop_point_to_address'
              : 'from_drop_point_to_drop_point',
          isChecked: type.isChecked,
        })),
      );
      const statuses = [];
      const filterdeliveryTypes = [];
      //statuses
      const selectedStatuses = ordersStatuses.value.filter((item) => item.isChecked === true);
      selectedStatuses.map((item) => statuses.push(item.status));
      //deliveryTypes
      const selectedDeliveryTypes = localDeliveryTypes.value.filter(
        (item) => item.isChecked === true,
      );
      selectedDeliveryTypes.map((item) => filterdeliveryTypes.push(item.type));
      const filter = {
        date_from: fromDate.value,
        date_to: toDate.value,
        delivery_type: filterdeliveryTypes,
        status: statuses,
      };
      dispatchToStore();

      if (isMobileDevice) {
        const userRoles = user.value?.roles;
        if (userRoles && Array.isArray(userRoles) && userRoles.includes('Sender')) {
          // If sender
          await store.dispatch('clearSenderMobileOrders');
          await store.dispatch('setSenderCurrentPage', 1);
        } else if (userRoles && Array.isArray(userRoles) && userRoles.includes('Driver')) {
          // If Driver
          await store.dispatch('clearDriverMobileOrders');
          await store.dispatch('setDriverCurrentPage', 1);
        }
      }
      if (!props.isForDriver) {
        await store.dispatch('setSenderOrdersFilter', { ...filter });
        store.dispatch('getSenderOrders', { filter: filter, page: 1 });
      } else if (props.isForDriver) {
        await store.dispatch('setDriverOrdersFilter', { ...filter });
        await store.dispatch('getDriverOrders', { page: 1, filter: filter });
      }

      closeFilter();
    };

    const dispatchToStore = () => {
      store.dispatch('setFromDate', fromDate.value);
      store.dispatch('setToDate', toDate.value);
      store.dispatch('setStatuses', ordersStatuses.value);
      store.dispatch('setDeliveryType', deliveryTypes.value);
    };

    const resetFilter = async () => {
      fromDate.value = null;
      toDate.value = null;
      resetCheckedStatuses();
      resetCheckedDeliveryTypes();
      if (isMobileDevice) {
        const userRoles = user.value?.roles;
        if (userRoles && Array.isArray(userRoles) && userRoles.includes('Sender')) {
          // If sender
          await store.dispatch('clearSenderMobileOrders');
          await store.dispatch('setSenderCurrentPage', 1);
        } else if (userRoles && Array.isArray(userRoles) && userRoles.includes('Driver')) {
          // If Driver
          await store.dispatch('clearDriverMobileOrders');
          await store.dispatch('setDriverCurrentPage', 1);
        }
      }
      if (!props.isForDriver) {
        await store.dispatch('resetSenderOrdersFilter');
        store.dispatch('getSenderOrders', { filter: {}, page: 1 });
      } else if (props.isForDriver) {
        await store.dispatch('resetDriverOrdersFilter');
        await store.dispatch('getDriverOrders', { page: 1, filter: {} });
      }
      await store.dispatch('resetFilter');
      closeFilter();
    };

    const resetCheckedStatuses = () => {
      ordersStatuses.value.forEach((element) => {
        element.isChecked = false;
      });
    };
    const resetCheckedDeliveryTypes = () => {
      deliveryTypes.value.forEach((type) => {
        type.isChecked = false;
      });
    };

    const filteredOrdersStatuses = computed(() => {
      if (props.isForDriver) {
        return ordersStatuses.value.filter((status) => status.isDriver);
      }
      return ordersStatuses.value;
    });

    return {
      CalendarIcon,
      ordersStatuses,
      closeFilter,
      isFromCalendarOpened,
      isToCalendarOpened,
      openCalendar,
      closeCalendar,
      fromDate,
      toDate,
      setFromDate,
      setToDate,
      applyFilter,
      resetFilter,
      handleStatusCheckboxChange,
      deliveryTypes,
      handleDeliveryTypeChange,
      resetCheckedDeliveryTypes,
      filteredOrdersStatuses,
    };
  },
};
</script>
