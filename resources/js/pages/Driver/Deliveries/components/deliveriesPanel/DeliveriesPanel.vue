<template>
  <teleport to="body">
    <div id="delivery-order-modal">
      <ModalComponent v-if="isModalOpen" @close="isModalOpen = false" :headerWithBorder="!isShowingCancelConfirmation"
        :modal-title="isShowingCancelConfirmation ? '' : modalTitle" :fragileContent="fragileContent"
        :showButton="!isShowingCancelConfirmation"
        :additionalClass="isShowingCancelConfirmation ? 'cancel-confirmation-active' : ''">
        <template #body>
          <div v-if="reservationCancelledMessage" :key="'reservation-cancelled'">
            <ReservationCancelledMessage :visible="reservationCancelledMessage" />
          </div>
          <div v-else-if="cancelReservationConfirmation" :key="'cancel-confirmation'">
            <CancelReservationConfirmation @confirmCancel="cancelReservation"
              @denyCancel="() => (cancelReservationConfirmation = false)" />
          </div>

          <div v-else-if="!orderAccepted" :key="'order-details'">
            <OrderDetails :order="selectedOrder" :formatWeight="formatWeight" :images="selectedOrderImages"
              :mainImage="mainImage" @update:mainImage="setMainImage" />
          </div>

          <div v-else :key="'accepted-order-details'">
            <AcceptedOrderDetails :order="selectedOrder" :formatWeight="formatWeight" :cancelOrder="cancelOrder" />
          </div>
        </template>

        <template #modal-button>
          <ButtonComponent v-if="!orderAccepted" @click="acceptOrder" :btnTitle="$t('take_order')"
            :btnWidth="'15.125rem'" :disabled="isButtonLoading" :isLoading="isButtonLoading" />

          <ButtonComponent v-else @click="cancelOrder" :btnTitle="$t('delete_reservation')" :btnWidth="'15.125rem'"
            :disabled="isButtonLoading" :isLoading="isButtonLoading" />
        </template>
      </ModalComponent>
    </div>
    <div></div>
  </teleport>

  <div class="DriverDeliveriesContainer">
    <div class="deliveriesPanelHeader">
      <h3><i class="fas fa-bullhorn"></i>{{ $t('advertisements') }}</h3>

      <div class="button-container">
        <ButtonComponent class="filterButton" @click.prevent="refreshOrders()">
          <template #btnContent>
            <p><i class="fa-solid fa-arrows-rotate"></i>{{ $t('refresh') }}</p>
          </template>
        </ButtonComponent>

        <ButtonComponent class="filterButton" @click="openAdvertisementsFilter">
          <template #btnContent>
            <p><i class="fas fa-sliders-h"></i>{{ $t('filter') }}</p>
          </template>
        </ButtonComponent>
      </div>
    </div>

    <div :class="['cards-container', { 'no-orders': combinedItems.length === 0 }]">
      <div v-if="combinedItems.length === 0" class="no-orders-message">
        <p>{{ $t('no_shipments') }}</p>
      </div>
      <div class="testas-cards" v-if="combinedItems.length > 0">
        <OrderCards v-for="item in combinedItems" :key="item.key" :order="item.order" :type="item.type"
          :isMobile="isMobile" @clicked="openModal" @loadMore="loadMore" class="deliveries-card" />
        <div ref="loadMoreAnchor"></div>
      </div>
    </div>
    <MoonLoader v-if="isLoading" />
  </div>
  <DriverAdvertisementsFilterModal v-if="isAdvertisementsFilterOpen" @close="closeAdvertisementsFilter" @filter="applyAdvertisementsFilter" :initialFilters="currentFilters" />
</template>

<script lang="ts">
import { defineComponent, computed, onMounted, ref, watch } from 'vue';
import { useStore } from 'vuex';
import './deliveriesPanel.scss';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import ModalComponent from '../../../../../components/modal/Modal.vue';
import OrderDetails from '../orderDetails/OrderDetails.vue';
import AcceptedOrderDetails from '../acceptedOrderDetails/AcceptedOrderDetails.vue';
import OrderCards from '../ordercards/OrderCards.vue';
import CancelReservationConfirmation from '../cancelReservationConfirmation/CancelReservationConfirmation.vue';
import DriverAdvertisementsFilterModal from '../../../../../components/DriverAdvertisementsFilterModal.vue';
import { filterDeliveries } from '../../../../../services/filterDeliveriesService';
import MoonLoader from '../../../../../components/MoonLoader/MoonLoader.vue';
import { useI18n } from 'vue-i18n';
import ReservationCancelledMessage from '../reservationCancelledmessage/ReservationCancelledMessage.vue';
import { handleRequestSuccess } from '../../../../../helpers/handleRequest';

