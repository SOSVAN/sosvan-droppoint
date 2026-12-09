<template>
  <div v-if="allCreatedOrders.length > 0">
    <Table
      v-for="order in allCreatedOrders"
      :key="order"
      :table="table"
      :order="order"
      :showAddTimeButton="false"
      :showToggleDropdown="true"
      @extendReservation="handleExtendReservation"
      @openInfoModal="(order) => openOrderDetails(order, 'info')"
      @openCancelReservationModal="(order) => openCancelReservationModal(order, 'cancelOrder')"
      @openEditOrderModal="(order) => openEditOrderModal(order, 'editOrder')"
      @openConfirmOrderCompletionModal="
        (order) => openConfirmOrderCompletionModal(order, 'orderDelivered')
      "
      @openOrderAssignDriverModal="(order) => openOrderAssignDriverModal(order, 'assignDriver')"
      styleClass="orders-table"
    />
    <Pagination
      :path="'shipment-administration'"
      :meta="paginationMeta"
      :links="paginationLinks"
      :action="'fetchAllOrders'"
      :filterData="ordersFilter"
      :pagesLength="paginationMeta?.last_page"
    />
    <OrdersInformationModal
      :isModalOpen="isModalOpen"
      :selectedOrder="selectedOrder"
      @closeModal="closeOrderDetails"
    />
    <PaymentAndOrderCompletionModal
      :isModalOpen="isConfirmOrderCompletionModalOpen"
      :selectedOrder="selectedOrder"
      @closeModal="closeConfirmOrderCompletionModal"
    />
    <EditOrderModal
      :isModalOpen="isEditModalOpen"
      :selectedOrder="selectedOrder"
      @closeModal="closeEditOrderModal"
    />
    <AssignDriverModal
      :isModalOpen="isAssignDriverModalOpen"
      :selectedOrder="selectedOrder"
      @closeModal="closeOrderAssignDriverModal"
    />
  </div>
  <MobileLoader
    v-if="isMobileDevice"
    :action="'fetchAllOrders'"
    :filterData="ordersFilter"
    :pagesLength="paginationMeta?.last_page"
    :isLoading="isLoading"
    :currentPage="currentPage"
    :currentPageAction="'setCurrentPage'"
  />
  <div v-if="!isLoading && allCreatedOrders.length === 0" class="no-orders-message">
    <p>{{ $t('no_deliveries') }}</p>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, onBeforeMount, onMounted, ref, toRaw } from 'vue';
import Table from '../../../../../components/table/TableComponent.vue';
import { adminOrdersTable } from '../../../../../services/tableDefinitionsService';
import OrdersInformationModal from './components/OrdersInformationModal/OrdersInformationModal.vue';
import PaymentAndOrderCompletionModal from './components/PaymentAndOrderCompletionModal/PaymentAndOrderCompletionModal.vue';
import EditOrderModal from './components/EditOrderModal/EditOrderModal.vue';
import AssignDriverModal from './components/AssignDriverModal/AssignDriverModal.vue';
import Pagination from '../../../../../components/PaginationV2/Pagination.vue';
import MobileLoader from '../../../../../components/PaginationV2/MobileLoader/MobileLoader.vue';
import MoonLoader from '../../../../../components/MoonLoader/MoonLoader.vue';
import { useState } from '../../../../../hooks/useState';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'OrdersTable',
  components: {
    OrdersInformationModal,
    PaymentAndOrderCompletionModal,
    Table,
    Pagination,
    MobileLoader,
    MoonLoader,
    EditOrderModal,
    AssignDriverModal,
  },
  setup() {
    const store = useStore();
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [isAssignDriverModalOpen, setIsAssignDriverModalOpen] = useState(false);
    const [isEditModalOpen, setIsEditModalOpen] = useState(false);
    const [isConfirmOrderCompletionModalOpen, setIsConfirmOrderCompletionModalOpen] =
      useState(false);
    const table = ref(adminOrdersTable);
    const selectedOrder = ref();
    const ordersFilter = computed(() => {
      return store.getters.getOrdersFilter;
    });
    const allCreatedOrders = computed(() => {
      return store.getters.receiveAllOrders;
    });
   
    const isLoading = computed(() => {
      return store.getters.isOrdersLoading;
    });
    const paginationMeta = computed(() => {
      return store.getters.getMeta;
    });
    const paginationLinks = computed(() => {
      return store.getters.getLinks;
    });
    const isMobileDevice = computed(() => {
      return store.getters.getIsMobileDevice;
    });
    const currentPage = computed(() => {
      return store.getters.getCurrentPage;
    });
    //details/info
    const openOrderDetails = (order) => {
      selectedOrder.value = order;
      setIsModalOpen(true);
    };
    const closeOrderDetails = () => {
      setIsModalOpen(false);
    };
    //edit order
    const openEditOrderModal = (order) => {
      selectedOrder.value = order;
      setIsEditModalOpen(true);
    };
    const closeEditOrderModal = () => {
      setIsEditModalOpen(false);
    };
    //cancel reservation
    const openCancelReservationModal = () => {
      // console.log('cancel reservation open');
    };
    const closeCancelReservationModal = () => {
      // console.log('cancel reservation close');
    };
    //assign driver modal
    const openOrderAssignDriverModal = async (order) => {
      selectedOrder.value = order;
      // console.log(toRaw(selectedOrder.value), 'selectedOrder.value');
      await store.dispatch('fetchAllAvailableDrivers', order.id);
      setIsAssignDriverModalOpen(true);
    };
    const closeOrderAssignDriverModal = () => {
      setIsAssignDriverModalOpen(false);
    };
    // openConfirmOrderCompletionModal
    const openConfirmOrderCompletionModal = (order) => {
      selectedOrder.value = order;
      setIsConfirmOrderCompletionModalOpen(true);
    };
    const closeConfirmOrderCompletionModal = () => {
      setIsConfirmOrderCompletionModalOpen(false);
    };
    const handleExtendReservation = () => {
      // console.log('handle extend reservation');
    };

    onBeforeMount(async () => {
      await store.dispatch('resetFilter');
      await store.dispatch('resetOrdersFilter');
      await store.dispatch('getDeliveryTypes');
      if (isMobileDevice) {
        await store.dispatch('clearMobileOrders');
        await store.dispatch('setCurrentPage', 1);
      }
      if (!allCreatedOrders.value.length) {
        await store.dispatch('fetchAllOrders', { page: 1, filter: {} });
      }
    });
    

    return {
      store,
      allCreatedOrders,
      openOrderDetails,
      closeOrderDetails,
      openEditOrderModal,
      closeEditOrderModal,
      openCancelReservationModal,
      closeCancelReservationModal,
      openOrderAssignDriverModal,
      closeOrderAssignDriverModal,
      openConfirmOrderCompletionModal,
      closeConfirmOrderCompletionModal,
      handleExtendReservation,
      selectedOrder,
      isModalOpen,
      isEditModalOpen,
      isAssignDriverModalOpen,
      isConfirmOrderCompletionModalOpen,
      table,
      paginationMeta,
      paginationLinks,
      ordersFilter,
      isLoading,
      isMobileDevice,
      currentPage,
    };
  },
});
</script>
