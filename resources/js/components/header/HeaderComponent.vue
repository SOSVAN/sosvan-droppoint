<template>
  <!--    header if user is unauthorized-->
  <div class="unauthorized-user-header-container" v-if="!store.state.is_authorized">
    <div class="unauthorized-user-header-content-wrapper">
      <router-link :to="navigateToHome()">
        <img class="header-logo" :src="'/images/sosvanLogo.png'" alt="image" />
      </router-link>
      <div class='header-wrap'>
          <div
              v-if="!hideButtonsInRoutes.includes(route.path) && !isProcessPaymentRoute && !isBusinessRoute"
              class="unauthorized-user-header-buttons-wrapper"
          >
              <ButtonComponent
                  v-for="(item, index) in buttons"
                  :key="index"
                  v-bind:class="[
            userType === item.type ? 'header-active-button' : 'header-inactive-button',
          ]"
                  v-on:click="setUserType(item.type)"
                  :btnWidth="'11.063rem'"
                  :btnHeight="'2.688rem'"
                  :btnTitle="$t(item.title)"
              />
          </div>
      </div>
      <div class="header-right-section">
        <ButtonComponent
          class="app-link-button"
          :btnWidth="'auto'"
          :btnHeight="'2.688rem'"
          :btnTitle="$t('app_link')"
          @click="navigateToApp"
        />
        <ButtonComponent
          v-if="!isBusinessRoute"
          class="business-account-button"
          :btnWidth="'auto'"
          :btnHeight="'2.688rem'"
          :btnTitle="$t('business_account')"
          @click="navigateToBusinessLogin"
        />
        <ButtonComponent
          v-if="route.path === '/business-login'"
          class="go-to-main-button"
          :btnWidth="'auto'"
          :btnHeight="'2.688rem'"
          :btnTitle="$t('go_to_main')"
          @click="navigateToHomeClick"
        /> 
        <LanguageSelect class="header-language-select" />
        <MobileHeaderDropdown class="unauthorized-mobile-dropdown" />
      </div>
    </div>
  </div>
  
  <!--    header for business sender without registration (guest) -->
  <div
    class="unauthorized-user-section"
    v-if="(!isGuestUser && deliveryType && routesForUnauthorizedUserHeader.includes(route.fullPath) && !isBusinessRoute && !isBusinessUser) || (isProcessPaymentRoute && !isBusinessRoute && !store.state.is_authorized)"
  >
    <div>
      <h3>{{ $t('sender') }} ({{ $t('without_registration') }})</h3>
    </div>
  </div>

  <!--    header if user is authorized-->
  <div id="auth-header-component" v-if="store.state.is_authorized" :class="{ 'business-user': isBusinessUser }">
    <div id="auth-header-upper-section">
      <router-link :to="navigateToHome()">
        <div id="header-items-image" class="header-items">
          <img :src="'/images/sosvanLogo.png'" alt="image" />
        </div>
      </router-link>
      <div id="header-user-container" class="header-items">
        <ButtonComponent
          class="panelButton"
          :btnWidth="'14.5rem'"
          :btnHeight="'2.688rem'"
          :btnTitle="btnTitle"
          @click="navigateToRolePath"
        />
        <HeaderDropdown :getProfileImage="getProfileImage" />
      </div>
      <MobileHeaderDropdown
        class="authorized-mobile-dropdown"
        :navigate-to-role-path="navigateToRolePath"
        :btnTitle="btnTitle"
        :getProfileImage="getProfileImage"
      />
    </div>
    <div id="auth-header-lower-section">
      <div>
        <h3>
          {{ route.fullPath === '/shipment-administration' ? $t('admin') : $t(userRoleTitle) }}
        </h3>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import LanguageSelect from '../languageSelect/LanguageSelectComponent.vue';
import HeaderDropdown from './components/HeaderDropdown/HeaderDropdown.vue';
import ButtonComponent from '../button/ButtonComponent.vue';
import MobileHeaderDropdown from './components/MobileHeaderDropdown/MobileHeaderDropdown.vue';
import { routesForUnauthorizedUserHeader, routesForAuthorizedUserHeader } from './data';
import { useStore } from 'vuex';
import './header.scss';
import store from '../../store';
import { useI18n } from 'vue-i18n';
import DefaultProfileImage from '/images/incognito.png';

