<template>
  <div id="footer-component">
    <div id="footer-content">
      <div id="footer-content-left">
        <router-link :to="navigateToHome()">
          <img :src="'/images/sosvanLogo.png'" alt="image" class="main-footer-image" />
        </router-link>
        <div class="left-content">
          <img src="/icons/small-icons/creds-small.svg" alt="icon" class="creds-icon" />
          <span>{{ $t('all_rights_reserved') }}. {{ year }}</span>
        </div>
      </div>
      <div id="footer-content-right">
        <div>
          <img src="/icons/small-icons/mail-small.svg" alt="icon" class="mail-icon" />
          <!-- <span>{{ mail }}</span> -->
          <a :href="`mailto:${mail}`">{{ mail }}</a>
        </div>
        <div>
          <img src="/icons/small-icons/phone-ringing-small.svg" alt="icon" class="phone-icon" />
          <!-- <span>{{ phone }}</span> -->
          <a :href="`tel:${phone}`">{{ phone }}</a>
        </div>
        <div>
          <router-link to="/faq" style="margin-left: 1.5rem; font-weight: 600; text-decoration: underline;">D.U.K</router-link>
        </div>
      </div>
    </div>
    <div class="footer-border"></div>
  </div>
</template>

<script>
import { defineComponent, computed } from 'vue';
import './footer.scss';
import { useStore } from 'vuex';

export default defineComponent({
  name: 'FooterComponent',
  computed: {
    year: function () {
      return new Date().getFullYear();
    },
  },
  components: {},
  setup() {
    const store = useStore();
    const user = computed(() => store.getters.getUser);
    const currentRole = computed(() => {
      return user.value.roles && user.value.roles.length > 0 ? user.value.roles[0] : 'guest';
    });

    const navigateToHome = () => {
      if (!store.state.is_authorized) {
        return '/';
      }
      return getPathBasedOnRole();
    };

    const getPathBasedOnRole = () => {
      switch (currentRole.value) {
        case 'DropPoint':
          return '/drop-point';
        case 'Driver':
          return '/driver';
        case 'Sender':
          return '/sender';
        case 'Admin':
          return '/shipment-administration';
        default:
          return '/';
      }
    };

    return {
      navigateToHome,
    };
  },
  data() {
    return {
      mail: 'hello@sosvan.com',
      phone: '+37069432000',
    };
  },
  methods: {},
});
</script>
