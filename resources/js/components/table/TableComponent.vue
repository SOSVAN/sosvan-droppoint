<template>
  <div :class="['table-component', styleClass]" :id="orderNumber" @click="handleOpenDropdownContent">
    <div v-for="(row, index) in table.rows" :key="index"
      :class="['table-component-element', showAddTimeButton ? 'is-driver-table' : '']">
      <div class="table-component-element-header">
        {{ t(table.headers[index].value) }}
      </div>
      <div class="table-component-element-row">
        <p :class="getClassForRow(row)">
          <span v-if="row.key === 'reservation_expires'">
            {{ generateInfo(order, row.key) }}
            <ButtonComponent v-if="showAddTimeButton && order.status === 'RESERVED' && !isReservationExpired"
              :disabled="reservationExtension" :hover="true"
              :hoverText="!reservationExtension ? $t('add_30_min') : ''" id="add-time-button"
              @click="extendReservation(order)">
              <template #btnContent>
                <span class="extend_time_with_text">
                  <i class="fa fa-plus-circle"></i> 30 min
                </span>
              </template>
            </ButtonComponent>
          </span>
          <span v-else>
            {{
              row.key === 'status' ? $t(order[row.key].toLowerCase()) : generateInfo(order, row.key)
            }}
          </span>
        </p>
      </div>

      <div class="toggles-container" v-if="row.key === 'status' && showToggleDropdown">
        <div v-if="!isMobile">
          <ToggleDropdownComponent :isOpen="currentOpenDropdown === order.id"
            @update:isOpen="() => handleDropdownState(order.id)" :closeOtherDropdowns="closeAllDropdownsExceptThis">
            <template #toggleDropdownContent>
              <ButtonComponent @click="performAction('orderInfo')" :btnTitle="$t('view_info')" />
              <ButtonComponent v-if="(order.status === 'READY' || order.status === 'PENDING') && isAdmin"
                @click="performAction('editOrder')" :btnTitle="$t('edit')" />
              <ButtonComponent v-if="order.status === 'READY' && isAdmin" @click="performAction('assignDriver')"
                :btnTitle="$t('assign_driver')" />
              <ButtonComponent v-if="order.status === 'DELIVERED' && isAdmin" @click="performAction('orderDelivered')"
                :btnTitle="order.status === 'DELIVERED' ? $t('confirm_completion') : $t('pay')" />
              <ButtonComponent v-if="order.delivery_type.id === 2 && order.status === 'IN_TRANSIT' && !isAdmin"
                @click="performAction('pickUpOrderInput')" :btnTitle="$t('enter_shipment_code')" />

              <ButtonComponent v-if="order.status === 'IN_TRANSIT' && order.is_udrop && !isAdmin"
                @click="performAction('markUdropDelivered')" :btnTitle="$t('mark_udrop_delivered')" />
              <ButtonComponent v-if="order.status === 'RESERVED' && !isAdmin"
                @click="performAction('cancelReservation')" :btnTitle="$t('delete_reservation')" />
            </template>
          </ToggleDropdownComponent>
        </div>
      </div>
    </div>
    <div v-if="isMobile && showToggleDropdown" class="action-buttons-container">
      <div class="first-action-button">
        <ButtonComponent @click="performAction('orderInfo')" :btnTitle="$t('view_info')" class="triggerGreyButton" />
      </div>
      <div v-if="order.delivery_type.id === 2 && order.status === 'IN_TRANSIT' && !isAdmin" class="action-button">
        <ButtonComponent @click="performAction('pickUpOrderInput')" :btnTitle="$t('enter_shipment_code')"
          class="triggerGreyButton" btnColor="#DC2626" />
      </div>

      <div v-if="order.status === 'IN_TRANSIT' && order.is_udrop && !isAdmin" class="action-button">
        <ButtonComponent @click="performAction('markUdropDelivered')" :btnTitle="$t('mark_udrop_delivered')"
          class="triggerGreyButton" />
      </div>

      <div v-if="order.status === 'RESERVED' && !isAdmin" class="action-button">
        <ButtonComponent @click="performAction('cancelReservation')" :btnTitle="$t('delete_reservation')"
          class="triggerGreyButton" />
      </div>
      <div v-if="(order.status === 'DELIVERED' || order.status === 'PAY') && isAdmin" class="action-button">
        <ButtonComponent @click="performAction('orderDelivered')"
          :btnTitle="order.status === 'DELIVERED' ? $t('confirm_completion') : $t('pay')" class="triggerGreyButton" />
      </div>
      <div v-if="(order.status === 'READY' || order.status === 'PENDING') && isAdmin" class="action-button">
        <ButtonComponent @click="performAction('editOrder')" :btnTitle="$t('edit')" class="triggerGreyButton" />
      </div>
      <div v-if="order.status === 'READY' && isAdmin" class="action-button">
        <ButtonComponent @click="performAction('assignDriver')" :btnTitle="$t('assign_driver')"
          class="triggerGreyButton" />
      </div>
      <div v-if="order.status === 'DELIVERED' && isAdmin">
        <ButtonComponent @click="performAction('orderDelivered')"
          :btnTitle="order.status === 'DELIVERED' ? $t('confirm_completion') : $t('pay')" class="triggerGreyButton" />
      </div>
    </div>
    <img :src="iconSrc" class="arrow-button" @click="handleOpenDropdown" />
  </div>