export default defineComponent({
  name: 'HeaderComponent',
  components: {
    ButtonComponent,
    LanguageSelect,
    HeaderDropdown,
    MobileHeaderDropdown,
  },
  created() {},
  setup() {
    const store = useStore();
    const route = useRoute();
    const router = useRouter();
    const { t } = useI18n();

    const isGuestUser = computed(() => {
      return store.getters.getIsGuestUser;
    });
    const deliveryType = computed(() => {
      return store.getters.getDeliveryType;
    });
    const userType = computed(() => {
      return store.getters.getUserType;
    });
    const setUserType = (value: string) => {
      store.dispatch('setUserType', value);
      router.push('/login');
    };
    const user = computed(() => store.getters.getUser);

    const profileImage = computed(() => store.state.user?.image ?? null);
    const currentUserId = computed<number | null>(() => {
      const rawId = store.state.user?.id;
      if (typeof rawId === 'number') {
        return rawId;
      }

      if (rawId != null) {
        const parsed = Number(rawId);
        return Number.isFinite(parsed) ? parsed : null;
      }

      return null;
    });

    const generateImagePath = (imageValue: unknown, userId: number | null) => {
      if (!imageValue || userId === null) {
        return DefaultProfileImage;
      }

      if (typeof imageValue === 'string') {
        let imagePath = imageValue;
        imagePath = imagePath.replace(/^\"+|\"+$/g, '');

        if (imagePath.startsWith('[')) {
          try {
            const images = JSON.parse(imagePath);
            imagePath = Array.isArray(images) && images.length > 0 ? images[0] : imagePath;
          } catch (error) {
            // ignore JSON parse errors and fall back to original value
          }
        }

        if (imagePath.startsWith('/storage/')) {
          return imagePath;
        }

        return `/storage/user/${userId}/${imagePath}`;
      }

      if (Array.isArray(imageValue) && imageValue.length > 0) {
        return generateImagePath(imageValue[0], userId);
      }

      return DefaultProfileImage;
    };

    const getProfileImage = computed(() => {
      return generateImagePath(profileImage.value, currentUserId.value);
    });

    const currentRole = computed(() => {
      const roles = user.value.roles || [];
      if (roles.includes('BusinessSender')) return 'BusinessSender';
      if (roles.length > 0) return roles[0];
      return 'guest';
    });

    const hideButtonsInRoutes = [
      '/',
        '/faq',
      '/login/admin',
      '/drop-point/register',
      '/drop-point/login',
      '/sender/unauthorized',
      '/sender/unauthorized/new-order',
      '/sender/unauthorized/order-preview',
      '/sender/unauthorized/order-payment',
      '/cancel-payment',
      '/cancel-payment/',
      '/process-payment',
      '/sender/unauthorized/order-success',
    ];
    const isProcessPaymentRoute = computed(() => {
      return route.path.startsWith('/process-payment') || 
             route.path.startsWith('/stripe-process-payment') ||
             route.path.startsWith('/business/stripe-process-payment');
    });

    const isBusinessRoute = computed(() => {
      return route.path.startsWith('/business-login') || 
             route.path.startsWith('/business-register') ||
             route.path.startsWith('/pending-verification') ||
             route.path.startsWith('/business-dashboard') ||
             route.path.startsWith('/business-create-profile') ||
             route.path.startsWith('/business/stripe-process-payment') ||
             route.path.startsWith('/business/process-payment');
    });

    const isBusinessUser = computed(() => {
      const user = store.getters.getUser;
      return user && user.roles && user.roles.includes('BusinessSender');
    });

    const navigateToRolePath = () => {
      let path;
      switch (currentRole.value) {
        case 'DropPoint':
          path = '/drop-point';
          break;
        case 'Driver':
          path = '/driver';
          break;
        case 'Sender':
          path = '/sender';
          break;
        case 'BusinessSender':
          path = '/business-dashboard';
          break;
        case 'Admin':
          path = '/shipment-administration';
          break;
        default:
          path = '/';
          break;
      }
      router.push(path);
    };

    const navigateToBusinessLogin = () => {
      router.push('/business-login');
    };

    const navigateToApp = () => {
      window.open('https://app.sosvan.com/', '_blank');
    };

    const btnTitle = computed(() => {
      switch (currentRole.value) {
        case 'DropPoint':
          return t('drop_point_panel');
        case 'Driver':
          return t('driver_panel');
        case 'Sender':
          return t('sender_panel');
        case 'BusinessSender':
          return t('business_panel');
        case 'Admin':
          return t('admin_panel');
      }

      return t('guest');
    });

    const userRoleTitle = computed(() => {
      switch (currentRole.value) {
        case 'DropPoint':
          return t('drop_point');
        case 'Driver':
          return t('driver');
        case 'Sender':
          return t('sender');
        case 'BusinessSender':
          return t('business_sender');
        case 'Admin':
          return t('admin');
      }

      return t('guest');
    });

    const navigateToHome = () => {
      if (!store.state.is_authorized) {
        return '/';
      } else {
        return getPathBasedOnRole();
      }
    };

    const navigateToHomeClick = () => {
      if (!store.state.is_authorized) {
        router.push('/');
      } else {
        router.push(getPathBasedOnRole());
      }
    };

    const getPathBasedOnRole = () => {
      switch (currentRole.value) {
        case 'DropPoint':
          return '/drop-point';
        case 'Driver':
          return '/driver';
        case 'Sender':
          return '/sender';
        case 'BusinessSender':
          return '/business-dashboard';
        case 'Admin':
          return '/shipment-administration';
        default:
          return '/';
      }
    };

    return {
      store,
      route,
      isGuestUser,
      deliveryType,
      setUserType,
      routesForUnauthorizedUserHeader,
      routesForAuthorizedUserHeader,
      hideButtonsInRoutes,
      userType,
      userRoleTitle,
      navigateToRolePath,
      navigateToBusinessLogin,
      navigateToApp,
      currentRole,
      btnTitle,
      navigateToHome,
      navigateToHomeClick,
      getProfileImage,
      isProcessPaymentRoute,
      isBusinessRoute,
      isBusinessUser
    };
  },
  data() {
    return {
      buttons: [
        { title: 'sender', type: 'sender' },
        { title: 'driver', type: 'driver' },
      ],
    };
  },
  methods: {
  },
});
</script>
<style>
.header-wrap {
    display: flex;
    align-items: center;
}

.header-right-section {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.business-account-button {
    background: #dc2626;
    border: 1px solid #dc2626;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    border-radius: 6px;
}

.business-account-button:hover {
  background: #b91c1c;
  border-color: #b91c1c;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
}

.go-to-main-button {
  background: #6b7280;
  border: 1px solid #6b7280;
  color: white;
  font-weight: 600;
  transition: all 0.3s ease;
  border-radius: 6px;
}

.go-to-main-button:hover {
  background: #4b5563;
  border-color: #4b5563;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
}

.nav {
    a {
        color: white;
    }
}
</style>
