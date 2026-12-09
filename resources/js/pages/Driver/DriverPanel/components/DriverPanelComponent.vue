<template>
  <teleport to="body">
    <div>
      <ModalComponent v-if="isInfoModalOpen" @close="isInfoModalOpen = false" :headerWithBorder="true"
        :modalWidth="'31.25rem'" :modalTitle="$t('order_information')" class="order-info-modal">
        <template #body>
          <OrderInfoModalComponent :order="selectedOrder" :formatWeight="formatWeight" />
        </template>
      </ModalComponent>

      <ModalComponent v-if="isConfirmationModalOpen" @close="isConfirmationModalOpen = false"
        :headerWithBorder="!isSubmitted" :modalWidth="'31.25rem'"
        :modalTitle="isSubmitted ? '' : $t('enter_shipment_code')">
        <template #body>
          <OrderConfirmationModalComponent :order="selectedOrder" @closeModal="isConfirmationModalOpen = false"
            @codeSubmitted="handleCodeSubmitted" />
        </template>
      </ModalComponent>

      <ModalComponent v-if="isCancellationModalOpen" @close="isCancellationModalOpen = false" :headerWithBorder="false"
        :modalWidth="'28.25rem'">
        <template #body>
          <OrderCancellationModalComponent :order="selectedOrder" @confirmCancel="cancelOrder"
            @denyCancel="closeCancellationModal" @closeModal="closeCancellationModal" />
        </template>
      </ModalComponent>

      <ModalComponent v-if="isDeliverShipmentModalOpen" @close="isDeliverShipmentModalOpen = false" :headerWithBorder="false"
        :modalWidth="'31.25rem'">
        <template #body>
          <DeliverShipmentModalComponent :order="selectedOrder" :isModalOpen="isDeliverShipmentModalOpen" @close="isDeliverShipmentModalOpen = false"
            @deliveryCompleted="handleDeliveryCompleted" />
        </template>
      </ModalComponent>
      
      <ModalComponent v-if="isMarkUdropDeliveredModalOpen" @close="isMarkUdropDeliveredModalOpen = false" :headerWithBorder="false"
        :modalWidth="'31.25rem'">
        <template #body>
          <MarkUdropDeliveredModalComponent :order="selectedOrder" :isModalOpen="isMarkUdropDeliveredModalOpen" @close="isMarkUdropDeliveredModalOpen = false"
            @udropDeliveryCompleted="handleUdropDeliveryCompleted" />
        </template>
      </ModalComponent>
    </div>
  </teleport>

  <div id="driver-panel-component">
    <h3><i class="fas fa-tachometer-alt fa-lg"></i>{{ $t('driver_panel') }}</h3>
    <div class="mb-3 subscription" :class="{ 'subscription__expired': isExpired }">
      <div v-if='!isExpired'>
        {{ $t('your_membership_valid_until') }} <b>{{ expire_at }}</b>
      </div>
      <div v-else>
        {{ $t('you_dont_have_membership') }} <a href='https://app.sosvan.com/subscription'>{{ $t('buy_membership') }}</a>
      </div>


      <a href="#" @click.prevent="refreshUser">{{ $t('refresh') }}</a>
    </div>

    <!-- Neapmokėtų pervežimų suma -->
    <div v-if="parseFloat(unpaidAmount) > 0" class="mb-3 unpaid-amount-card">
      <div class="unpaid-amount-content">
        <i class="fas fa-euro-sign"></i>
        <div>
          <span class="unpaid-amount-label">Laukia apmokėjimo:</span>
          <b>{{ unpaidAmount }} EUR</b>
          <span class="unpaid-amount-count">({{ unpaidOrdersCount }} {{ unpaidOrdersCount === 1 ? 'užsakymas' : 'užsakymai' }})</span>
        </div>
      </div>
    </div>



    <div id="driver-panel-button-components">
      <router-link to="/driver/deliveries">
        <ButtonComponent id="adsButton" class="dashboardButtonWithImage">
          <template #btnContent>
            <img :src="'/icons/loud-speaker.svg'" :alt="$t('ads_image')" />
            <p class="first-p">{{ $t('advertisements') }}</p>
            <p class="second-p">{{ $t('parcel_postings') }}</p>
          </template>
        </ButtonComponent>
      </router-link>
      <router-link to="/driver/my-deliveries">
        <ButtonComponent id="transportsButton" class="dashboardButtonWithImage">
          <template #btnContent>
            <img src="/icons/small-icons/truck-small.svg" :alt="$t('deliveries_image')" />
            <p class="first-p">{{ $t('completed_deliveries') }}</p>
            <p class="second-p">{{ $t('transportation_list') }}</p>
          </template>
        </ButtonComponent>
      </router-link>
      <router-link to="/driver/settings">
        <ButtonComponent id="settingsButton" class="dashboardButtonWithImage">
          <template #btnContent>
            <img :src="'/icons/settings-icon.svg'" :alt="$t('settings_image')" />
            <p class="first-p">{{ $t('settings') }}</p>
            <p class="second-p">{{ $t('transportation_settings') }}</p>
          </template>
        </ButtonComponent>
      </router-link>
    </div>
    <div id="driver-panel-table-component">
      <div class="driver-panel-table-header">
        <h3>{{ $t('latest_deliveries') }}</h3>
        <ButtonComponent
          class="filterButton"
          @click.prevent="refreshOrders()"
          :disabled="isRefreshingOrders"
        >
          <template #btnContent>
            <p>
              <i class="fa-solid fa-arrows-rotate" :class="{ 'fa-spin': isRefreshingOrders }"></i>
              {{ $t('refresh') }}
            </p>
          </template>
        </ButtonComponent>
      </div>
      <div v-if="!driverOrders || driverOrders.length === 0" class="no-orders-message">
        <p>{{ $t('no_deliveries') }}</p>
      </div>
      <div v-if="driverOrders && driverOrders.length > 0">
        <table-component v-for="order in driverOrders" :key="order.id" :table="table" :order="order"
          :showAddTimeButton="true" 
          :showToggleDropdown="true"
          @extend-reservation="handleExtendReservation"
          @open-info-modal="(order) => openOrderDetails(order, 'info')"
          @open-confirmation-modal="(order) => openOrderDetails(order, 'confirmation')"
          @open-cancelReservation-modal="(order) => openOrderDetails(order, 'cancelOrder')"
          @open-deliver-shipment-modal="(order) => openOrderDetails(order, 'deliverShipment')"
          @open-mark-udrop-delivered-modal="(order) => openOrderDetails(order, 'markUdropDelivered')"
          styleClass="orders-table"></table-component>
        
        <PaginationComponent 
          :path="'order/driver/'" 
          :meta="pageMeta" 
          :links="pageLinks"
          :action="'getDriverOrders'" 
          :filterData="ordersFilter" 
          :pagesLength="pageMeta?.last_page" 
        />
      </div>
    </div>
  </div>
