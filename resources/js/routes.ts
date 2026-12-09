import Register from './pages/Authentication/Register/Register.vue';
import PageNotFoundPage from './pages/PageNotFound/PageNotFound.vue';
import Home from './pages/Home/Home.vue';
import LoginPage from './pages/Authentication/Login/Login.vue';
import DriverPanel from './pages/Driver/DriverPanel/DriverPanel.vue';
import Deliveries from './pages/Driver/Deliveries/Deliveries.vue';
import DriverDeliveries from './pages/Driver/DriverDeliveries/DriverDeliveries.vue';
import DriverSettings from './pages/Driver/DriverSettings.vue';
import Sender from './pages/Sender/Sender.vue';
import SenderDeliveriesPage from './pages/Sender/deliveries/Deliveries.vue';
import DropPointRegister from './pages/DropPoint/DropPointRegister.vue';
import DropPoint from './pages/DropPoint/DropPoint.vue';
import DropPointLogin from './pages/DropPoint/DropPointLogin.vue';
import UserProfile from './pages/UserProfile.vue';
import SenderNewOrderPage from './pages/Sender/newOrder/NewOrder.vue';
import SenderOrderPreviewPage from './pages/Sender/orderPreview/OrderPreview.vue';
import SenderOrderPaymentPage from './pages/Sender/orderPayment/OrderPayment.vue';
import SenderOrderSuccessPage from './pages/Sender/orderSuccess/OrderSuccess.vue';
import SenderOrderFailedPage from './pages/Sender/orderFailed/OrderFailed.vue';
import SenderUnauthorized from './pages/Sender/unauthorized/TransportationType.vue';
import ShipmentAdministration from './pages/Admin/ShipmentAdministration/ShipmentAdministration.vue';
import ForgotPassword from './pages/ForgotPassword/ForgotPassword.vue';
import ResetPassword from './pages/ResetPassword/ResetPassword.vue';
import ProcessPayment from './pages/Payment/ProcessPayment.vue';
import StripeProcessPayment from './pages/Payment/StripeProcessPayment.vue';
import BusinessStripeProcessPayment from './pages/Payment/BusinessStripeProcessPayment.vue';
import CancelPayment from './pages/Payment/CancelPayment.vue';
import Faq from './pages/Faq/Faq.vue';
import BusinessLogin from './pages/Authentication/BusinessLogin/BusinessLogin.vue';
import BusinessRegister from './pages/Authentication/BusinessRegister/BusinessRegister.vue';
import PendingVerification from './pages/Dashboard/PendingVerification.vue';
import BusinessDashboard from './pages/Dashboard/BusinessDashboard.vue';
import BusinessCourierCall from './pages/Business/CourierCall/CourierCall.vue';
import BusinessHandoverShipments from './pages/Business/HandoverShipments/HandoverShipments.vue';
import BusinessWarehouses from './pages/Business/Warehouses/BusinessWarehouses.vue';

export const routesConst = {
  Home: 'Home',
  //Auth routes
  LoginPage: 'login',
  Register: 'RegistrationPage',
  BusinessLogin: 'BusinessLogin',
  BusinessRegister: 'BusinessRegister',
  PendingVerification: 'PendingVerification',
  BusinessDashboard: 'BusinessDashboard',
  BusinessWarehouses: 'BusinessWarehouses',
  //Forgot password
  ForgotPassword: 'ForgotPassword',
  //Reset password
  ResetPassword: 'ResetPassword',
  //user profile
  UserProfile: 'UserProfile',
  //sender routes
  SenderPage: 'SenderPage',
  SenderDeliveriesPage: 'SenderDeliveries',
  SenderNewOrderPage: 'SenderNewOrderPage',
  SenderOrderPreviewPage: 'SenderOrderPreviewPage',
  SenderOrderPaymentPage: 'SenderOrderPaymentPage',
  SenderOrderSuccessPage: 'SenderOrderSuccessPage',
  SenderOrderFailedPage: 'SenderOrderFailedPage',
  //driver routes
  DriverPage: 'DriverPage',
  Deliveries: 'Deliveries',
  DriverDeliveries: 'DriverDeliveries',
  DriverSettings: 'DriverSettings',
  //drop point routes
  DropPoint: 'DropPoint',
  DropPointRegister: 'DropPointRegistrationPage',
  DropPointLogin: 'DropPointLoginPage',
  //unauthorized sender routes
  SenderUnauthorized: 'SenderUnauthorized',
  SenderUnauthorizedNewOrder: 'SenderUnauthorizedNewOrder',
  SenderUnauthorizedOrderReviewPage: 'SenderUnauthorizedOrderReviewPage',
  SenderUnauthorizedOrderPaymentPage: 'SenderUnauthorizedOrderPaymentPage',
  SenderUnauthorizedOrderSuccessPage: 'SenderUnauthorizedOrderSuccessPage',
  //Admin routes
  AdminLoginPage: 'AdminLoginPage',
  AdminShipmentAdministration: 'AdminShipmentAdministration',
  //404 page
  PageNotFoundPage: 'notfound',
  //payment routes
  ProcessPayment: 'ProcessPayment',
  StripeProcessPayment: 'StripeProcessPayment',
  BusinessStripeProcessPayment: 'BusinessStripeProcessPayment',
    CancelPayment: 'CancelPayment',
    Faq: 'Faq',
};

