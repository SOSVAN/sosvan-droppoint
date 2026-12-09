import { createApp } from 'vue';
import App from './App.vue';
import { createRouter, createWebHistory } from 'vue-router';
import { routes } from './routes';
import store from './store';
import headerComponent from './components/header/HeaderComponent.vue';
import { createI18n } from 'vue-i18n';
import { setupCalendar, Calendar, DatePicker } from 'v-calendar';
import 'v-calendar/style.css';
import VueGoogleMaps from '@fawmi/vue-google-maps';
import VueToast from 'vue-toast-notification';
import 'vue-toast-notification/dist/theme-bootstrap.css';
import 'maz-ui/styles'
import MazBtn from 'maz-ui/components/MazBtn'

export const router = createRouter({
  history: createWebHistory(),
  routes,
});
await store.dispatch('getTranslations');
(await store.state.locale) ? store.state.locale : store.dispatch('changeLocale', 'lt');

const i18n = createI18n({
  locale: store.state.locale,
  fallbackLocale: 'en',
  legacy: false,
  messages: store.state.translations,
});

const checkToken = async () => {
  return await store.dispatch('checkAuth', store.state.token);
};


// Auto scroll to top for business pages
router.afterEach((to, from) => {
  // Check if current route is a business page
  const isBusinessPage = to.path.startsWith('/business-') || 
                        to.path === '/business-dashboard' ||
                        to.path === '/business-login' ||
                        to.path === '/business-register' ||
                        to.path === '/business-create-profile' ||
                        to.path === '/pending-verification';
  
  if (isBusinessPage) {
    // Scroll to top with smooth behavior
    window.scrollTo({
      top: 0,
      left: 0,
      behavior: 'smooth'
    });
  }
});

router.beforeEach(async (to, from, next) => {
  // Allow business profile creation page to pass through without extra checks
  if (to.name === 'BusinessCreateProfile') {
    return next();
  }

  // Global rule: if user has BusinessSender role but no business profile, force redirect to create-profile from anywhere
  const u: any = (store.state as any).user;
  const roles: string[] = Array.isArray(u?.roles) ? u.roles : [];
  const isBusinessSender = roles.includes('BusinessSender');
  const hasBusiness = !!(u?.has_business === true || u?.business_data);
  if (isBusinessSender && !hasBusiness) {
    return next({ name: 'BusinessCreateProfile' });
  }
  // Allow pending verification page to pass through (user may have just created profile)
  if (to.name === 'PendingVerification') {
    return next();
  }
  if (
    to.matched.some((record) => record.meta.requiresAuth) &&
    store.state.is_authorized &&
    store.state.token
  ) {
    await checkToken();
    
    if (
      store.state.token &&
      store.state.user.roles &&
      store.state.user.roles.length > 0 &&
      store.state.user.roles.some((value) => {
        // @ts-ignore
        return to.meta.permissions.includes(value);
      })
    ) {
      // Special check for business dashboard - only verified business senders can access
      if (to.name === 'BusinessDashboard') {
        try {
          const verificationResponse = await fetch('/api/business/dashboard/verification-status', {
            headers: {
              'Authorization': `Bearer ${store.state.token}`,
              'Accept': 'application/json',
            },
          });
          
          if (verificationResponse.ok) {
            const verificationData = await verificationResponse.json();
            
            if (verificationData.data.is_verified) {
              // User is verified - allow access
              next();
            } else {
              // User is not verified - redirect to pending verification
              next({ name: 'PendingVerification' });
            }
          } else {
            // If verification check fails, redirect to pending verification
            next({ name: 'PendingVerification' });
          }
        } catch (error) {
          console.error('Verification check error:', error);
          // If verification check fails, redirect to pending verification
          next({ name: 'PendingVerification' });
        }
      } else {
        // Not business dashboard - allow access
        next();
      }
    } else {
      next({
        name: 'home',
      });
    }
  } else if (
    to.matched.some((record) => record.meta.hideForAuth) &&
    !store.state.is_authorized &&
    !store.state.token
  ) {
    next();
  } else if (
    to.matched.some((record) => record.meta.hideForAuth) &&
    store.state.is_authorized &&
    store.state.token
  ) {
    const authResult = await checkToken();
    
    // Jei checkAuth grąžino user duomenis, atnaujinkime store
    if (authResult && authResult.data) {
      store.commit('SET_USER', authResult.data);
    }
    
    switch (store.state.user.roles[0]) {
      case 'DropPoint':
        next({
          name: 'DropPoint',
        });
        break;
      case 'Driver':
        next({
          name: 'DriverPage',
        });
        break;
      case 'Sender':
        next({
          name: 'SenderPage',
        });
        break;
      case 'BusinessSender':
        next({
          name: 'BusinessDashboard',
        });
        break;
      case 'Admin':
        next({
          name: 'AdminShipmentAdministration',
        });
        break;
      default:
        next();
        break;
    }
  }else if (to.matched.some((record) => record.meta.payment)) {
    next();
  } else {
    next({
      name: 'home',
    });
  }
});

const app = createApp(App)
  .use(store)
  .use(router)
  .use(i18n)
  .use(setupCalendar, {})
  .component('VCalendar', Calendar)
  .component('VDatePicker', DatePicker)
  .component('MazBtn', MazBtn)
  .use(VueGoogleMaps, {
    load: {
      // key: process.env.MIX_VUE_APP_GOOGLEMAP_KEY,
      key: 'AIzaSyD9aea1ehTmGuMe11o4hp3rA5dkXh0ycts',
      libraries: 'places',
      language: 'en',
    },
  })
  .use(VueToast)
  .component('header-component', headerComponent);

app.mount('#app');
