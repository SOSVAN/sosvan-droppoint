<template>
  <div class="header-mobile-dropdown-container">
    <button class="header-mobile-dropdown-button" @click="handleDropdownOpen">
      <img :src="!store.state.is_authorized
          ? '/icons/dropdown-button-white.svg'
          : '/icons/dropdown-button-black.svg'" alt="dropdown-icon" />
    </button>
    <div v-if="isMobileDropdownOpen" class="header-mobile-dropdown-content">
      <div class="mobile-dropdown-header">
        <img src="/icons/sosvan-logo-small.svg" class="dropdown-sosvan-logo" alt="sosvan-icon" />
        <button class="header-mobile-dropdown-close-button" @click="handleDropdownClose">
          <img src="/icons/cross-icon.svg" alt="dropdown-close-icon" />
        </button>
      </div>
      <!-- NOT Authorized User Content -->
      <div v-if="!store.state.is_authorized" class="mobile-dropdown-buttons-wrapper">
        <div class="dropdown-content" v-for="(item, index) in filteredButtons" :key="index">
          <ButtonComponent v-if="index !== filteredButtons.length - 1"
            v-bind:style="getUserType() !== item.type ? 'color: #c4262d' : ''" v-bind:class="
              getUserType() === item.type
                ? 'header-active-button'
                : 'header-inactive-button'
            " v-on:click="setUserType(item.type)" :btnWidth="'19.563rem'" :btnHeight="'2.688rem'"
            :btnTitle="$t(item.title)" />
          <div v-if="index === filteredButtons.length - 1" class="divider"></div>
          <br />
          <div class="language-select-content">
            <div v-if="index === filteredButtons.length - 1" class="language-select-wrapper"
              @click="handleLanguageDropdownOpen">
              <span class="select-language-text">{{ $t('select_language') }}</span>
              <div class="left-side-content">
                <img class="locale-image" :src="'/images/' + userLocale + '.png'" alt="language-img" />
                <span class="current-user-language">{{ userLocale.toUpperCase() }}</span>
                <img class="arrow-down-icon" src="/icons/small-icons/arrow-down-small.svg" alt="icon" />
              </div>
            </div>
            <div v-if="isLanguageDropdownOpen && index === filteredButtons.length - 1"
              class="unauth-language-dropdown language-select-dropdown">
              <ul>
                <li v-for="(item, index) in languages" :key="index" @click="handleLanguageChange(item.lang)">
                  <img class="image-language" :src="`/images/${item.lang}.png`" alt="language-image" />
                  {{ item.lang.toUpperCase() }}
                  <div v-if="index !== 2" class="language-border-divider"></div>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <!-- Additional buttons for mobile -->
        <div class="mobile-additional-buttons">
          <ButtonComponent
            class="mobile-app-link-button"
            :btnWidth="'100%'"
            :btnHeight="'2.688rem'"
            :btnTitle="$t('app_link')"
            @click="navigateToApp"
          />
          <ButtonComponent
            class="mobile-business-account-button"
            :btnWidth="'100%'"
            :btnHeight="'2.688rem'"
            :btnTitle="$t('business_account')"
            @click="navigateToBusinessLogin"
          />
        </div>
      </div>
      <!-- END -->
      <!-- Authorized User Content -->
      <div class="auth-user-dropdown-container" v-if="store.state.is_authorized">
        <img :src="getProfileImage" alt="incognito-icon" class="user-avatar" />
        <span class="button-title">
          {{ store.state.user.name }}
          <template v-if="!isDropPoint">{{ store.state.user.surname }}</template>
        </span>
        <div class="dropdown-border-divider"></div>
        <div v-if="store.state.user.driver_data">
          <b> Vežėjo kodas:</b> {{ store.state.user.driver_data.driver_code }}
        </div>
        <div class="dropdown-user-type-button">
          <ButtonComponent class="panelButton" :btnWidth="'100%'" :btnHeight="'2.688rem'" :btnTitle="btnTitle"
            @click="handleRoleButtonClick">
            <template #btnContent>
              <img class="button-image" src="/icons/small-icons/clock-cut-red-small.svg" alt="icon" />
            </template>
          </ButtonComponent>
        </div>
        <div class="dropdown-border-divider"></div>
        <div class="auth-dropdown-content">
          <ul>
            <li v-for="(item, index) in authorizedUserDropdownItems" :key="index"
              @click="handleAuthUserItemClick(item.action)">
              {{ $t(item.title) }}
              <img class="arrow-right-icon" v-bind:style="[index === 0 && 'margin-top: 0.5rem; margin-left: 0.625rem']"
                :src="index !== 0
                    ? '/icons/small-icons/arrow-right-small.svg'
                    : '/icons/small-icons/arrow-down-small.svg'" alt="arrow-right" />
              <div v-if="index === 0" class="user-locale-select-wrapper">
                <img class="user-locale-image" :src="'/images/' + userLocale + '.png'" alt="language-img" />
                <span>{{ userLocale.toUpperCase() }}</span>
              </div>
              <div v-if="index !== 2" class="dropdown-border-divider"></div>
            </li>
          </ul>
          <div v-if="isLanguageDropdownOpen" class="language-select-dropdown">
            <ul>
              <li v-for="(item, index) in languages" :key="index" @click="handleLanguageChange(item.lang)">
                <img class="image-language" :src="`/images/${item.lang}.png`" alt="language-image" />
                {{ item.lang.toUpperCase() }}
                <div v-if="index !== 2" class="language-border-divider"></div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent } from 'vue';
