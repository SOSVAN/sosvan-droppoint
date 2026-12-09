<template>
  <div class="page">
    <div class="main-page-container">
      <div class="header-content">
        <div class="container-with-icon">
          <img
            :src="'/icons/small-icons/clarity_administrator-solid.svg'"
            alt="icon"
            class="admin-icon"
          />
          <h3>{{ $t('shipment_administration').toUpperCase() }}</h3>
        </div>
        <ButtonComponent
          class="buttonFilter"
          @click="openFilterModal"
          :btnTitle="$t('filter')"
          :btnWidth="'8.875rem'"
          :btnHeight="'2.688rem'"
          :isIcon="true"
          :iconSrc="'/icons/small-icons/mi_filter.svg'"
        />
      </div>
      <div class="admin-header-divider"></div>
      <OrdersTable />
      <OrdersFilterModal :isModalOpen="isFilterModalOpen" @closeModal="closeFilterModal" />
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref } from 'vue';
import ButtonComponent from '../../../components/button/ButtonComponent.vue';
import OrdersTable from './components/OrdersTable/OrdersTable.vue';
import OrdersFilterModal from './components/OrdersFilterModal/OrdersFilterModal.vue';
import { useState } from '../../../hooks/useState';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'ShipmentAdministration',
  components: { ButtonComponent, OrdersTable, OrdersFilterModal },
  setup() {
    const store = useStore();
    const isFilterModalOpen = ref(false);
    const openFilterModal = () => {
      isFilterModalOpen.value = true;
    };
    const closeFilterModal = () => {
      isFilterModalOpen.value = false;
    };
    return {
      store,
      openFilterModal,
      closeFilterModal,
      isFilterModalOpen,
    };
  },
  data() {
    return {};
  },
  methods: {},
});
</script>
