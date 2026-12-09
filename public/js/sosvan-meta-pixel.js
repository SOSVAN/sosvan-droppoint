(() => {
  'use strict';

  if (window.sosvanMetaPixel) return;
  const pixelId = '1095603429553332';
  const storageKey = 'sosvan.marketing-consent.v1';
  const consentLifetime = 180 * 24 * 60 * 60 * 1000;
  const registrations = new Set();
  let initialized = false;
  let lastPage = '';
  let choice = null;
  const copy = {
    lt: [
      'Reklaminiai slapukai',
      'Su jūsų sutikimu naudojame „Meta Pixel“ apsilankymams ir sėkmingoms registracijoms matuoti. Duomenys perduodami „Meta“. Atsisakymas netrukdo naudotis svetaine.',
      'Leisti',
      'Atmesti',
      'Slapukų nustatymai',
    ],
    en: [
      'Advertising cookies',
      'With your consent, we use Meta Pixel to measure visits and completed registrations. Data is shared with Meta. You can use this website without accepting.',
      'Allow',
      'Reject',
      'Cookie settings',
    ],
    ru: [
      'Рекламные cookie',
      'С вашего согласия мы используем Meta Pixel для измерения посещений и завершённых регистраций. Данные передаются Meta. Отказ не мешает пользоваться сайтом.',
      'Разрешить',
      'Отклонить',
      'Настройки cookie',
    ],
  };

  function readChoice() {
    try {
      const stored = JSON.parse(localStorage.getItem(storageKey));
      return stored && stored.expires > Date.now() && typeof stored.allowed === 'boolean'
        ? stored.allowed
        : null;
    } catch {
      return null;
    }
  }

  function safeLocation() {
    const url = new URL(location.href);
    return (
      /^\/(?:$|(?:lt|en|ru)(?:\/[a-z0-9-]+)*\/?$|(?:register|login|email\/verify|driver\/registration)\/?$)/i.test(
        url.pathname,
      ) &&
      !/password|\/email\/verify\/.+|\/admin|payment|checkout|invoice/i.test(url.pathname) &&
      ![...url.searchParams.keys()].some(
        (key) =>
          ![
            'lang',
            'fbclid',
            'utm_source',
            'utm_medium',
            'utm_campaign',
            'utm_content',
            'utm_term',
          ].includes(key),
      )
    );
  }

  function initialize() {
    if (choice !== true || !safeLocation()) return false;
    if (initialized) return true;
    if (!window.fbq) {
      const fbq = function () {
        if (fbq.callMethod) fbq.callMethod.apply(fbq, arguments);
        else fbq.queue.push(arguments);
      };
      window.fbq = fbq;
      window._fbq = fbq;
      fbq.push = fbq;
      fbq.loaded = true;
      fbq.version = '2.0';
      fbq.queue = [];
      const script = document.createElement('script');
      script.async = true;
      script.src = 'https://connect.facebook.net/en_US/fbevents.js';
      document.head.append(script);
    }
    window.fbq('consent', 'grant');
    window.fbq('set', 'autoConfig', false, pixelId);
    window.fbq('init', pixelId);
    initialized = true;
    return true;
  }

  function pageView() {
    if (!initialize() || lastPage === location.pathname) return;
    lastPage = location.pathname;
    window.fbq('trackSingle', pixelId, 'PageView');
  }

  function setChoice(allowed) {
    choice = allowed;
    try {
      localStorage.setItem(
        storageKey,
        JSON.stringify({
          allowed,
          expires: Date.now() + consentLifetime,
        }),
      );
    } catch {
      /* This visit still honours the selected choice. */
    }
    panel.hidden = true;
        settings.focus({ preventScroll: true });
    if (allowed) {
      if (initialized) window.fbq('consent', 'grant');
      pageView();
    } else {
      registrations.clear();
      if (initialized) window.fbq('consent', 'revoke');
      for (const name of ['_fbp', '_fbc']) {
        const parts = location.hostname.split('.');
        document.cookie = `${name}=; Max-Age=0; Path=/; SameSite=Lax`;
        while (parts.length > 1) {
          document.cookie = `${name}=; Max-Age=0; Path=/; Domain=.${parts.join('.')}; SameSite=Lax`;
          parts.shift();
        }
      }
    }
  }

  const panel = document.createElement('section');
  panel.className = 'sosvan-meta-consent';
  panel.setAttribute('aria-labelledby', 'sosvan-meta-title');
  panel.innerHTML =
    '<strong id="sosvan-meta-title"></strong><p></p><div><button type="button" data-meta-consent="accept"></button><button type="button" data-meta-consent="reject"></button></div>';
  const settings = document.createElement('button');
  settings.type = 'button';
  settings.className = 'sosvan-meta-settings';
  settings.setAttribute('data-meta-settings', '');
  settings.addEventListener('click', () => {
    panel.hidden = false;
    panel.querySelector('button').focus();
  });
  panel
    .querySelector('[data-meta-consent="accept"]')
    .addEventListener('click', () => setChoice(true));
  panel
    .querySelector('[data-meta-consent="reject"]')
    .addEventListener('click', () => setChoice(false));
    const footer = document.createElement('footer');
    footer.className = 'sosvan-meta-footer';
    footer.append(settings);
    document.body.append(panel, footer);

  function updateLocale() {
    let droppointLocale = null;
    if (location.hostname.endsWith('droppoint.sosvan.lt')) {
      try {
        droppointLocale = JSON.parse(localStorage.getItem('vuex'))?.locale || 'lt';
      } catch {
        droppointLocale = 'lt';
      }
    }
    const locale =
      new URL(location.href).searchParams.get('lang') ||
      droppointLocale ||
      document.documentElement.lang.slice(0, 2);
    const text = copy[locale] || copy.lt;
    panel.querySelector('strong').textContent = text[0];
    panel.querySelector('p').textContent = text[1];
    panel.querySelector('[data-meta-consent="accept"]').textContent = text[2];
    panel.querySelector('[data-meta-consent="reject"]').textContent = text[3];
    settings.textContent = text[4];
  }

  document.addEventListener('inertia:start', (event) => {
    const visit = event.detail.visit;
    if (
      choice === true &&
      visit.method.toLowerCase() === 'post' &&
      new URL(visit.url, location.origin).pathname === '/register'
    )
      registrations.add(visit.id);
  });
  document.addEventListener('inertia:success', (event) => {
    if (!registrations.delete(event.detail.visitId)) return;
    const props = event.detail.page.props;
    if (
      props.auth?.user &&
      typeof props.registrationEvent === 'string' &&
      props.registrationEvent.length > 0 &&
      !Object.keys(props.errors || {}).length &&
      initialize()
    ) {
      window.fbq('trackSingle', pixelId, 'CompleteRegistration');
    }
  });
  document.addEventListener('inertia:finish', (event) =>
    registrations.delete(event.detail.visit.id),
  );
  document.addEventListener('inertia:navigate', () => {
    updateLocale();
    pageView();
  });
  document.addEventListener(
    'click',
    (event) => {
      if (!location.hostname.endsWith('droppoint.sosvan.lt')) return;
      requestAnimationFrame(updateLocale);
      const target =
        event.target instanceof Element
          ? event.target.closest('a, .app-link-button, .mobile-app-link-button')
          : null;
      if (!target) return;
      const url = target.getAttribute('href');
      if (
        url &&
        new URL(url, location.origin).hostname === 'app.sosvan.com' &&
        new URL(url, location.origin).pathname.replace(/\/$/, '') === '/register' &&
        initialize()
      ) {
        window.fbq('trackSingleCustom', pixelId, 'RegistrationClick');
      }
    },
    true,
  );
  window.addEventListener('storage', (event) => {
    if (event.key !== storageKey) return;
    choice = readChoice();
    panel.hidden = choice !== null;
    if (choice === true) {
      if (initialized) window.fbq('consent', 'grant');
      pageView();
    } else if (initialized) window.fbq('consent', 'revoke');
  });
  window.sosvanMetaPixel = true;
  choice = readChoice();
  panel.hidden = choice !== null;
  updateLocale();
  pageView();
})();
