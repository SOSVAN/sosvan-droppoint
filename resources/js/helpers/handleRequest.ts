import { useToast } from 'vue-toast-notification';
import store from '../store';

const $toast = useToast();

const translateIfKey = (maybeKey: any): string => {
  if (!maybeKey || typeof maybeKey !== 'string') return String(maybeKey ?? '');
  const key = maybeKey.startsWith('frontend.') ? maybeKey.replace(/^frontend\./, '') : maybeKey;
  const locale = (store.state as any).locale || 'lt';
  const messages = ((store.state as any).translations || {})[locale] || {};
  return messages[key] || key;
}

export const handleRequestDanger = (message) => {
    $toast.error(translateIfKey(message), { position: 'top', duration: 10000 });
}
export const handleRequestSuccess = (message: string) => {
  $toast.success(translateIfKey(message), { position: 'top', duration: 10000 });
};

export const handleRequestError = (error: any) => {
  const raw = error.response?.data?.message || error.message || error.response?.data?.error || error.data?.error || error?.error || 'something_is_wrong';
  $toast.error(translateIfKey(raw), { position: 'top', duration: 10000 });
};
