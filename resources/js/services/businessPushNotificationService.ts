import apiService from './apiService';

/**
 * Business Push Notification Service
 * Tvarko push notification subscription verslo vartotojams
 */

interface PushSubscriptionKeys {
  auth: string;
  p256dh: string;
}

interface PushSubscriptionData {
  endpoint: string;
  keys: PushSubscriptionKeys;
}

class BusinessPushNotificationService {
  private vapidPublicKey = 'BF67srwwERJGrQEOhnrsrm11OhhulgZlgZGx5YupDbR2s5uCn4RiaIY8xGfJFAy5D2ilWJI3DvHwEyiSJWkKsHM';

  /**
   * Tikrina ar naršyklė palaiko push notifications
   */
  isSupported(): boolean {
    return 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
  }

  /**
   * Gauna dabartinį browser permission statusą
   */
  getPermissionStatus(): NotificationPermission {
    if (!this.isSupported()) {
      return 'denied';
    }
    return Notification.permission;
  }

  /**
   * Tikrina ar user jau turi active subscription
   */
  async isSubscribed(): Promise<boolean> {
    try {
      if (!this.isSupported()) {
        return false;
      }

      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.getSubscription();
      
      return subscription !== null;
    } catch (error) {
      console.error('Error checking subscription:', error);
      return false;
    }
  }

  /**
   * Registruoja service worker jei dar neregistruotas
   */
  private async registerServiceWorker(): Promise<ServiceWorkerRegistration> {
    if (!('serviceWorker' in navigator)) {
      throw new Error('Service Worker is not supported');
    }

    try {
      const registration = await navigator.serviceWorker.register('/serviceworker.js');
      console.log('Service Worker registered:', registration);
      return registration;
    } catch (error) {
      console.error('Service Worker registration failed:', error);
      throw error;
    }
  }

  /**
   * Klausia browser permission
   */
  async requestPermission(): Promise<NotificationPermission> {
    if (!this.isSupported()) {
      throw new Error('Notifications are not supported in this browser');
    }

    try {
      const permission = await Notification.requestPermission();
      return permission;
    } catch (error) {
      console.error('Error requesting notification permission:', error);
      throw error;
    }
  }

  /**
   * Konvertuoja base64 į Uint8Array (reikalinga VAPID key)
   */
  private urlBase64ToUint8Array(base64String: string): BufferSource {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding)
      .replace(/\-/g, '+')
      .replace(/_/g, '/');

    const rawData = window.atob(base64);
    const outputArray = new Uint8Array(rawData.length);

    for (let i = 0; i < rawData.length; ++i) {
      outputArray[i] = rawData.charCodeAt(i);
    }
    return outputArray as BufferSource;
  }

  /**
   * Subscribe į push notifications
   */
  async subscribe(): Promise<boolean> {
    try {
      if (!this.isSupported()) {
        throw new Error('Push notifications are not supported');
      }

      // Registruojame service worker jei reikia
      await this.registerServiceWorker();

      // Laukiame kol service worker ready
      const registration = await navigator.serviceWorker.ready;

      // Tikriname ar jau subscribed
      let subscription = await registration.pushManager.getSubscription();

      if (!subscription) {
        // Sukuriame naują subscription
        const subscribeOptions: PushSubscriptionOptionsInit = {
          userVisibleOnly: true,
          applicationServerKey: this.urlBase64ToUint8Array(this.vapidPublicKey) as BufferSource
        };

        subscription = await registration.pushManager.subscribe(subscribeOptions);
      }

      // Siunčiame subscription į backend
      await this.sendSubscriptionToBackend(subscription);

      return true;
    } catch (error) {
      console.error('Error subscribing to push notifications:', error);
      throw error;
    }
  }

  /**
   * Siunčia subscription į backend
   */
  private async sendSubscriptionToBackend(subscription: PushSubscription): Promise<void> {
    try {
      const subscriptionData: PushSubscriptionData = {
        endpoint: subscription.endpoint,
        keys: {
          auth: btoa(String.fromCharCode(...new Uint8Array(subscription.getKey('auth')!))),
          p256dh: btoa(String.fromCharCode(...new Uint8Array(subscription.getKey('p256dh')!)))
        }
      };

      const response = await apiService.post('/push', subscriptionData);
      
      if (response.data.success) {
        console.log('Subscription sent to backend successfully');
      }
    } catch (error) {
      console.error('Error sending subscription to backend:', error);
      throw error;
    }
  }

  /**
   * Unsubscribe nuo push notifications
   */
  async unsubscribe(): Promise<boolean> {
    try {
      if (!this.isSupported()) {
        return false;
      }

      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.getSubscription();

      if (subscription) {
        const successful = await subscription.unsubscribe();
        console.log('Unsubscribed from push notifications:', successful);
        return successful;
      }

      return false;
    } catch (error) {
      console.error('Error unsubscribing from push notifications:', error);
      throw error;
    }
  }

  /**
   * Pilnas enable notifications procesas
   * 1. Klausia permission
   * 2. Subscribe
   * 3. Update backend
   */
  async enableNotifications(): Promise<{ success: boolean; permission: NotificationPermission }> {
    try {
      // 1. Tikrina support
      if (!this.isSupported()) {
        throw new Error('Push notifications are not supported in this browser');
      }

      // 2. Klausia permission
      const permission = await this.requestPermission();

      if (permission !== 'granted') {
        return {
          success: false,
          permission
        };
      }

      // 3. Subscribe
      await this.subscribe();

      return {
        success: true,
        permission
      };
    } catch (error) {
      console.error('Error enabling notifications:', error);
      throw error;
    }
  }

  /**
   * Pilnas disable notifications procesas
   */
  async disableNotifications(): Promise<boolean> {
    try {
      await this.unsubscribe();
      return true;
    } catch (error) {
      console.error('Error disabling notifications:', error);
      throw error;
    }
  }
}

// Export singleton instance
export const businessPushNotificationService = new BusinessPushNotificationService();
export default businessPushNotificationService;

