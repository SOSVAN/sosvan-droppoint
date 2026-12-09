<template>
  <div class="page">
    <div class="sender-deliveries-container">
      <div class="sender-deliveries-header">
        <img :src="boxIcon" alt="Box Icon" />
        <h3>{{ $t('my_shipments') }}</h3>
      </div>
      <div class="sender-deliveries-buttons">
        <ButtonComponent
          v-on:click="handleOpenModal"
          :btnWidth="'9.563rem'"
          :btnHeight="'2.688rem'"
        >
          <template #btnContent>
            <p>
              <i class="fa fa-plus" aria-hidden="true" style="margin-right: 5px"></i
              >{{ $t('new_shipment') }}
            </p>
          </template>
        </ButtonComponent>
        <ButtonComponent
          class="whiteButton"
          v-on:click="openFilter"
          :btnWidth="'7.188rem'"
          :btnHeight="'2.688rem'"
        >
          <template #btnContent>
            <p><i class="fas fa-sliders-h"></i>{{ $t('filter') }}</p>
          </template>
        </ButtonComponent>
      </div>
      <div v-if="orders.length === 0" class="no-orders-message">
        <p>{{ $t('no_deliveries') }}</p>
      </div>
      <div v-if="orders.length > 0">
        <table-component
          v-for="order in orders"
          :key="order"
          :table="table"
          :order="order"
          styleClass="orders-table"
        ></table-component>
        <Pagination
          :meta="pageMeta"
          :links="pageLinks"
          :action="'getSenderOrders'"
          :pagesLength="pageMeta.last_page"
          :filterData="ordersFilter"
        />
        <MobileLoader
          v-if="isMobileDevice"
          :action="'getSenderOrders'"
          :filterData="ordersFilter"
          :pagesLength="pageMeta?.last_page"
          :isLoading="isLoading"
          :currentPage="senderCurentPage"
          :currentPageAction="'setSenderCurrentPage'"
        />
      </div>
    </div>
    <FilterOrdersComponent v-if="isFilterOpen" @close-filter="closeFilter" />
    <TransportationTypeModal :showModal="isModalOpen" @closeModal="handleCloseModal" />
    <div ref="infiniteScrollAnchor"></div>
  </div>
</template>

<script lang="ts">
import { ref, onMounted, computed, onBeforeMount } from 'vue';
import { useStore } from 'vuex';
import TableComponent from '../../../components/table/TableComponent.vue';
import ButtonComponent from '../../../components/button/ButtonComponent.vue';
import { ordersTable } from '../../../services/tableDefinitionsService';
import { filterOrdersTable } from '../../../services/filterOrdersService';
import boxIcon from '/images/fluent-box-icon.png';
import FilterOrdersComponent from '../../../components/filterOrdersComponent/FilterOrdersComponent.vue';
import TransportationTypeModal from './components/TransportationTypeModal/TransportationTypeModal.vue';
import './style.scss';
import Pagination from '../../../components/PaginationV2/Pagination.vue';
import MobileLoader from '../../../components/PaginationV2/MobileLoader/MobileLoader.vue';

export default {
  name: 'Deliveries',
  components: {
    TableComponent,
    ButtonComponent,
    FilterOrdersComponent,
    TransportationTypeModal,
    Pagination,
    MobileLoader,
  },
  setup() {
    const store = useStore();

    const ordersFilter = computed(() => {
      return store.getters.getSenderOrdersFilter;
    });

    const pageMeta = computed(() => {
      return store.getters.getSenderMeta;
    });
    const pageLinks = computed(() => {
      return store.getters.getSenderLinks;
    });
    const isMobileDevice = computed(() => {
      return store.getters.getIsMobileDevice;
    });
    const isLoading = computed(() => {
      return store.getters.isSenderOrdersLoading;
    });
    const senderCurentPage = computed(() => {
      return store.getters.getSenderCurrentPage;
    });

    const table = ref(ordersTable);
    const orders = computed(() => {
      return store.getters.getAllSenderOrders;
    });
    const isFilterOpen = ref(false);
    const isModalOpen = ref(false);
    const infiniteScrollAnchor = ref(null);

    onBeforeMount(async () => {

      await store.dispatch('getDeliveryTypes');
      await store.dispatch('resetFilter');
      await store.dispatch('resetSenderOrdersFilter');
      if (isMobileDevice) {
        await store.dispatch('clearSenderMobileOrders');
        await store.dispatch('setSenderCurrentPage', 1);
      }
      if (!orders.value.length) {
        await store.dispatch('getSenderOrders', { page: 1, filter: {} });
      }
    });

    const openFilter = () => {
      isFilterOpen.value = true;
    };

    const closeFilter = () => {
      isFilterOpen.value = false;
    };

    const handleOpenModal = () => {
      isModalOpen.value = true;
    };

    const handleCloseModal = () => {
      isModalOpen.value = false;
    };

    return {
      orders,
      table,
      boxIcon,
      ordersFilter,
      isFilterOpen,
      openFilter,
      closeFilter,
      isModalOpen,
      handleOpenModal,
      handleCloseModal,
      infiniteScrollAnchor,
      isLoading,
      pageMeta,
      pageLinks,
      isMobileDevice,
      senderCurentPage,
    };
  },
};
</script>