</template>

<script lang="ts">
import { defineComponent, onMounted, onUnmounted, ref, toRefs, watch, computed } from 'vue';
import { useStore } from 'vuex';
import './table.scss';
import { ITable, ITableRow } from '../../interfaces/ITable.interface';
import ButtonComponent from '../button/ButtonComponent.vue';
import ToggleDropdownComponent from '../toggleDropdown/ToggleDropdownComponent.vue';
import moment from 'moment-timezone';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'TableComponent',
  components: {
    ButtonComponent,
    ToggleDropdownComponent,
  },
  emits: [
    'open-info-modal',
    'open-confirmation-modal',
    'open-cancelReservation-modal',
    'open-edit-order-modal',
    'open-confirm-order-completion-modal',
    'open-order-assign-driver-modal',
    'open-deliver-shipment-modal',
    'open-mark-udrop-delivered-modal',
    'extend-reservation'
  ],
  props: {
    table: {
      type: Object as () => ITable,
      required: true,
    },
    order: {
      type: Object as () => any,
      required: true,
    },
    styleClass: {
      type: String,
      default: '',
    },
    showAddTimeButton: {
      type: Boolean,
      default: false,
    },
    showToggleDropdown: {
      type: Boolean,
      default: false,
    },
  },
  setup(props, { emit }) {
    const store = useStore();
    const { table, order, styleClass } = toRefs(props);
    const iconSrc = ref('/images/arrow-down-icon.svg');
    const currentOpenDropdown = ref(null);
    const { t } = useI18n();
    const userRole = computed(() => {
      return store.getters.getUser;
    });
    const reservationExtensionTime = 30;
    const isReservationExpired = ref(false);
    const reservationExpiration = ref(
      order.value.reservation_expires ? order.value.reservation_expires : null,
    );
    const reservationExtension = ref(
      order.value.reservation_extension ? parseInt(order.value.reservation_extension) === 1 : false,
    );

    const isMobile = ref(window.innerWidth <= 830);

    const dropdownId = computed(() => {
      return store.getters.getOrdersDropdownId;
    });

    const handleResize = () => {
      isMobile.value = window.innerWidth <= 830;
    };

    const isAdmin = computed(() => {
      const user = userRole.value;
      return user && user.roles && Array.isArray(user.roles) && user.roles.includes('Admin');
    });

    onMounted(() => {
      window.addEventListener('resize', handleResize);
      handleResize();
    });

    onUnmounted(() => {
      window.removeEventListener('resize', handleResize);
    });

    const handleDropdownState = (orderId) => {
      if (dropdownId.value === orderId && currentOpenDropdown.value === orderId) {
        currentOpenDropdown.value = null;
      } else {
        store.dispatch('setOrdersDropdownId', orderId);
        currentOpenDropdown.value = dropdownId.value === orderId ? orderId : null;
      }
    };

    const closeAllDropdownsExceptThis = () => {
      currentOpenDropdown.value = null;
    };

    watch(
      () => dropdownId.value,
      () => {
        if (currentOpenDropdown.value) {
          currentOpenDropdown.value = null;
        }
        if (!currentOpenDropdown.value) {
          currentOpenDropdown.value = dropdownId.value;
        }
      },
    );

    const handleOutsideClick = (event) => {
      if (!event.target.closest('.action-dropdown')) {
        currentOpenDropdown.value = null;
      }
    };

    onMounted(() => {
      document.addEventListener('click', handleOutsideClick);
    });

    onUnmounted(() => {
      document.removeEventListener('click', handleOutsideClick);
    });

    const orderNumber = computed(() => props.order?.shipment_code);

    const getClassForRow = (row: ITableRow) => {
      if (row.key === 'status' && order.value[row.key]) {
        return ['table-status', order.value[row.key].toLowerCase()];
      }
      return '';
    };

    const handleOpenDropdownContent = () => {
      let card = document.getElementById(orderNumber.value);
      if (card.classList.contains('active')) {
        // iconSrc.value = '/images/arrow-down-icon.svg';
        // card.style.height = '76px';
        card.classList.remove('active');
      } else {
        // console.log(`on content click ${card.clientHeight}`);
        card.classList.add('active');
        card.style.height = 'fit-content';
        iconSrc.value = '/images/arrow-up-icon.svg';
      }
    }

    const handleOpenDropdown = () => {
      let card = document.getElementById(orderNumber.value);
      // console.log(`on arrow click ${card.clientHeight}`);
      if (card.clientHeight >= 76) {
        iconSrc.value = '/images/arrow-down-icon.svg';
        card.style.height = '76px';
        // console.log(`down`);
      } else {
        card.style.height = 'fit-content';
        iconSrc.value = '/images/arrow-up-icon.svg';
        // console.log(`up`);
      }
    };

    const performAction = (actionName) => {
      if (actionName === 'orderInfo') {
        emit('open-info-modal', props.order);
      }
      if (actionName === 'pickUpOrderInput') {
        emit('open-confirmation-modal', props.order);
      }
      if (actionName === 'cancelReservation') {
        emit('open-cancelReservation-modal', props.order);
      }
      if (actionName === 'editOrder') {
        emit('open-edit-order-modal', props.order);
      }
      if (actionName === 'orderDelivered') {
        emit('open-confirm-order-completion-modal', props.order);
      }
      if (actionName === 'assignDriver') {
        emit('open-order-assign-driver-modal', props.order);
      }
      if (actionName === 'deliverShipment') {
        emit('open-deliver-shipment-modal', props.order);
      }
      if (actionName === 'markUdropDelivered') {
        emit('open-mark-udrop-delivered-modal', props.order);
      }
    };

    const generateInfo = (order, rowKey): String => {
      switch (rowKey) {
        case 'created_at':
          return moment(order.created_at).format('YYYY-MM-DD');
        case 'pickup_city':
          if (order?.pickup_type === 'office') {
            return `${order?.pickup_address || ''}, ${order?.pickup_address_city || ''}`;
          }
          return `${order?.pickup?.address || ''}, ${order?.pickup_city?.name || ''}`;
        case 'delivery_city':
          if (order?.delivery_type?.name === 'drop_point') {
            if (order?.is_udrop) {
              return `${order?.drop_off?.address || ''}, ${order?.delivery_city?.name || ''} (Pastomatas)`;
            } else {
              return `${order?.drop_off?.address || ''}, ${order?.delivery_city?.name || ''}`;
            }
          } else if (order?.delivery_type?.name === 'address') {
            return `${order?.drop_off || ''}`;
          }
          return `${order?.drop_off?.address || ''}, ${order?.delivery_city?.name || ''}`;
        case 'udrop_size':
          if (order.is_udrop) {
            if (order.udrop_info) {
              return `${order.udrop_info.label} (${order.udrop_info.dimensions})`;
            } else if (order.udrop_size) {
              return ` ${order.udrop_size}`;
            }
            return '';
          } else {
            // For regular orders, show weight
            return order.order_details?.order_weight ? `${order.order_details.order_weight} kg` : '';
          }
        case 'reservation_expires':
          if (order.status === 'RESERVED') {
            const now = moment().tz('Europe/Vilnius');
            const reservationExpires = moment(reservationExpiration.value);
            const differenceInMilliseconds = reservationExpires.diff(now);
            const duration = moment.duration(differenceInMilliseconds);
            const hours = duration.hours();
            const minutes = duration.minutes();
            if (differenceInMilliseconds < 0) {
              isReservationExpired.value = true;
              return t('expired');
            } else {
              isReservationExpired.value = false;
            }
            return `${hours > 0 ? hours + ' ' + t('hours') : ''} ${minutes} ${t('minutes')}`;
          } else if (order.status === 'IN_TRANSIT' && order.delivery_started_at) {
            // Skaičiuojame kiek liko laiko iki 5 valandų termino
            const now = moment().tz('Europe/Vilnius');
            const deliveryStarted = moment(order.delivery_started_at);
            const fiveHoursDeadline = deliveryStarted.clone().add(5, 'hours');
            const differenceInMilliseconds = fiveHoursDeadline.diff(now);
            
            if (differenceInMilliseconds < 0) {
              // Viršijo 5 valandas - rodo kiek viršijo
              const overdueDuration = moment.duration(Math.abs(differenceInMilliseconds));
              const days = Math.floor(overdueDuration.asDays());
              const hours = overdueDuration.hours();
              const minutes = overdueDuration.minutes();
              
              let result = t('overdue') + ' ';
              if (days > 0) {
                result += days + ' ' + (days === 1 ? t('day') : t('days')) + ' ';
              }
              if (hours > 0 || days === 0) {
                result += hours + ' ' + t('hours') + ' ';
              }
              result += minutes + ' ' + t('minutes');
              return result;
            } else {
              // Dar yra laiko
              const duration = moment.duration(differenceInMilliseconds);
              const hours = duration.hours();
              const minutes = duration.minutes();
              return `${hours > 0 ? hours + ' ' + t('hours') : ''} ${minutes} ${t('minutes')}`;
            }
          }
          return '';
        default:
          return order[rowKey];
      }
    };

    const extendReservation = (order) => {
      emit('extend-reservation', order.id);

      let expirationDate = new Date(reservationExpiration.value);

      expirationDate.setMinutes(expirationDate.getMinutes() + reservationExtensionTime);

      reservationExpiration.value = expirationDate.toISOString();

      reservationExtension.value = true;
    };

    return {
      table,
      order,
      styleClass,
      getClassForRow,
      handleOpenDropdown,
      iconSrc,
      orderNumber,
      performAction,
      currentOpenDropdown,
      handleDropdownState,
      closeAllDropdownsExceptThis,
      isMobile,
      generateInfo,
      extendReservation,
      reservationExtension,
      isReservationExpired,
      handleOpenDropdownContent,
      t,
      isAdmin,
    };
  },
});
</script>
<style>
.extend_time_with_text {
  color: black;
  font-size: 12px;
  display: flex;
  align-items: center;
  gap: 5px;
}
</style>