</template>
 
<script lang="ts">
import { computed, defineComponent, onMounted, onUnmounted, ref, watch } from 'vue';
import './driverPanelComponent.scss';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import TableComponent from '../../../../components/table/TableComponent.vue';
import PaginationComponent from '../../../../components/PaginationV2/Pagination.vue';
import ModalComponent from '../../../../components/modal/Modal.vue';
import OrderInfoModalComponent from '../../../Driver/DriverDeliveries/components/orderInfoModalComponent/OrderInfoModalComponent.vue';
import OrderConfirmationModalComponent from '../../../Driver/DriverDeliveries/components/orderConfirmationModalComponent/OrderConfirmationModalComponent.vue';
import OrderCancellationModalComponent from '../../../Driver/DriverDeliveries/components/orderCancellationModalComponent/OrderCancellationModalComponent.vue';
import DeliverShipmentModalComponent from '../../../Driver/DriverDeliveries/components/DeliverShipmentModalComponent.vue';
import MarkUdropDeliveredModalComponent from '../../../Driver/DriverDeliveries/components/MarkUdropDeliveredModalComponent.vue';
import { useStore } from 'vuex';
import { driverOrdersTable } from '../../../../services/tableDefinitionsService';
import { useI18n } from 'vue-i18n';
import { IOrderCreatedAt } from '../../../../interfaces/IOrder.interface';
import { handleRequestSuccess } from '../../../../helpers/handleRequest';

