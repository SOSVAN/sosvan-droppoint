<template>
  <div class="modal-container-parent">
    <div class="modal-left-column">
      <div class="modal-image">
        <img :src="images.length ? mainImage : '/images/default-image.jpg'" :alt="$t('order_photo')" />
        <div class="modal-images" v-if="images.length > 1">
          <img v-for="(image, index) in images.slice(0, 3)" :key="index" :src="image" :alt="$t('order_photo')"
            @click="setMainImage(image)" />
        </div>
      </div>

      <!-- Google Maps Route - PO nuotrauka -->
      <RouteMap v-if="pickupLocation && deliveryLocation" :pickup="pickupLocation" :delivery="deliveryLocation" class="modal-map" />
    </div>

    <div class="modal-delivery-content">
      <div>
        <p class="content-title">{{ $t('shipping_from') }}:</p>
        <p class="content" v-if="order?.pickup_type === 'office'">
          {{ order?.pickup_address || '' }}, {{ order?.pickup_address_city || '' }}
        </p>
        <p class="content" v-else>
          {{ order?.pickup?.address || '' }}, {{ order?.pickup_city?.name || '' }}
        </p>
      </div>
      <div>
        <p class="content-title">{{ $t('shipping_to') }}:</p>
        <p class="content" v-if="order?.delivery_type?.name === 'drop_point'">
          <span v-if="order.is_udrop">
            {{ order?.drop_off?.address || '' }}, {{ order?.delivery_city?.name || '' }} (Pastomatas)
          </span>
          <span v-else>
            {{ order?.drop_off?.address || '' }}, {{ order?.delivery_city?.name || '' }}
          </span>
        </p>
        <p class="content" v-else-if="order?.delivery_type?.name === 'address'">
          {{ order?.drop_off || '' }}
        </p>
      </div>
      <div>
        <p class="content-title" v-if="order.is_udrop">{{ $t('udrop_size') }}</p>
        <p class="content-title" v-else>{{ $t('weight') }}</p>
        <p class="content" v-if="order?.is_udrop && order?.udrop_info">
          {{ order?.udrop_info?.label }} ({{ order?.udrop_info?.dimensions }})
        </p>
        <p class="content" v-else-if="order?.is_udrop && order?.udrop_size">
          Udrop {{ order?.udrop_size }}
        </p>
        <p class="content" v-else>
          <span v-if="(order?.order_details?.order_weight || 0) > 40">
            {{ $t('shipment_too_heavy') }}
          </span>
          <span v-else>
            {{ formatWeight(order?.order_details?.order_weight || 0) }} kg
          </span>
        </p>
      </div>
      <div v-if="order?.order_details?.length || order?.order_details?.width || order?.order_details?.height">
        <p class="content-title">{{ $t('shipment_dimensions') }}:</p>
        <p class="content">
          {{ order?.order_details?.length || 0 }} x 
          {{ order?.order_details?.width || 0 }} x 
          {{ order?.order_details?.height || 0 }} cm
        </p>
      </div>
      <div v-if="order?.price != null && Number(order?.price) > 0">
        <p class="content-title">{{ $t('cost_of_transportation') }}:</p>
        <p class="content">{{ order?.price ?? '' }} Eur</p>
      </div>
      <div v-if="getUser.driver_data">
        <p class="content-title">Vežėjo kodas:</p>
        <p class="content"><b>{{ getUser.driver_data.driver_code }}</b></p>
      </div>
      <div v-if="order?.pickup_deadline_note">
        <p class="content-title">{{ $t('pickup_deadline_note') }}:</p>
        <p class="content transport-info-value">{{ order.pickup_deadline_note }}</p>
      </div>
      <div class="aditional-info-container">
        <div class="info-texts-container">
          <p class="aditional-title">{{ $t('shipping_conditions') }}:</p>
          <div class="conditions-list">
            <p class="aditional-text">{{ $t('shipping_condition_text_new') }}</p>
            <p class="aditional-text">{{ $t('reservation_pickup_text') }}</p>
          </div>
        </div>
        <div class="conditions-icons">
          <img :src="'/icons/5hour-icon.png'" class="aditional-image" />
          <img :src="'/icons/1hour-icon.svg'" class="aditional-image" />
        </div>
      </div>
      <div class="warning-container">
        <span>
          <img :src="'/icons/small-icons/allert-grey.svg'" />
        </span>
        <p>
          {{ $t('if_not_deliveried_text_new') }}
        </p>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import './orderDetails.scss';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';
import RouteMap from '../../../../../components/RouteMap/RouteMap.vue';
import { defineComponent, computed } from 'vue';
import { useStore } from 'vuex';
export default defineComponent({
  components: {
    ButtonComponent,
    RouteMap,
  },
  props: {
    order: {
      type: Object,
      required: true,
    },
    formatWeight: {
      type: Function,
      required: true,
    },
    images: {
      type: Array,
      required: true,
    },
    mainImage: {
      type: String,
      required: true,
    },
  },
  setup(props) {
    const store = useStore();
    const getUser = computed(() => store.getters.getUser);

    // Paėmimo adresas
    const pickupLocation = computed(() => {
      const order = props.order;
      if (!order) return null;

      console.log('🔍 PICKUP DEBUG:', {
        pickup_type: order.pickup_type,
        pickup_address: order.pickup_address,
        pickup_address_city: order.pickup_address_city,
        pickup: order.pickup,
        pickup_city: order.pickup_city
      });

      // OFFICE: naudoja pickup_address, pickup_address_city
      if (order.pickup_type === 'office') {
        const result = {
          address: order.pickup_address || '',
          city: order.pickup_address_city || '',
          coordinates: null, // Reikės geocoding
        };
        console.log('📍 PICKUP OFFICE RESULT:', result);
        return result;
      }

      // DROP_POINT: naudoja pickup relationship
      if (order.pickup_type === 'drop_point' && order.pickup) {
        const result = {
          address: order.pickup.address || '',
          city: order.pickup_city?.name || '',
          coordinates: order.pickup.coordinates || null,
        };
        console.log('📍 PICKUP DROP_POINT RESULT:', result);
        return result;
      }

      console.log('❌ PICKUP: No valid pickup type found');
      return null;
    });

    // Pristatymo adresas
    const deliveryLocation = computed(() => {
      const order = props.order;
      if (!order) return null;

      console.log('🔍 DELIVERY DEBUG:', {
        delivery_type: order.delivery_type,
        drop_off: order.drop_off,
        delivery_city: order.delivery_city
      });

      // DROP_POINT / UDROP: naudoja drop_off relationship
      if (order.delivery_type?.name === 'drop_point' && order.drop_off) {
        const result = {
          address: order.drop_off.address || '',
          city: order.delivery_city?.name || '',
          coordinates: order.drop_off.coordinates || null,
        };
        console.log('📍 DELIVERY DROP_POINT RESULT:', result);
        return result;
      }

      // ADDRESS: naudoja drop_off string lauką + delivery_city.name (backend siunčia)
      if (order.delivery_type?.name === 'address') {
        const result = {
          address: order.drop_off || '',
          city: order.delivery_city?.name || '',
          coordinates: null, // Reikės geocoding
        };
        console.log('📍 DELIVERY ADDRESS RESULT:', result);
        return result;
      }

      console.log('❌ DELIVERY: No valid delivery type found');
      return null;
    });

    return {
      getUser,
      pickupLocation,
      deliveryLocation,
    }
  },
  methods: {
    setMainImage(image) {
      this.$emit('update:mainImage', image);
    },
  },
});
</script>
