<template>
  <CardComponent v-if="type === 'order' || (type === 'loadMore' && !isMobile)">
    <template #cardContent>
      <div v-if="type === 'order'">
        <img :src="getImagePath" class="card-image" />
        <div class="card-content">
          <h2>
            <template v-if="order?.pickup_type === 'office'">
              {{ order?.pickup_address_city || '' }}
            </template>
            <template v-else>
              {{ order?.pickup_city?.name || '' }}
            </template>
            <template v-if="(order?.pickup_type === 'office' ? (order?.pickup_address_city) : (order?.pickup_city?.name)) && (order?.delivery_type?.name === 'address' ? order?.delivery_city_name : order?.delivery_city?.name)"> - </template>
            <template v-if="order?.delivery_type?.name === 'address'">
              {{ '-' + (order?.delivery_city_name || order?.delivery_city?.name || '') }}
            </template>
            <template v-else-if="order?.delivery_city">
              {{ order.delivery_city.name }}
            </template>
            <span v-if="order?.fragile" class="fragile-span"
              ><img :src="'/icons/small-icons/fragile.svg'"
            /></span>
          </h2>
          <p class="delivery-types-names">
            <span v-if="order?.pickup_type === 'office'">{{ $t('office') }}</span>
            <span v-else>{{ $t('drop_point') }}</span>
            -
            {{ 
              order?.delivery_type?.name === 'drop_point' 
                ? (order.is_udrop ? $t('pastomatas') : $t('drop_point'))
                : $t('address') 
            }}
          </p>
          <p v-if="order?.price != null">{{ $t('price') }}: {{ order?.price }} €</p>
        </div>
        <ButtonComponent class="triggerGreyButton" @click="$emit('clicked', order)">
          <template #btnContent>
            <p>{{ $t('more') }}</p>
          </template>
        </ButtonComponent>
      </div>
      <div v-else-if="type === 'loadMore'" class="load-more-card">
        <button @click="$emit('loadMore')" class="loadMore-button">
          <i class="fas fa-redo-alt"></i>
          <p>{{ $t('show_more') }}</p>
        </button>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import './orderCards.scss';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import ButtonComponent from '../../../../../components/button/ButtonComponent.vue';

export default {
  components: {
    CardComponent,
    ButtonComponent,
  },
  props: {
    order: Object,
    type: String,
    isMobile: Boolean,
  },

  computed: {
    getImagePath() {
      if (this.type === 'order' && this.order.images) {
        let images = JSON.parse(this.order.images);
        return `/storage/order/${this.order.id}/${images[0]}`;
      } else {
        return '/images/default-image.jpg';
      }
    },
  },
  mounted() {
    if (this.type === 'order' && this.order) {
      console.log('Order data in OrderCards:', this.order);
    }
  },
};
</script>
