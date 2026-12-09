<template>
  <div id="dropPoint-panel-component">
    <h3><i class="fas fa-tachometer-alt fa-lg"></i>{{ $t('drop_point_panel') }}</h3>
    <div class="statistics">

      <div class="statistics__block">
        <h3>{{ $t('receiving_shipment') }}</h3>
        <div class="statistics__count">{{ stats.receiver_collects_package_count }}</div>
      </div>

      <div class="statistics__block">
        <h3>{{ $t('handing_over_shipment') }}</h3>
        <div class="statistics__count">{{ stats.sender_hands_over_package_count }}</div>
      </div>

      <div class="statistics__block">
        <h3>{{ $t('shipment_pickup') }}</h3>
        <div class="statistics__count">{{ stats.carrier_picks_up_package_count }}</div>
      </div>

      <div class="statistics__block">
        <h3>{{ $t('shipment_delivery') }}</h3>
        <div class="statistics__count">{{ stats.carrier_delivers_package_count }}</div>
      </div>

    </div>


    <div id="dropPoint-panel-button-components">
      <div class="dropPoint-panel-button" v-for="button in dropPointsButtons" :key="button.title">
        <CardComponent :id="button.classId"
          :class="['dashboardButtonWithImage', activeElement === button.classId ? 'active' : '']"
          @click="setActiveElement(button.classId)" :cardHeight="120">
          <template #cardContent>
            <span>
              <p class="first-p">{{ $t(button.title) }}</p>
              <p class="second-p">{{ $t(button.paragraph) }}</p>
            </span>
            <img :src="button.image" :alt="button.title" class="dropPoint-panel-card-image" />
          </template>
        </CardComponent>
      </div>
    </div>
    <DropPointActionComponent v-if="activeElement" :activeElement="activeElement"
      @set-active-element="setActiveElement" />
  </div>
</template>

<script lang="ts">
import { defineComponent, onMounted, ref, computed } from 'vue';
import './dropPointPanel.scss';
import DropPointActionComponent from './components/DropPointActionComponent/DropPointActionComponent.vue';
import data from './data';
import { useStore } from 'vuex';
import CardComponent from '../../../../components/card/CardComponent.vue';
import { useI18n } from 'vue-i18n';


export default defineComponent({
  name: 'DropPointPanel',
  components: {
    CardComponent,
    DropPointActionComponent,
  },
  setup() {
    const store = useStore();
    const activeElement = ref(null);
    const { t } = useI18n();

    const stats = computed(() => {
      return store.getters.getStats;
    });

    const setActiveElement = (index: string) => {
      activeElement.value = index;
    };

    onMounted(() => {
      store.dispatch('getStats');
    })

    return {
      store,
      activeElement,
      setActiveElement,
      t,
      stats
    };
  },
  data() {
    return data.data();
  },
});
</script>
<style lang="scss">
.statistics {
  display: flex;
  justify-content: space-between;
  width: 100%;
  margin-bottom: 30px;
  gap: 30px;

  @media screen and (max-width: 800px) {
    flex-wrap: wrap;
  }

  &__count {
    font-size: 1.125rem;
    font-weight: bold;
  }

  &__block {
    width: 100%;
    background-color: white;
    border-radius: 0.375rem;
    border: 0.063rem solid #e5f3f3;
    background: #fff;
    box-shadow: 0rem 0.313rem 1.25rem 0rem rgba(0, 0, 0, 0.13);
    padding: 0.938rem;
    box-sizing: border-box;
    display: flex;
    justify-content: space-between;

    h3 {
      margin: 0px !important;
    }
  }
}
</style>
