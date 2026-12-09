<template>
  <div id="app-main" v-bind:class="[
    showMainImageInRoutes.includes(route.path) ? 'background-image' : '',
    ,
    route.fullPath.includes('reset-password')  ? 'background-image' : '',
  ]">
    <header-component></header-component>
    <router-view></router-view>
    <footer-component></footer-component>
  </div>
</template>

<script lang="ts">
import { useStore } from 'vuex';
import { useRoute } from 'vue-router';
import FooterComponent from './components/footer/FooterComponent.vue';
import { computed, onMounted } from 'vue';

export default {
  name: 'App',
  components: { FooterComponent },
  computed: {},
  setup() {
    const store = useStore();
    const route = useRoute();

    const isGuestUser = computed(() => {
      return store.getters.getIsGuestUser;
    });
    const deliveryType = computed(() => {
      return store.getters.getDeliveryType;
    });
    const showMainImageInRoutes = [
        '/',
    '/faq',
      '/login',
      '/register',
      '/drop-point/register',
      '/drop-point/login',
      '/sender/unauthorized',
      '/login/admin',
      '/forgot-password',
      '/reset-password',
      '/business-register',
      '/business-login',
    ];
    onMounted(() => {
      store.dispatch('setIsMobile', window.innerWidth < 545 ? true : false);
    });
    return {
      store,
      route,
      isGuestUser,
      deliveryType,
      showMainImageInRoutes,
    };
  },
  data() {
    return {};
  },
  mounted() { },
  methods: {},
};
</script>

<style>
#app-main {
  min-height: 100vh;
  background-color: white;
  position: relative;
  display: flex;
  flex-direction: column;
}

.background-image {
  width: 100%;
  height: 100%;
  background-image: linear-gradient(to top, rgba(245, 246, 252, 0.103), rgba(20, 19, 20, 0.664)),
    url('/images/background.webp');
  background-size: 100% 100%;
}

@media only screen and (max-width: 80rem) {
  .background-image {
    background-size: cover;
    background-position: center;
  }
}
</style>
