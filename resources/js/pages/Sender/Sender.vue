<template>
  <div class="page">
    <div id="sender-panel-component">
      <div id="sender-panel-card-component">
        <div class="img-text-wrapper">
          <img src="/icons/clock-cut-red.svg" alt="clock-icon-cut" />
          <h3>{{ $t('sender_panel') }}</h3>
        </div>
        <router-link to="/sender/deliveries">
          <CardComponent class="card-new" :cardHeight="120">
            <template #cardContent>
              <div class="sender-card">
                <div>
                  <h3>{{ $t('my_shipments') }}</h3>
                  <span>{{ $t('my_shipment_list') }}</span>
                </div>
                <div class="parcel-image">
                  <img :src="'/images/parcel.png'" alt="image" />
                </div>
              </div>
            </template>
          </CardComponent>
        </router-link>
      </div>
      <div id="sender-panel-table-component">
        <h3>{{ $t('latest_shipments') }}</h3>
        <div v-if="!latestThreeOrders" class="no-orders-message">
          <p>{{ $t('no_shipments') }}</p>
        </div>
        <table-component v-for="order in latestThreeOrders" :key="order.id" :table="table" :order="order"
          styleClass="orders-table"></table-component>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, onBeforeMount, watchEffect } from 'vue';
import { useStore } from 'vuex';
import TableComponent from '../../components/table/TableComponent.vue';
import CardComponent from '../../components/card/CardComponent.vue';
import { ordersTable } from '../../services/tableDefinitionsService';
import { IOrderCreatedAt } from '../../interfaces/IOrder.interface';
import './styles.scss';

export default defineComponent({
  name: 'SenderPanelComponent',
  components: {
    TableComponent,
    CardComponent,
  },
  setup() {
    const store = useStore();



    const latestThreeOrders = computed(() => {
      let orders = store.getters.getAllSenderOrders;
      if (orders.length > 0) {
        orders = orders.slice(0, 3);
        return orders.sort((a: IOrderCreatedAt, b: IOrderCreatedAt) => {
          return new Date(b.updated_at).getTime() - new Date(a.updated_at).getTime();
        });
      }
      return [];
    });

    watchEffect(() => {
      latestThreeOrders.value;
    });

    onBeforeMount(async () => {
      await store.dispatch('getSenderOrders');
    });

    return {
      store,
      latestThreeOrders,
      table: ordersTable,
    };
  },
});
</script>