export default defineComponent({
  name: 'DeliveriesPanel',
  components: {
    CardComponent,
    ButtonComponent,
    ModalComponent,
    OrderDetails,
    AcceptedOrderDetails,
    OrderCards,
    CancelReservationConfirmation,
    DriverAdvertisementsFilterModal,
    MoonLoader,
    ReservationCancelledMessage,
  },
  setup() {
    const store = useStore();
    const { t } = useI18n();
    const isModalOpen = ref(false);
    const selectedOrder = ref<any | null>(null);
    const selectedOrderImages = ref([]);
    const mainImage = ref('');
    const reservationCancelled = ref(false);
    const cancelReservationConfirmation = ref(false);
    const reservationCancelledMessage = ref(false);
    const orderAccepted = ref(false);
    const isFilterOpen = ref(false);
    const isAdvertisementsFilterOpen = ref(false);
    const filteredOrders = ref([]);
    const displayedOrderCount = ref(9);
    const driverSettings = computed(() => store.getters.getDriverSettings);
    const cities = computed(() => store.getters.getCities);
    const isFilterUsed = ref(false);
    const isMobile = computed(() => window.innerWidth < 545);
    const isLoading = ref(false);
    const loadMoreAnchor = ref(null);
    const currentFilters = ref({
      pickupCity: '',
      deliveryCity: '',
      pickupType: '',
      deliveryType: ''
    });
    const orders = computed(() => store.getters.getOrdersByDriverSettings);
    const pickupCities = computed(() => store.getters.getPickupCities);
    const deliveryCities = computed(() => store.getters.getDeliveryCities);
    const isButtonLoading = computed(() => {
      return store.getters.isDriverButtonLoading;
    });

    const isShowingCancelConfirmation = computed(() => {
      return cancelReservationConfirmation.value || reservationCancelledMessage.value;
    });

    onMounted(async () => {
      await store.dispatch('getCities', { showAll: false });
      await store.dispatch('getDriverSettings');
      await store.dispatch('fetchOrders');
      store.dispatch('resetCitiesFilter');

      const observer = new IntersectionObserver(
        (entries) => {
          if (entries[0].isIntersecting && canLoadMore.value && isMobile.value) {
            loadMore();
          }
        },
        { threshold: 0.5 },
      );

      if (loadMoreAnchor.value) {
        observer.observe(loadMoreAnchor.value);
      }
    });
    const refreshOrders = async () => {
      await store.dispatch('fetchOrders');
      handleRequestSuccess('Užsakymai sėkmingai atnaujinti...');
    }

    const openAdvertisementsFilter = () => {
      isAdvertisementsFilterOpen.value = true;
    };

    const closeAdvertisementsFilter = () => {
      isAdvertisementsFilterOpen.value = false;
    };

    const applyAdvertisementsFilter = async (filters) => {
      try {
        // Išsaugome pritaikytus filtrus
        currentFilters.value = { ...filters };
        await store.dispatch('getDriverAdvertisements', filters);
        // Don't set isFilterUsed to true - advertisements use the regular orders state
        isFilterUsed.value = false;
      } catch (error) {
        console.error('Filter error:', error);
      }
    };

    const closeFilter = () => {
      isFilterOpen.value = false;
    };

    const openFilter = () => {
      isFilterOpen.value = true;
    };

    const filterOrders = ({ pickupCities, deliveryCities }) => {
      const filtered = filterDeliveries({
        store,
        pickupCities,
        deliveryCities,
      });

      filteredOrders.value = filtered;
      isFilterUsed.value = true;
      displayedOrderCount.value = 9;
    };

    watch(
      () => [pickupCities.value, deliveryCities.value],
      () => {
        const filtered = filterDeliveries({
          store,
          pickupCities: pickupCities.value,
          deliveryCities: deliveryCities.value,
        });
        filteredOrders.value = filtered;
      },
      { deep: true },
    );

    const combinedItems = computed(() => {
      if (isFilterUsed.value && filteredOrders.value.length === 0) {
        return [];
      }

      if (!isFilterUsed.value && orders.value.length === 0) {
        return [];
      }

      let currentOrders = isFilterUsed.value ? filteredOrders.value : orders.value;
      let items = currentOrders.slice(0, displayedOrderCount.value).map((order) => ({
        type: 'order',
        key: order.id,
        order,
      }));

      if (canLoadMore.value) {
        items.push({
          type: 'loadMore',
          key: 'loadMore',
        });
      }

      return items;
    });

    const canLoadMore = computed(() => {
      const currentOrders = filteredOrders.value.length > 0 ? filteredOrders.value : orders.value;
      return currentOrders.length > displayedOrderCount.value;
    });

    const loadMore = () => {
      if (canLoadMore.value) {
        isLoading.value = true;

        setTimeout(() => {
          const currentOrders = isFilterUsed.value ? filteredOrders.value : orders.value;
          let newOrdersToDisplay = 10;

          const remainingOrders = currentOrders.length - displayedOrderCount.value;
          if (remainingOrders < newOrdersToDisplay) {
            newOrdersToDisplay = remainingOrders;
          }
          displayedOrderCount.value += newOrdersToDisplay;
          isLoading.value = false;
        }, 1000);
      }
    };

    const setMainImage = (image: string) => {
      mainImage.value = image;
    };

    const getImagePaths = (order: { images: string; id: string }, single = false) => {
      if (order.images) {
        let images = JSON.parse(order.images);
        if (single) {
          return `/storage/order/${order.id}/${images[0]}`;
        }
        return images.map((image: string) => `/storage/order/${order.id}/${image}`);
      } else {
        return single ? '/images/default-image.jpg' : ['/images/default-image.jpg'];
      }
    };

    const openModal = (order: any) => {
      selectedOrder.value = order;
      orderAccepted.value = false;
      isModalOpen.value = true;
      selectedOrderImages.value = getImagePaths(order);
      mainImage.value = getImagePaths(order, true);
    };

    const formatWeight = (weightString) => {
      let weight = parseFloat(weightString);
      weight = parseFloat(weight.toPrecision(3));
      return weight.toString().replace(/(\.0+|(\.0*[1-9])0+)$/, '$2');
    };

    const modalTitle = computed(() => {
      if (!selectedOrder.value) return '';

      const order = selectedOrder.value;

      // From label: office or drop point
      const fromLabel = order.pickup_type === 'office' ? t('office') : t('drop_point');

      // To label: drop point / paštomatas / address
      let toLabel = '';
      if (order.delivery_type?.name === 'drop_point') {
        toLabel = order.is_udrop ? t('pastomatas') : t('drop_point');
      } else if (order.delivery_type?.name === 'address') {
        toLabel = t('address');
      }

      return `${fromLabel} - ${toLabel}`;
    });

    const fragileContent = computed(() => {
      if (selectedOrder.value?.fragile) {
        return t('fragile_shipment');
      }
      return '';
    });

    const acceptOrder = async () => {
      console.log(`Accept order`)
      if (selectedOrder.value) {
        await store
          .dispatch('reserveOrder', { order_id: selectedOrder.value.id, translate: t })
          .then((e) => {
            console.log(e);
            orderAccepted.value = true;
            store.dispatch('fetchOrders');
          }).catch((error) => {
            orderAccepted.value = false;
            store.dispatch('fetchOrders');
            isModalOpen.value = false;
          })
      }
    };

    const cancelOrder = () => {
      cancelReservationConfirmation.value = true;
    };

    const cancelReservation = async () => {
      await store.dispatch('cancelOrderReservation', {
        order_id: selectedOrder.value.id,
        translate: t,
      });

      await store.dispatch('fetchOrders');

      reservationCancelledMessage.value = true;
      cancelReservationConfirmation.value = false;

      setTimeout(() => {
        reservationCancelledMessage.value = false;
        isModalOpen.value = false;
      }, 5000);
    };

    const closeModal = () => {
      isModalOpen.value = false;
      orderAccepted.value = false;
    };

    return {
      orders,
      refreshOrders,
      canLoadMore,
      loadMore,
      getImagePaths,
      combinedItems,
      isModalOpen,
      openModal,
      selectedOrder,
      selectedOrderImages,
      mainImage,
      setMainImage,
      formatWeight,
      acceptOrder,
      orderAccepted,
      cancelOrder,
      closeModal,
      reservationCancelled,
      cancelReservation,
      cancelReservationConfirmation,
      reservationCancelledMessage,
      closeFilter,
      isFilterOpen,
      openFilter,
      filterOrders,
      openAdvertisementsFilter,
      closeAdvertisementsFilter,
      applyAdvertisementsFilter,
      isAdvertisementsFilterOpen,
      driverSettings,
      cities,
      isMobile,
      isLoading,
      loadMoreAnchor,
      t,
      modalTitle,
      fragileContent,
      isShowingCancelConfirmation,
      isButtonLoading,
      currentFilters
    };
  },
});
</script>
<style lang="scss">
.button-container {
  display: flex;
  gap: 4px;
}
</style>