<template>
  <ModalComponent
    v-if="isModalShowing"
    @close="$emit('closeModal')"
    :modalWidth="'42rem'"
    :modalHeight="'auto'"
    :modal-title-wihout-border="false"
  >
    <template v-slot:header>
      <h3 class="title">{{ $t('our_shipping_prices') }}</h3>
    </template>
    <template v-slot:body>
      <div class="modal-body-wrapper">
        <!-- UDrop pricing -->
        <div v-if="droppointType === 'udrop'" class="udrop-pricing">
          <h4 class="pricing-title">{{ $t('udrop_pricing') }}</h4>
          <div v-if="sizePricing.length > 0">
            <div v-for="item in sizePricing" :key="item.id" class="pricing-item">
              <span class="size-label">{{ item.label }}:</span>
              <span class="size-description">({{ item.description }})</span>
              <span class="price">{{ item.price }} €</span>
            </div>
          </div>
          <div v-else class="loading">{{ $t('loading_pricing') }}</div>
        </div>

        <!-- DropPoint pricing -->
        <div v-else-if="droppointType === 'drop_point'" class="droppoint-pricing">
          <h4 class="pricing-title">{{ $t('droppoint_pricing') }}</h4>
          <div v-if="weightPricing.length > 0">
            <div v-for="item in weightPricing" :key="item.id" class="pricing-item">
              <span class="weight-range">{{ item.description }}</span>
              <span class="price">{{ item.price }} EUR</span>
            </div>
          </div>
          <div v-else class="loading">{{ $t('loading_pricing') }}</div>
        </div>

        <!-- Address pricing -->
        <div v-else-if="deliveryType === 'address'" class="address-pricing">
          <h4 class="pricing-title">{{ $t('address_pricing') }}</h4>
          <div v-if="weightPricing.length > 0">
            <div v-for="item in weightPricing" :key="item.id" class="pricing-item">
              <span class="weight-label">{{ item.label }}:</span>
              <span class="weight-description">({{ item.description }})</span>
              <span class="price">{{ item.price }} €</span>
            </div>
          </div>
          <div v-else class="loading">{{ $t('loading_pricing') }}</div>
        </div>

        <!-- Default pricing when type is not determined -->
        <div v-else class="default-pricing">
          <p class="info-text">{{ $t('select_droppoint_to_see_pricing') }}</p>
        </div>
      </div>
    </template>
    <template v-slot:button>
      <div class="button-wrapper">
        <button @click="$emit('closeModal')" class="close-button">
          {{ $t('close') }}
        </button>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted, watch } from 'vue';
import ModalComponent from '../modal/Modal.vue';
// Direct API calls instead of PricingService
import './styles.scss';

interface WeightPricing {
  id: number;
  type: 'weight';
  category: 'drop_point' | 'address';
  route_type: string;
  price_for: 'sender' | 'driver' | 'business_sender';
  label: string;
  description: string;
  min_value: number;
  max_value: number;
  price: number;
  is_active: boolean;
}

interface SizePricing {
  id: number;
  type: 'size';
  category: 'udrop';
  route_type: string;
  price_for: 'sender' | 'driver' | 'business_sender';
  label: string;
  description: string;
  price: number;
  is_active: boolean;
  order: number;
}

export default defineComponent({
  name: 'PricingModal',
  components: {
    ModalComponent,
  },
  props: {
    isModalShowing: {
      type: Boolean,
      required: true,
    },
    droppointType: {
      type: String,
      default: null,
    },
    deliveryType: {
      type: String,
      default: 'drop_point',
    },
    pickupPreference: {
      type: String,
      default: 'drop_point',
    },
  },
  emits: ['closeModal'],
  setup(props) {
    const weightPricing = ref<WeightPricing[]>([]);
    const sizePricing = ref<SizePricing[]>([]);

    const loadPricingData = async () => {
      try {
        // console.log('PricingModal loadPricingData - droppointType:', props.droppointType, 'deliveryType:', props.deliveryType, 'pickupPreference:', props.pickupPreference);
        
        // Check if this is business pricing (based on current route or context)
        const isBusinessPricing = window.location.pathname.includes('/business/');
        const apiPrefix = isBusinessPricing ? '/api/business/pricing' : '/api/pricing';
        
        // Determine pickup prefix (office or droppoint)
        const pickupPrefix = props.pickupPreference === 'office' ? 'office' : 'droppoint';
        
        if (props.droppointType === 'udrop') {
          const routeType = `${pickupPrefix}_to_udrop`;
          // console.log('Loading udrop pricing with route_type:', routeType);
          const response = await fetch(`${apiPrefix}/size/udrop?route_type=${routeType}`);
          sizePricing.value = await response.json();
        } else if (props.droppointType === 'drop_point') {
          const routeType = `${pickupPrefix}_to_droppoint`;
          // console.log('Loading droppoint pricing with route_type:', routeType);
          const response = await fetch(`${apiPrefix}/weight/drop_point?route_type=${routeType}`);
          weightPricing.value = await response.json();
        } else if (props.deliveryType === 'address') {
          // For address delivery, use address category
          const routeType = `${pickupPrefix}_to_address`;
          // console.log('Loading address pricing with route_type:', routeType);
          const response = await fetch(`${apiPrefix}/weight/address?route_type=${routeType}`);
          const data = await response.json();
          // console.log('Address pricing data:', data);
          weightPricing.value = data;
        }
      } catch (error) {
        console.error('Error loading pricing data:', error);
      }
    };

    onMounted(() => {
      if (props.droppointType || props.deliveryType === 'address') {
        loadPricingData();
      }
    });

    watch(() => [props.droppointType, props.deliveryType, props.pickupPreference], () => {
      if (props.droppointType || props.deliveryType === 'address') {
        loadPricingData();
      }
    });

    return {
      weightPricing,
      sizePricing
    };
  }
});
</script>
