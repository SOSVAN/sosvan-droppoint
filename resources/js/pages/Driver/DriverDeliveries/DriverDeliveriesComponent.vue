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
            @codeSubmitted="refreshOrders" />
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

  <div class="driver-deliveries-container">
    <div class="driver-deliveries-header">
      <div class="icont-title-container">
        <img src="/icons/van-icon.svg" alt="van-icon" />
        <p>{{ $t('completed_deliveries') }}</p>
      </div>
      <div class="buttons-container">
        <ButtonComponent class="filterButton" @click.prevent="refreshOrders()">
          <template #btnContent>
            <p><i class="fa-solid fa-arrows-rotate"></i>{{ $t('refresh') }}</p>
          </template>
        </ButtonComponent>
        <!-- <ButtonComponent class="filterButton" @click="openFilter">
          <template #btnContent>
            <p><i class="fas fa-sliders-h"></i> {{ $t('filter') }}</p>
          </template>
        </ButtonComponent> -->
      </div>
    </div>

    <!-- Mokėjimų informacija -->
    <div class="payment-info-cards">
      <div class="payment-card pending">
        <i class="fas fa-clock"></i>
        <div class="payment-details">
          <span class="payment-label">{{ $t('pending_payment') }}</span>
          <span class="payment-amount">{{ unpaidAmount }} EUR</span>
          <span class="payment-count">({{ unpaidOrdersCount }} {{ unpaidOrdersCount === 1 ? $t('order') : $t('orders') }})</span>
        </div>
      </div>
      <div class="payment-card paid">
        <i class="fas fa-check-circle"></i>
        <div class="payment-details">
          <span class="payment-label">{{ $t('total_paid') }}</span>
          <span class="payment-amount">{{ totalPaid }} EUR</span>
        </div>
      </div>
    </div>
    <div v-if="orders.length === 0" class="no-orders-message">
      <p>{{ $t('no_deliveries') }}</p>
    </div>
    <div v-if="orders.length > 0">
      <table-component v-for="order in orders" :key="order.id" :table="table" :order="order" :showAddTimeButton="true"
        :showToggleDropdown="true" @extend-reservation="handleExtendReservation"
        @open-info-modal="(order) => openOrderDetails(order, 'info')"
        @open-confirmation-modal="(order) => openOrderDetails(order, 'confirmation')"
        @open-cancelReservation-modal="(order) => openOrderDetails(order, 'cancelOrder')"
        @open-deliver-shipment-modal="(order) => openOrderDetails(order, 'deliverShipment')"
        @open-mark-udrop-delivered-modal="(order) => openOrderDetails(order, 'markUdropDelivered')"
        styleClass="orders-table"></table-component>
      <PaginationComponent :path="'order/driver/'" :meta="paginationMeta" :links="paginatiionsLinks"
        :action="'getDriverOrders'" :filterData="ordersFilter" :pagesLength="paginationMeta?.last_page" />
      <MobileLoader v-if="isMobileDevice" :action="'getDriverOrders'" :filterData="ordersFilter"
        :pagesLength="paginationMeta?.last_page" :isLoading="isLoading" :currentPage="currentPage"
        :currentPageAction="'setDriverCurrentPage'" />
    </div>
  </div>
  <!-- <FilterOrdersComponent v-if="isFilterOpen" @close-filter="closeFilter" :isForDriver="true" /> -->
</template>

<script lang="ts">
import './driverDeliveriesComponent.scss';
import TableComponent from '../../../components/table/TableComponent.vue';
import ButtonComponent from '../../../components/button/ButtonComponent.vue';
import PaginationComponent from '../../../components/PaginationV2/Pagination.vue';
import MobileLoader from '../../../components/PaginationV2/MobileLoader/MobileLoader.vue';
import { useStore } from 'vuex';
import { ref, onMounted, computed, onBeforeMount } from 'vue';
import { driverOrdersTable } from '../../../services/tableDefinitionsService';
import FilterOrdersComponent from '../../../components/filterOrdersComponent/FilterOrdersComponent.vue';
import { useI18n } from 'vue-i18n';
import OrderInfoModalComponent from './components/orderInfoModalComponent/OrderInfoModalComponent.vue';
import OrderConfirmationModalComponent from './components/orderConfirmationModalComponent/OrderConfirmationModalComponent.vue';
import OrderCancellationModalComponent from './components/orderCancellationModalComponent/OrderCancellationModalComponent.vue';
import DeliverShipmentModalComponent from './components/DeliverShipmentModalComponent.vue';
import MarkUdropDeliveredModalComponent from './components/MarkUdropDeliveredModalComponent.vue';
import ModalComponent from '../../../components/modal/Modal.vue';

