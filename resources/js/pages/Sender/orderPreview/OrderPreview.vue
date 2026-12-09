<template>
  <!-- <div class="page"> -->
  <OrderCreationSteps :step="1" />
  <div class="main-container">
    <div class="order-information-card-wrapper" v-for="(item, index) in orderData" :key="index">
      <div class="border-divider" v-if="orderData.length > 0 && index !== 0"></div>
      <OrderInformation
        class="order-information-card"
        :arrayIndex="index"
        :pickupCityName="item.pickup_city_name"
        :pickupDroppointName="item.pickup_name"
        :deliveryCityName="item.delivery_city_name"
        :deliveryDroppointName="item.drop_off_name"
        :senderPhone="item.sender_phone"
        :recipientPhone="item.recipient_phone"
        :shipmentWeight="item.order_weight"
        :udropSize="item.udrop_size"
        :shipmentPrice="item.item_price"
        :shipmentDescription="item.order_description"
        :shipmentType="item.order_type"
        :isShipmentFragile="item.fragile"
        :deliveryAddress="item.drop_off_address"
        :deliveryApartment="item.drop_off_apartment"
        :deliveryZipCode="item.drop_off_zip_code"
        :droppointType="item.droppoint_type"
        :shipmentLength="item.length"
        :shipmentWidth="item.width"
        :shipmentHeight="item.height"
      />
      <OrderPhoto :arrayIndex="index" v-model:uploadedImages="item.images" />
      <div class="bottom-buttons-wrapper" v-if="index === orderData.length - 1">
        <Button
          v-for="(button, index) in buttons"
          v-bind:class="[index !== 1 ? 'button-back' : '']"
          :key="index"
          @click="handleButtonAction(button.action)"
          :btnTitle="$t(button.title)"
          :btnWidth="'10rem'"
          :btnHeight="'2.688rem'"
        />
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import OrderInformation from './components/OrderInformation/OrderInformation.vue';
import OrderPhoto from './components/OrderPhoto/OrderPhoto.vue';
import Button from '../../../components/button/ButtonComponent.vue';
import OrderCreationSteps from '../../../components/OrderCreationSteps/OrderCreationSteps.vue';
import { useStore } from 'vuex';
import { useRouter } from 'vue-router';
import { routesConst } from '../../../routes';
import './styles.scss';

export default defineComponent({
  name: 'OrderPreview',
  components: { OrderInformation, OrderPhoto, Button, OrderCreationSteps },
  setup() {
    const store = useStore();
    const isAuthorized = computed(() => {
      return !store.getters.getIsGuestUser;
    });
    const orderData = computed(() => {
      return store.getters.getSenderOrderData;
    });
    const citiesAndDrops = computed(() => {
      return store.getters.getSelectedCitiesAndDrops;
    });
    return {
      orderData,
      citiesAndDrops,
      isAuthorized,
    };
  },
  data() {
    return {
      buttons: [
        { title: 'back', action: 'back' },
        { title: 'next', action: 'next' },
      ],
    };
  },
  methods: {
    handleBack() {
      this.$router.back();
    },
    handleNext() {
      if (! this.isAuthorized) {
        this.$router.push({ name: routesConst.SenderUnauthorizedOrderPaymentPage });
      } else {
        this.$router.push({ name: routesConst.SenderOrderPaymentPage });
      }
    },
    handleButtonAction(action: string) {
      switch (action) {
        case 'back':
          this.handleBack();
          break;
        case 'next':
          this.handleNext();
          break;
      }
    },
  },
});
</script>