import { useRoute } from 'vue-router';
import { useStore } from 'vuex';
import ButtonComponent from '../../../../components/button/ButtonComponent.vue';
import './styles.scss';

export default defineComponent({
  name: 'MobileHeaderDropdown',
  components: { ButtonComponent },
  created() { },
  props: {
    navigateToRolePath: {
      type: Function,
      required: false,
    },
    btnTitle: {
      type: String,
      required: false,
    },
    getProfileImage: {
      type: String,
      required: false,
    },
  },
  setup() {
    const store = useStore();
    const route = useRoute();
    const userLocale = computed(() => {
      return store.getters.getLocale;
    });
    const isDropPoint = computed(() => {
      const user = store.state.user;
      return user && user.roles && Array.isArray(user.roles) && user.roles.includes('DropPoint');
    });

    const isRouteHidden = computed(() => {
      const hideButtonsInRoutes = ['/', '/login/admin', '/drop-point/register', '/drop-point/login', '/sender/unauthorized', '/sender/unauthorized/new-order', '/sender/unauthorized/order-preview', '/sender/unauthorized/order-payment', '/cancel-payment', '/process-payment'];
      return hideButtonsInRoutes.includes(route.fullPath);
    });

    const filteredButtons = computed(() => {
      if (!store.state.is_authorized && isRouteHidden.value) {
        return [
          { title: 'select_language', type: 'language' },
        ];
      }
      return [
        { title: 'sender', type: 'sender' },
        { title: 'driver', type: 'driver' },
        { title: 'select_language', type: 'language' },
      ];
    });

    return {
      store,
      userLocale,
      isDropPoint,
      filteredButtons
    };
  },
  data() {
    return {
      authorizedUserDropdownItems: [
        { title: 'select_language', action: 'select-language' },
        { title: 'my_profile', action: 'profile' },
        { title: 'logout', action: 'logout' },
      ],
      languages: [{ lang: 'lt' }, { lang: 'en' }, { lang: 'ru' }],
      isMobileDropdownOpen: false,
      isLanguageDropdownOpen: false,
    };
  },
  methods: {
    handleDropdownOpen() {
      this.isMobileDropdownOpen = !this.isMobileDropdownOpen;
    },
    handleDropdownClose() {
      this.isMobileDropdownOpen = false;
    },
    handleLanguageDropdownOpen() {
      this.isLanguageDropdownOpen = !this.isLanguageDropdownOpen;
    },
    handleLanguageDropdownClose() {
      this.isLanguageDropdownOpen = false;
    },
    setUserType(value: string) {
      this.store.dispatch('setUserType', value);
      this.handleDropdownClose();
    },
    async handleAuthUserItemClick(action: string) {
      switch (action) {
        case 'select-language':
          this.isLanguageDropdownOpen = !this.isLanguageDropdownOpen;
          break;
        case 'profile':
          this.$router.push('/profile');
          this.isMobileDropdownOpen = false;
          break;
        case 'logout':
          const userRoles = await this.store.dispatch('logout');

          if (userRoles.includes('Admin')) {
            await this.$router.push('/login/admin');
          } else if (userRoles.includes('DropPoint')) {
            await this.$router.push('/drop-point/login');
          } else {
            await this.$router.push('/');
          }

          this.isMobileDropdownOpen = false;
          break;
      }
    },
    handleLanguageChange(language: string) {
      this.store.dispatch('changeLocale', language);
      this.isLanguageDropdownOpen = false;
      this.$i18n.locale = this.store.state.locale;
    },
    handleRoleButtonClick() {
      this.navigateToRolePath();
      this.handleDropdownClose();
    },
    navigateToApp() {
      window.open('https://app.sosvan.com/', '_blank');
      this.handleDropdownClose();
    },
    navigateToBusinessLogin() {
      this.$router.push('/business-login');
      this.handleDropdownClose();
    },
    getUserType() {
      return this.store.state.user?.user_type || '';
    },
  },
});
</script>