export default {
  name: 'DriverDeliveriesComponent',
  components: {
    TableComponent,
    ButtonComponent,
    PaginationComponent,
    FilterOrdersComponent,
    OrderInfoModalComponent,
    ModalComponent,
    OrderConfirmationModalComponent,
    OrderCancellationModalComponent,
    DeliverShipmentModalComponent,
    MarkUdropDeliveredModalComponent,
    MobileLoader,
  },
  setup() {
    const { t } = useI18n();
    const store = useStore();
    const orders = computed(() => {
      return store.getters.getDriverOrders;
    });
    
    // Mokėjimų informacija
    const unpaidAmount = ref('0.00');
    const unpaidOrdersCount = ref(0);
    const totalPaid = ref('0.00');
    const paginationMeta = computed(() => {
      return store.getters.getDriverMeta;
    });
    const paginatiionsLinks = computed(() => {
      return store.getters.getDriverLinks;
    });
    const isMobileDevice = computed(() => {
      return store.getters.getIsMobileDevice;
    });
    const currentPage = computed(() => {
      return store.getters.getDriverCurrentPage;
    });
    const isLoading = computed(() => {
      return store.getters.isDriverOrdersLoading;
    });
    const isModalOpen = ref(false);
    const selectedOrder = ref(null);

    const ordersFilter = computed(() => {
      return {
        ...(store.getters.getDriverOrdersFilter || {}),
        statuses: ['DELIVERED', 'COLLECTED']
      };
    });

    const isFilterOpen = ref(false);
    const isInfoModalOpen = ref(false);
    const isConfirmationModalOpen = ref(false);
    const isCancellationModalOpen = ref(false);
    const isDeliverShipmentModalOpen = ref(false);
    const isMarkUdropDeliveredModalOpen = ref(false);
    const isSubmitted = ref(false);
    const openDropdownId = ref(null);

    const setOpenDropdownId = (id) => {
      if (openDropdownId.value === id) {
        openDropdownId.value = null;
      } else {
        openDropdownId.value = id;
      }
    };

    const fetchPaymentInfo = async () => {
      try {
        const data = await store.dispatch('getDriverUnpaidAmount');
        if (data) {
          unpaidAmount.value = data.unpaid_amount;
          unpaidOrdersCount.value = data.unpaid_orders_count;
          totalPaid.value = data.total_paid;
        }
      } catch (error) {
        console.error('Error fetching payment info:', error);
      }
    };

    const refreshOrders = async () => {
      if (isMobileDevice) {
        await store.dispatch('clearDriverMobileOrders');
        await store.dispatch('setDriverCurrentPage', 1);
      }
      await store.dispatch('getDriverOrders', { 
        page: 1, 
        filter: { statuses: ['DELIVERED', 'COLLECTED'] } 
      });
      await fetchPaymentInfo();
    };

    const handleCodeSubmitted = () => {
      isSubmitted.value = true;
      refreshOrders();
    };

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

    const openFilter = () => {
      isFilterOpen.value = true;
    };

    const closeFilter = () => {
      isFilterOpen.value = false;
    };

    onMounted(async () => {
      await store.dispatch('getDeliveryTypes');
      await store.dispatch('resetFilter');
      await store.dispatch('resetDriverOrdersFilter');

      if (isMobileDevice) {
        await store.dispatch('clearDriverMobileOrders');
        await store.dispatch('setDriverCurrentPage', 1);
      }

      if (!orders.value.length) {
        await store.dispatch('getDriverOrders', { 
          page: 1, 
          filter: { statuses: ['DELIVERED', 'COLLECTED'] } 
        });
      }
      
      await fetchPaymentInfo();
    })

    onBeforeMount(async () => {
      await store.dispatch('setDriverCurrentPage', 1);
      //   await store.dispatch('getDeliveryTypes');
      //   await store.dispatch('resetFilter');
      //   await store.dispatch('resetDriverOrdersFilter');

      //   if (isMobileDevice) {
      //     await store.dispatch('clearDriverMobileOrders');
      //     await store.dispatch('setDriverCurrentPage', 1);
      //   }

      //   if (!orders.value.length) {
      //     await store.dispatch('getDriverOrders', { page: 1, filter: {} });
      //   }
    });


    function handleExtendReservation(orderId) {
      store.dispatch('extendReservation', { orderId, translate: t });
    }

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

    const handleDeliveryCompleted = async (order) => {
      await refreshOrders();
    };

    const handleUdropDeliveryCompleted = async (order) => {
      await refreshOrders();
    };

    return {
      orders,
      table: driverOrdersTable,
      currentPage,
      isFilterOpen,
      openFilter,
      closeFilter,
      handleExtendReservation,
      t,
      selectedOrder,
      isInfoModalOpen,
      isConfirmationModalOpen,
      isCancellationModalOpen,
      isDeliverShipmentModalOpen,
      isMarkUdropDeliveredModalOpen,
      openOrderDetails,
      formatWeight,
      cancelOrder,
      closeCancellationModal,
      handleDeliveryCompleted,
      handleUdropDeliveryCompleted,
      refreshOrders,
      isSubmitted,
      handleCodeSubmitted,
      setOpenDropdownId,
      openDropdownId,
      isModalOpen,
      paginationMeta,
      paginatiionsLinks,
      isMobileDevice,
      ordersFilter,
      isLoading,
      unpaidAmount,
      unpaidOrdersCount,
      totalPaid,
    };
  },
};
</script>
<style lang="scss">
.buttons-container {
  display: flex;
  gap: 10px;
}

.payment-info-cards {
  display: flex;
  gap: 20px;
  margin: 20px 0;
  flex-wrap: wrap;
}

.payment-card {
  flex: 1;
  min-width: 280px;
  padding: 20px 24px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  gap: 16px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  transition: transform 0.2s, box-shadow 0.2s;
  
  &:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
  }
  
  i {
    font-size: 32px;
  }
  
  &.pending {
    background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
    color: #856404;
    
    i {
      color: #856404;
    }
  }
  
  &.paid {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    
    i {
      color: #28a745;
    }
  }
}

.payment-details {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.payment-label {
  font-size: 14px;
  font-weight: 500;
  opacity: 0.9;
}

.payment-amount {
  font-size: 24px;
  font-weight: 700;
  line-height: 1;
}

.payment-count {
  font-size: 13px;
  opacity: 0.8;
  margin-top: 2px;
}

@media (max-width: 768px) {
  .payment-info-cards {
    flex-direction: column;
  }
  
  .payment-card {
    min-width: 100%;
  }
}
</style>
