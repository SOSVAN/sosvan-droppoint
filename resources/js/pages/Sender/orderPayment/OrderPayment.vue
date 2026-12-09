<template>
  <OrderCreationSteps :step="2" />
  <div class="main-payment-wrapper">
    <div>
      <Shipment ref="shipment" v-for="(item, index) in orderData" :key="index" :pickupCityName="item.pickup_city_name"
        :pickupDroppointName="item.pickup_name" :deliveryCityName="item.delivery_city_name"
        :deliveryDroppointName="item.drop_off_name" :deliveryAddress="item.drop_off_address"
        :deliveryApartment="item.drop_off_apartment"
        :deliveryZipCode="item.drop_off_zip_code"
        :shipmentImage="item?.images ? item?.images[0] : ''" :shipment-price="item.price" />
      <!--      <Bonus class="bonus-card" :orderData="orderData" />-->
    </div>
    <OrderPaymentType class="payment-card" :orderData="orderData" @validatePriceInput="isPriceInputValidFunction"
      :isPriceInputValid="isPriceValid" />
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import Shipment from './components/Shipment/Shipment.vue';
import OrderPaymentType from './components/OrderPaymentType/OrderPaymentType.vue';
import Bonus from './components/Bonus/Bonus.vue';
import OrderCreationSteps from '../../../components/OrderCreationSteps/OrderCreationSteps.vue';
import { useState } from '../../../hooks/useState';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'OrderPayment',
  components: { Shipment, OrderPaymentType, Bonus, OrderCreationSteps },
  setup() {
    const [isPriceValid, setIsPriceValid] = useState(false);
    const store = useStore();
    const orderData = computed(() => {
      return store.getters.getSenderOrderData;
    });
    return {
      orderData,
      setIsPriceValid,
      isPriceValid,
    };
  },
  methods: {
    isPriceInputValidFunction() {
      let allValid = true;

      this.$refs.shipment.forEach((shipmentComponent) => {
        if (!shipmentComponent.validatePrice()) {
          allValid = false;
        }
      });
      this.setIsPriceValid(allValid);
    },
  },
});
</script>
