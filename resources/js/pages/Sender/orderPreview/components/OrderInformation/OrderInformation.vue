<template>
  <CardComponent
    class="card-order-information-content"
    :id="`orderInfo${arrayIndex}`"
    :cardHeight="619"
    :isToggleBtn="true"
  >
    <template #cardContent>
      <div class="order-information-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('shipment_info') }}</p>
        </div>
        <div class="flex-container">
          <div class="left-side-wrapper">
            <div>
              <div class="data-title-wrapper">
                <p class="data-title">{{ $t('shipment_pickup_city') }}:</p>
              </div>
              <p class="data">
                <span class="span">{{ pickupDroppointName }}</span>
                {{ pickupCityName }}

              </p>
            </div>
            <div>
              <div class="data-title-wrapper">
                <p class="data-title">
                  {{ $t('shipment_delivery_city') }}:
                  <img 
                    v-if="droppointType === 'udrop'" 
                    src="/icons/ltpastas.svg" 
                    alt="udrop" 
                    class="delivery-type-icon"
                  />
                  <img 
                    v-else-if="droppointType === 'drop_point'" 
                    src="/icons/sosvan-marker.svg" 
                    alt="drop point" 
                    class="delivery-type-icon"
                  />
                </p>
              </div>
              <p class="data">
                <span class="span-wrapper">{{
                  deliveryAddress ? deliveryAddress : deliveryDroppointName
                }}</span>
                <span v-if="deliveryApartment" class="span-wrapper"> Butas {{ deliveryApartment }}</span>
                {{ deliveryCityName }}
                <span v-if="deliveryZipCode" class="span-wrapper"> {{ deliveryZipCode }}</span>
              </p>
            </div>
            <div>
              <div class="data-title-wrapper">
                <p class="data-title">{{ $t('sender_contacts') }}:</p>
              </div>
              <p class="data">+{{ senderPhone }}</p>
            </div>
            <div>
              <div class="data-title-wrapper">
                <p class="data-title">{{ $t('recipient_contacts') }}:</p>
              </div>
              <p class="data">+{{ recipientPhone }}</p>
            </div>
          </div>
          <div>
            <div>
              <div class="data-title-wrapper">
                <p class="data-title">{{ udropSize ? $t('shipment_size') : $t('shipment_weight') }}:</p>
              </div>
              <p class="data">
                <span v-if="udropSize">{{ getUdropSizeDetails(udropSize) }}</span>
                <span v-else>{{ shipmentWeight }} kg</span>
              </p>
            </div>
            <div>
              <div class="data-title-wrapper">
                <p class="data-title">{{ $t('shipment_value') }}:</p>
              </div>
              <p class="data">{{ shipmentPrice }} Eur</p>
            </div>
            <div>
              <div class="data-title-wrapper">
                <p class="data-title">{{ $t('shipment_contents') }}:</p>
              </div>
              <p class="shipment-description">
                {{ shipmentDescription }}
              </p>
            </div>
            <div v-if="shipmentLength && shipmentWidth && shipmentHeight">
              <div class="data-title-wrapper">
                <p class="data-title">{{ $t('shipment_dimensions') }}:</p>
              </div>
              <p class="data">
                {{ shipmentLength }} x {{ shipmentWidth }} x {{ shipmentHeight }} cm
              </p>
            </div>
          </div>
          <div>
            <div class="additional-shipment-info">
              <img
                v-if="shipmentType === 'Personal'"
                :src="'/icons/small-icons/small-dezute.svg'"
                alt="icon"
              />
              <img
                v-if="shipmentType === 'Business'"
                :src="'/icons/small-icons/small-verslas.svg'"
                alt="icon"
              />
              <span v-if="shipmentType === 'Personal'">{{ $t('personal') }}</span>
              <span v-if="shipmentType === 'Business'">{{ $t('business') }}</span>
            </div>
            <div v-if="isShipmentFragile === 1" class="additional-shipment-info">
              <img src="/icons/small-icons/checkbox-icon-small.svg" alt="icon-checkbox" />
              <span>{{ $t('fragile_shipment') }}</span>
            </div>
          </div>
        </div>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import './styles.scss';

export default defineComponent({
  name: 'OrderInformation',
  components: { CardComponent },
  props: {
    pickupCityName: {
      type: String,
    },
    pickupDroppointName: {
      type: String,
    },
    deliveryCityName: {
      type: String,
    },
    deliveryDroppointName: {
      type: String,
    },
    deliveryAddress: {
      type: String,
    },
    deliveryApartment: {
      type: String,
    },
    deliveryZipCode: {
      type: String,
    },
    senderPhone: {
      type: String,
    },
    recipientPhone: {
      type: String,
    },
    shipmentWeight: {
      type: String,
    },
    udropSize: {
      type: String,
    },
    shipmentPrice: {
      type: String,
    },
    shipmentDescription: {
      type: String,
    },
    shipmentType: {
      type: String,
    },
    isShipmentFragile: {
      type: Number,
    },
    arrayIndex: {
      type: Number,
    },
    droppointType: {
      type: String,
    },
    shipmentLength: {
      type: String,
    },
    shipmentWidth: {
      type: String,
    },
    shipmentHeight: {
      type: String,
    },
  },
  setup() {},
  data() {
    return {
      udropPricing: [],
    };
  },
  async mounted() {
    // Load udrop pricing data
    try {
      const response = await fetch('/api/pricing/size/udrop?route_type=droppoint_to_udrop');
      const pricing = await response.json();
      this.udropPricing = pricing;
    } catch (error) {
      console.error('Error loading udrop pricing:', error);
    }
  },
  methods: {
    getUdropSizeLabel(udropSizeId: string) {
      if (!this.udropPricing || !udropSizeId) return udropSizeId;
      
      const pricing = this.udropPricing.find(p => p.id == udropSizeId);
      return pricing ? pricing.label : udropSizeId;
    },
    getUdropSizeDetails(udropSizeId: string) {
      if (!this.udropPricing || !udropSizeId) return udropSizeId;
      
      const pricing = this.udropPricing.find(p => p.id == udropSizeId);
      if (!pricing) return udropSizeId;
      
      // Return detailed information: label, description, and price
      return `${pricing.label} (${pricing.description}) - ${pricing.price}€`;
    },
  },
});
</script>