const ORDERS_REFRESH_INTERVAL_MS = 30000;

export default defineComponent({
  name: 'DriverPanelComponent',
  components: {
    ButtonComponent,
    TableComponent,
    PaginationComponent,
    ModalComponent,
    OrderInfoModalComponent,
    OrderConfirmationModalComponent,
    OrderCancellationModalComponent,
    DeliverShipmentModalComponent,
    MarkUdropDeliveredModalComponent,
  },
  setup() {
    const { t } = useI18n();
    const store = useStore();
    const selectedOrder = ref(null);

    const isFilterOpen = ref(false);
    const isInfoModalOpen = ref(false);
    const isConfirmationModalOpen = ref(false);
    const isCancellationModalOpen = ref(false);
    const isDeliverShipmentModalOpen = ref(false);
    const isMarkUdropDeliveredModalOpen = ref(false);
    const isSubmitted = ref(false);
    const openDropdownId = ref(null);
    const isRefreshingOrders = ref(false);
    let ordersRefreshInterval: ReturnType<typeof setInterval> | null = null;

    // const expire_at = ref(store.state.user.expire_at);

    const expire_at = computed(() => {
      return store.state.user.expire_at;
    });



    const isExpired = computed(() => {
      const now = new Date().getTime(); // Current time in milliseconds
      const expireTime = new Date(expire_at.value).getTime(); // Convert expire_at to milliseconds
      return now > expireTime;
    });

    console.log(expire_at.value, isExpired.value);

    // Vairuotojo neapmokėtų pervežimų suma
    const unpaidAmount = ref('0.00');
    const unpaidOrdersCount = ref(0);

    const fetchUnpaidAmount = async () => {
      try {
        const data = await store.dispatch('getDriverUnpaidAmount');
        if (data) {
          unpaidAmount.value = data.unpaid_amount;
          unpaidOrdersCount.value = data.unpaid_orders_count;
        }
      } catch (error) {
        console.error('Error fetching unpaid amount:', error);
      }
    };

    const isMobileDevice = computed(() => {
      return store.getters.getIsMobileDevice;
    });

    const refreshUser = async () => {
      await store.dispatch('refreshUserData');
      handleRequestSuccess('Narystė atnaujinta.');
    }

    const refreshOrders = async () => {
      if (isRefreshingOrders.value) {
        return;
      }

      isRefreshingOrders.value = true;

      try {
        if (isMobileDevice.value) {
          await store.dispatch('clearDriverMobileOrders');
          await store.dispatch('setDriverCurrentPage', 1);
        }
        await store.dispatch('getDriverOrders', {
          filter: { statuses: ['RESERVED', 'IN_TRANSIT'] },
          page: 1,
        });
      } finally {
        isRefreshingOrders.value = false;
      }
    };

    const refreshOrdersIfVisible = () => {
      if (document.visibilityState === 'visible') {
        refreshOrders();
      }
    };

    const startOrdersAutoRefresh = () => {
      ordersRefreshInterval = setInterval(refreshOrdersIfVisible, ORDERS_REFRESH_INTERVAL_MS);
    };

    const stopOrdersAutoRefresh = () => {
      if (ordersRefreshInterval) {
        clearInterval(ordersRefreshInterval);
        ordersRefreshInterval = null;
      }
    };

    onMounted(() => {
      refreshOrders();
      fetchUnpaidAmount();
      startOrdersAutoRefresh();
      document.addEventListener('visibilitychange', refreshOrdersIfVisible);
    });

    onUnmounted(() => {
      stopOrdersAutoRefresh();
      document.removeEventListener('visibilitychange', refreshOrdersIfVisible);
    });

    const pageMeta = computed(() => {
      return store.getters.getDriverMeta;
    });
    
    const pageLinks = computed(() => {
      return store.getters.getDriverLinks;
    });
    
    const driverOrders = computed(() => {
      return store.getters.getDriverOrders;
    });
    
    const ordersFilter = computed(() => {
      return {
        ...(store.getters.getDriverOrdersFilter || {}),
        statuses: ['RESERVED', 'IN_TRANSIT']
      };
    });

    const openOrderDetails = (order, modalType) => {
      selectedOrder.value = order;
      if (modalType === 'info') {
        isInfoModalOpen.value = true;
      } else if (modalType === 'confirmation') {
        isConfirmationModalOpen.value = true;
      } else if (modalType === 'cancelOrder') {
        isCancellationModalOpen.value = true;
      } else if (modalType === 'deliverShipment') {
        isDeliverShipmentModalOpen.value = true;
      } else if (modalType === 'markUdropDelivered') {
        isMarkUdropDeliveredModalOpen.value = true;
      }
    };

    const formatWeight = (weightString) => {
      let weight = parseFloat(weightString);
      weight = parseFloat(weight.toPrecision(3));
      return weight.toString().replace(/(\.0+|(\.0*[1-9])0+)$/, '$2');
    };

    const cancelOrder = async () => {
      await store.dispatch('cancelOrderReservation', {
        order_id: selectedOrder.value.id,
        translate: t,
      });
      await refreshOrders();
    };

    const closeCancellationModal = () => {
      isCancellationModalOpen.value = false;
    };

    const handleCodeSubmitted = async () => {
      isSubmitted.value = true;
      await refreshOrders();
    };

    const handleDeliveryCompleted = async () => {
      await refreshOrders();
    };

    const handleUdropDeliveryCompleted = async () => {
      await refreshOrders();
    };

    async function handleExtendReservation(orderId) {
      if (orderId) {
        await store.dispatch('extendReservation', { orderId, translate: t });
      }
    }

    return {
      isExpired,
      expire_at,
      table: driverOrdersTable,
      handleExtendReservation,
      openOrderDetails,
      formatWeight,
      cancelOrder,
      closeCancellationModal,
      handleCodeSubmitted,
      handleDeliveryCompleted,
      handleUdropDeliveryCompleted,
      t,
      driverOrders,
      pageMeta,
      pageLinks,
      ordersFilter,
      refreshUser,
      unpaidAmount,
      unpaidOrdersCount,
      selectedOrder,
      isInfoModalOpen,
      isConfirmationModalOpen,
      isCancellationModalOpen,
      isDeliverShipmentModalOpen,
      isMarkUdropDeliveredModalOpen,
      isSubmitted,
      refreshOrders,
      isRefreshingOrders,
    };
  },
});
</script>
<style lang="scss">
.subscription {
  font-size: 19px;
  padding: 10px;
  background: #f3a638;
  border-radius: 5px;
  display: flex;
  gap: 5px;

  &__expired {
    background: #C4262D;
    color: white;

    a {
      color: black !important;
    }
  }

  a {
    color: #C4262D;
    text-decoration: underline;
  }
}

.unpaid-amount-card {
  font-size: 19px;
  padding: 10px;
  background: #28a745;
  border-radius: 5px;
  color: white;
}

.unpaid-amount-content {
  display: flex;
  align-items: center;
  gap: 10px;

  i {
    font-size: 24px;
  }

  div {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
}

.unpaid-amount-label {
  margin: 0;
}

.unpaid-amount-count {
  opacity: 0.9;
  font-size: 16px;
}
</style>