export const routes = [
  {
    path: '/',
    name: 'home',
    component: Home,
    meta: {
      hideForAuth: true,
    },
  },
    {
        path: '/faq',
        name: routesConst.Faq,
        component: Faq,
        meta: {
            hideForAuth: true,
        },
    },
  {
    path: '/login',
    name: routesConst.LoginPage,
    component: LoginPage,
    meta: {
      hideForAuth: true,
    },
  },
  {
    path: '/business-login',
    name: routesConst.BusinessLogin,
    component: BusinessLogin,
    meta: {
      hideForAuth: true,
    },
  },
  {
    path: '/business-register',
    name: routesConst.BusinessRegister,
    component: BusinessRegister,
    meta: {
      hideForAuth: true,
    },
  },
  {
    path: '/forgot-password',
    name: routesConst.ForgotPassword,
    component: ForgotPassword,
    meta: {
      hideForAuth: true,
    },
  },
  {
    path: '/reset-password/:token?',
    name: routesConst.ResetPassword,
    component: ResetPassword,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.DriverPage,
    path: '/driver',
    component: DriverPanel,
    meta: {
      requiresAuth: true,
      permissions: ['Driver'],
    },
  },
  //nuo cia tikrinti
  {
    name: routesConst.Deliveries,
    path: '/driver/deliveries',
    component: Deliveries,
    meta: {
      requiresAuth: true,
      permissions: ['Driver'],
    },
  },
  {
    name: routesConst.SenderDeliveriesPage,
    path: '/sender/deliveries',
    component: SenderDeliveriesPage,
    meta: {
      requiresAuth: true,
      permissions: ['Sender'],
    },
  },
  {
    name: routesConst.SenderNewOrderPage,
    path: '/sender/new-order',
    component: SenderNewOrderPage,
    meta: {
      requiresAuth: true,
      permissions: ['Sender'],
    },
  },
  {
    name: routesConst.SenderOrderPreviewPage,
    path: '/sender/order-preview',
    component: SenderOrderPreviewPage,
    meta: {
      requiresAuth: true,
      permissions: ['Sender'],
    },
  },
  {
    name: routesConst.SenderOrderPaymentPage,
    path: '/sender/order-payment',
    component: SenderOrderPaymentPage,
    meta: {
      requiresAuth: true,
      permissions: ['Sender'],
    },
  },
  {
    name: routesConst.SenderOrderSuccessPage,
    path: '/sender/order-success',
    component: SenderOrderSuccessPage,
    meta: {
      requiresAuth: true,
      permissions: ['Sender'],
    },
  },
  {
    name: routesConst.SenderOrderFailedPage,
    path: '/sender/order-failed',
    component: SenderOrderFailedPage,
    meta: {
      requiresAuth: true,
      permissions: ['Sender'],
    },
  },
  {
    name: routesConst.SenderUnauthorized,
    path: '/sender/unauthorized',
    component: SenderUnauthorized,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.SenderUnauthorizedNewOrder,
    path: '/sender/unauthorized/new-order',
    component: SenderNewOrderPage,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.SenderUnauthorizedOrderReviewPage,
    path: '/sender/unauthorized/order-preview',
    component: SenderOrderPreviewPage,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.SenderUnauthorizedOrderPaymentPage,
    path: '/sender/unauthorized/order-payment',
    component: SenderOrderPaymentPage,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.SenderUnauthorizedOrderSuccessPage,
    path: '/sender/unauthorized/order-success',
    component: SenderOrderSuccessPage,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.DriverDeliveries,
    path: '/driver/my-deliveries',
    component: DriverDeliveries,
    meta: {
      requiresAuth: true,
      permissions: ['Driver', 'Admin'],
    },
  },
  {
    name: routesConst.DriverSettings,
    path: '/driver/settings',
    component: DriverSettings,
    meta: {
      requiresAuth: true,
      permissions: ['Driver'],
    },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'notfound',
    component: PageNotFoundPage,
  },
  {
    name: routesConst.DropPoint,
    path: '/drop-point',
    component: DropPoint,
    meta: {
      requiresAuth: true,
      permissions: ['DropPoint'],
    },
  },
  {
    name: routesConst.Register,
    path: '/register',
    component: Register,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.SenderPage,
    path: '/sender',
    component: Sender,
    meta: {
      requiresAuth: true,
      permissions: ['Sender', 'Admin'],
    },
  },
  {
    name: routesConst.DropPointRegister,
    path: '/drop-point/register',
    component: DropPointRegister,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.DropPointLogin,
    path: '/drop-point/login',
    component: DropPointLogin,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.UserProfile,
    path: '/profile',
    component: UserProfile,
    meta: {
      requiresAuth: true,
      permissions: ['Sender', 'Driver', 'DropPoint', 'Admin', 'BusinessSender'],
    },
  },
  // Business pages
  {
    name: 'BusinessCreateProfile',
    path: '/business-create-profile',
    component: () => import('./pages/Business/CreateProfile/CreateProfile.vue'),
    meta: {
      requiresAuth: true,
      // allow any authenticated user to reach profile creation
      permissions: ['Sender', 'Driver', 'DropPoint', 'Admin', 'BusinessSender'],
    },
  },
  {
    name: 'BusinessCreateOrder',
    path: '/business-create-order',
    component: () => import('./pages/Business/CreateOrder/CreateOrder.vue'),
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
  {
    name: 'BusinessWarehouses',
    path: '/business-warehouses',
    component: BusinessWarehouses,
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
  {
    name: 'BusinessOrders',
    path: '/business-orders',
    component: () => import('./pages/Business/Orders/Orders.vue'),
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
  {
    name: 'BusinessInvoices',
    path: '/business-invoices',
    component: () => import('./pages/Business/Invoices/Invoices.vue'),
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
  {
    name: 'BusinessCourierCall',
    path: '/business-courier-call',
    component: BusinessCourierCall,
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
  {
    name: 'BusinessHandoverShipments',
    path: '/business-handover-shipments',
    component: BusinessHandoverShipments,
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
  //admin
  {
    name: routesConst.AdminLoginPage,
    path: '/login/admin',
    component: LoginPage,
    meta: {
      hideForAuth: true,
    },
  },
  {
    name: routesConst.AdminShipmentAdministration,
    path: '/shipment-administration',
    component: ShipmentAdministration,
    meta: {
      requiresAuth: true,
      permissions: ['Admin'],
    },
  },
  {
    name: routesConst.ProcessPayment,
    path: '/process-payment',
    component: ProcessPayment,
    meta: {
      payment: true,
    },
  },
  {
    name: routesConst.StripeProcessPayment,
    path: '/stripe-process-payment',
    component: StripeProcessPayment,
    meta: {
      payment: true,
    },
  },
  {
    name: routesConst.BusinessStripeProcessPayment,
    path: '/business/stripe-process-payment',
    component: BusinessStripeProcessPayment,
    meta: {
      payment: true,
    },
  },
  {
    name: routesConst.CancelPayment,
    path: '/cancel-payment',
    component: CancelPayment,
    meta: {
      payment: true,
    },
  },
  {
    name: routesConst.PendingVerification,
    path: '/pending-verification',
    component: PendingVerification,
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
  {
    name: routesConst.BusinessDashboard,
    path: '/business-dashboard',
    component: BusinessDashboard,
    meta: {
      requiresAuth: true,
      permissions: ['BusinessSender'],
    },
  },
];
