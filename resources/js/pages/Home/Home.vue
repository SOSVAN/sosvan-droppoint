<template>
  <div id="home-page" class="page">
    <div class="home-page-content">
      <!-- Hero sekcija -->
      <div class="hero-layout">
        <!-- Video sekcija -->
        <!-- <div class="video-section">
          <div class="home-video">
            <iframe 
              src="https://www.youtube.com/embed/0kXEH5fpqLo"
              title="Sosvan pristatymas"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen
            ></iframe>
          </div>
        </div> -->

        <!-- Mygtukai -->
        <div class="user-type-cards">
          <div class="user-type-card" v-for="(card, index) in cards" :key="index" @click="setType(card)">
            <img :src="`${card.image}`" alt="image" />
            <p>{{ $t(card.title) }}</p>
          </div>
        </div>

      </div>

      <!-- Google Maps sekcija su drop points -->
      

      <!-- Price images sekcija po hero -->
      <div class="price-images">
        <div class="maps-section">
        
        <div class="dp-locator-layout">
          <DropPointLocator ref="locator" :points="dropPoints" @located="handleLocated" @focus-point="focusPoint" />
          <div class="map-container">
            <div id="drop-points-map" class="google-map"></div>
            <transition name="dp-map-card">
              <div v-if="selectedPoint" class="map-point-card" data-map-point-card>
                <DropPointCard :point="selectedPoint" :closable="true" @close="closePointCard">
                  <template #actions>
                    <div class="dp-locator-card-actions">
                      <button type="button" data-card-select="dropoff" @click="choosePoint('dropoff')">{{ $t('dp_loc_card_dropoff') }}</button>
                      <button type="button" class="is-outline" data-card-select="pickup" @click="choosePoint('pickup')">{{ $t('dp_loc_card_pickup') }}</button>
                    </div>
                  </template>
                </DropPointCard>
              </div>
            </transition>
          </div>
        </div>
      </div>
        <img
          src="/images/home_sosvan_prices.png"
          alt="Siųskime siuntas per SOSVAN siuntų punktus: Vilnius – Kaunas – Klaipėda, nuo 3.50 € (0–1 kg) iki 20.50 € (30–40 kg)"
          class="price-image price-image--banner"
          data-price-banner
        />
        <div class="price-image-container">
          <img src="/images/price_3.png" alt="Kainos 3" class="price-image" />
          <button class="chat-button" @click="openChat">
            Pasikalbekime
          </button>
        </div>
        <!-- <img src="/images/price_4.png" alt="Kainos 1" class="price-image" /> -->
      </div>

      <!-- Verslo sekcija su nuotrauka -->
      <!-- <div class="business-section">
        <div class="business-left">
          <h2>{{ businessLocale.title }}</h2>
          <h3>{{ businessLocale.subtitle }}</h3>
          <ul>
            <li v-for="(point, i) in businessLocale.points" :key="i">{{ point }}</li>
          </ul>
          <p class="business-summary">{{ businessLocale.summary }}</p>
        </div>
        <div class="business-right">
          <div class="founder-photo">
            <img src="/images/raimi-photo.webp" alt="{{ businessLocale.founderAlt }}" />
          </div>
          <div class="founder-info">
            <div class="founder-role">{{ businessLocale.founderRole }}</div>
            <div class="founder-name">{{ businessLocale.founderName }}</div>
          </div>
          <router-link to="/contact" class="business-cta">{{ businessLocale.cta }}</router-link>
        </div>
      </div> -->

      <!-- Misijos/vertės sekcija -->
      <!-- <div class="mission-section">
        <div class="mission-left">
          <p class="mission-paragraph">{{ missionLocale.left }}</p>
        </div>
        <div class="mission-arrows" aria-hidden="true">
          <span class="arrow">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 50 L66 50" stroke="#e41010" stroke-width="14" stroke-linecap="round"/>
              <path d="M44 22 L90 50 L44 78 Z" fill="#e41010"/>
            </svg>
          </span>
          <span class="arrow">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 50 L66 50" stroke="#e41010" stroke-width="14" stroke-linecap="round"/>
              <path d="M44 22 L90 50 L44 78 Z" fill="#e41010"/>
            </svg>
          </span>
          <span class="arrow">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 50 L66 50" stroke="#e41010" stroke-width="14" stroke-linecap="round"/>
              <path d="M44 22 L90 50 L44 78 Z" fill="#e41010"/>
            </svg>
          </span>
        </div>
        <div class="mission-right">
          <p v-for="(p, i) in missionLocale.right" :key="i" class="mission-paragraph">{{ p }}</p>
        </div>
      </div> -->

      

      <!-- Klausk Raimio sekcija -->
      <div class="ask-raimi">
        <div class="container">
          <div class="ask-raimi__wrap">
            <div class="ask-raimi__header">
              <div class="ask-raimi__title">
                <h4>{{ $t('faq_section_title') }}</h4>
              </div>
              <div class="ask-raimi__intro">
                <p>{{ $t('faq_section_intro') }}</p>
              </div>
            </div>
            
            <!-- Main content section with questions and photo side by side on desktop -->
            <div class="ask-raimi__main-content">
              <div class="ask-raimi__content-left">
                <div v-if="error" class="error-state">
                  <p>{{ $t(error) }}</p>
                </div>
                <div v-else-if="featuredFaqItems.length === 0">
                  <p>{{ $t('faq_no_questions') }}</p>
                </div>
                <div v-else class="ask-raimi__questions">
                  <div 
                    v-for="(item, index) in featuredFaqItems" 
                    :key="item.id"
                    class="ask-raimi__question"
                    :class="{ 'ask-raimi__question--active': activeQuestion === index }"
                  >
                    <div class="ask-raimi__question-title" @click="toggleQuestion(index)">
                      {{ getTranslation(item.name) }}
                    </div>
                    <div class="ask-raimi__question-content">
                      <div v-html="getTranslation(item.description)"></div>
                    </div>
                  </div>
                </div>
                
                <div class="ask-raimi__actions">
                  <router-link to="/faq" class="ask-raimi__view-all">
                    {{ $t('faq_view_all') }}
                  </router-link>
                </div>
              </div>
              
              <div class="ask-raimi__content-right">
                <div class="ask-raimi__photo-questions">
                  <img src="/images/1.png" alt="Klausk Raimio iliustracija" />
                </div>
              </div>
            </div>
            
            <!-- Contacts section at the bottom -->
            <div class="ask-raimi__contacts-clean">
              <div class="contacts-info">
                <div class="contact-info-item facebook-contact">
                  <span class="icon-svg">
                    <!-- Facebook SVG -->
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22.675 0h-21.35C.595 0 0 .592 0 1.326v21.348C0 23.408.595 24 1.325 24h11.495v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.797.143v3.24l-1.918.001c-1.504 0-1.797.715-1.797 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116C23.406 24 24 23.408 24 22.674V1.326C24 .592 23.406 0 22.675 0" fill="#1877f2"/><path d="M16.671 24v-9.294h3.12l.467-3.622h-3.587V8.771c0-1.048.293-1.763 1.797-1.763l1.918-.001v-3.24c-.334-.044-1.472-.143-2.797-.143-2.766 0-4.659 1.688-4.659 4.788v2.671H9.692v3.622h3.128V24h3.851z" fill="#fff"/></svg>
                  </span>
                  <a href="https://www.facebook.com/raimis.trumpa/" target="_blank">Facebook</a>
                </div>
                <div class="contact-info-item email-contact">
                  <span class="icon-svg">
                    <!-- Email SVG -->
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 4.75A2.75 2.75 0 0 1 4.75 2h14.5A2.75 2.75 0 0 1 22 4.75v14.5A2.75 2.75 0 0 1 19.25 22H4.75A2.75 2.75 0 0 1 2 19.25V4.75Zm2.75-1.25A1.25 1.25 0 0 0 3.5 4.75v.637l8.5 6.375 8.5-6.375v-.637A1.25 1.25 0 0 0 19.25 3.5H4.75Zm16 2.72-7.7 5.775a1.25 1.25 0 0 1-1.5 0L3.5 6.22v13.03c0 .69.56 1.25 1.25 1.25h14.5c.69 0 1.25-.56 1.25-1.25V6.22Z" fill="#6b7280"/></svg>
                  </span>
                  <a href="mailto:hello@sosvan.com">hello@sosvan.com</a>
                </div>
                <div class="contact-info-item phone-contact">
                  <span class="icon-svg">
                    <!-- Phone SVG -->
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.62 10.79a15.053 15.053 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.07 21 3 13.93 3 5a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.24 1.01l-2.2 2.2Z" fill="#059669"/></svg>
                  </span>
                  <a href="tel:+37069432000">+370 694 32 000</a>
                </div>
              </div>
              <div class="contacts-photo-clean">
                <img src="/images/2.jpeg" alt="Raimis" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Chat Modal -->
    <ChatModal 
      :show="showModal" 
      @close="closeModal" 
      @submit="handleFormSubmit"
    />
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted, computed, watch } from 'vue';
import { useStore } from 'vuex';
import { useRouter } from 'vue-router';
import data from './data';
import faqService, { FaqItem, FaqTranslations } from '../../services/faqService';
import apiService from '../../services/apiService';
import ChatModal from '../../components/ChatModal.vue';
import DropPointCard from '../../components/DropPointCard/DropPointCard.vue';
import DropPointLocator from '../../components/DropPointLocator/DropPointLocator.vue';
import './styles.scss';

export default defineComponent({
  name: 'HomePage',
  components: {
    ChatModal,
    DropPointCard,
    DropPointLocator,
  },
  setup() {
    const store = useStore();
    const router = useRouter();
    const activeQuestion = ref<number | null>(null);
    const featuredFaqItems = ref<FaqItem[]>([]);
    const isLoadingFaq = ref(false);
    const error = ref<string | null>(null);
    const map = ref<any>(null);
    const dropPoints = ref<any[]>([]);
    const isLoadingMap = ref(false);
    const selectedPoint = ref<any>(null);

    const locator = ref<any>(null);
    // žymeklių paspaudimai pagal punkto id – kad punktą būtų galima atidaryti iš sąrašo
    const markerActions: Record<number, () => void> = {};
    let userMarker: any = null;

    const closePointCard = () => {
      selectedPoint.value = null;
    };

    const focusPoint = (point: any) => {
      const open = markerActions[point?.id];
      if (open) {
        open();
      }
    };

    // Kortelės mygtukai „Paliksiu siuntą čia“ / „Gavėjas atsiims čia“
    const choosePoint = (row: 'dropoff' | 'pickup') => {
      if (selectedPoint.value && locator.value) {
        locator.value.selectPoint(row, selectedPoint.value);
        selectedPoint.value = null;
      }
    };

    // Įvedus adresą: pažymime jį žemėlapyje ir parodome artimiausius punktus
    const handleLocated = ({ location, nearest }: { location: { lat: number; lng: number }; nearest: any[] }) => {
      const googleMaps = (window as any).google;
      if (!map.value || !googleMaps || !googleMaps.maps) {
        return;
      }
      selectedPoint.value = null;

      if (!userMarker) {
        userMarker = new googleMaps.maps.Marker({
          map: map.value,
          zIndex: 20,
          icon: {
            path: googleMaps.maps.SymbolPath.CIRCLE,
            scale: 9,
            fillColor: '#2563eb',
            fillOpacity: 1,
            strokeColor: '#ffffff',
            strokeWeight: 3,
          },
        });
      }
      userMarker.setPosition(location);

      const bounds = new googleMaps.maps.LatLngBounds();
      bounds.extend(location);
      nearest.slice(0, 3).forEach((point) => {
        bounds.extend({
          lat: parseFloat(point.coordinates.latitude),
          lng: parseFloat(point.coordinates.longitude),
        });
      });
      map.value.fitBounds(bounds, 70);
      if ((map.value.getZoom() || 0) > 15) {
        map.value.setZoom(15);
      }
    };
    
    // Modal state
    const showModal = ref(false);

    // Gauti dabartinę kalbą iš store
    const currentLocale = computed(() => store.state.locale || 'lt');

    // Helper funkcija vertime
    const getTranslation = (translations: FaqTranslations): string => {
      return translations[currentLocale.value] || translations.lt || '';
    };
 
    const setType = (card) => {
      if (card.url) {
        router.push({
          name: card.url,
        })
      } else {
        store.dispatch('setUserType', card.type);
        router.push('/login');
      }
    };

    const openChat = () => {
      showModal.value = true;
    };

    const closeModal = () => {
      showModal.value = false;
    };

    const handleFormSubmit = (formData: any) => {
      // Čia galite pridėti API kvietimą
      // Pavyzdžiui: await apiService.post('/contact', formData);
      console.log('Form submitted:', formData);
    };

    const toggleQuestion = (index: number) => {
      if (activeQuestion.value === index) {
        activeQuestion.value = null;
      } else {
        activeQuestion.value = index;
      }
    };

    const loadFeaturedFaq = async () => {
      try {
        isLoadingFaq.value = true;
        const response = await faqService.getFeaturedFaq();
        if (response.success) {
          featuredFaqItems.value = response.data as FaqItem[];
        }
      } catch (e) {
        console.error('Error loading featured FAQ:', e);
        error.value = 'faq_load_error';
        // Fallback duomenys su visomis kalbomis
        featuredFaqItems.value = [
          {
            id: 1,
            name: { lt: 'Kas yra Sosvan?', en: 'What is Sosvan?', ru: 'Что такое Sosvan?' },
            description: { 
              lt: 'Sosvan yra žmonių bendruomenės pervežimų platforma, kuri jungia siuntėjus su vežėjais.',
              en: 'Sosvan is a community transport platform that connects senders with carriers.',
              ru: 'Sosvan - это платформа сообщества перевозок, которая связывает отправителей с перевозчиками.'
            },
            is_featured: true,
            position: 1
          }
        ];
      } finally {
        isLoadingFaq.value = false;
      }
    };

    const loadDropPoints = async () => {
      try {
        isLoadingMap.value = true;
        const response = await apiService.get('/drop-point/all');
        if (response.status === 200) {
          dropPoints.value = response.data.data || [];
        }
      } catch (e) {
        console.error('Error loading drop points:', e);
      } finally {
        isLoadingMap.value = false;
      }
    };

    const initializeGoogleMap = () => {
      const googleMaps = (window as any).google;
      if (!googleMaps || !googleMaps.maps) {
        console.error('Google Maps API not loaded');
        return;
      }

      // Lietuvos centras
      const lithuaniaCenter = { lat: 55.1694, lng: 23.8813 };
      const isMobileDevice = window.matchMedia('(max-width: 768px)').matches;

      const mapOptions: any = {
        zoom: isMobileDevice ? 6 : 7,
        center: lithuaniaCenter,
        mapTypeId: 'roadmap',
        gestureHandling: 'greedy',
        clickableIcons: false,
        zoomControl: true,
        fullscreenControl: false,
        streetViewControl: false,
        mapTypeControl: false,
        zoomControlOptions: {
          // kairėje – kad neužliptų ant siuntų punkto kortelės
          position: googleMaps.maps.ControlPosition.LEFT_BOTTOM,
        },
        styles: [
          { elementType: "geometry", stylers: [{ color: "#2d3436" }] },
          { elementType: "labels.icon", stylers: [{ visibility: "off" }] },
          { elementType: "labels.text.fill", stylers: [{ color: "#b2bec3" }] },
          { elementType: "labels.text.stroke", stylers: [{ color: "#2d3436" }] },
          { featureType: "administrative", elementType: "geometry", stylers: [{ color: "#636e72" }] },
          { featureType: "administrative.country", elementType: "labels.text.fill", stylers: [{ color: "#dfe6e9" }] },
          { featureType: "administrative.land_parcel", stylers: [{ visibility: "off" }] },
          { featureType: "administrative.locality", elementType: "labels.text.fill", stylers: [{ color: "#dfe6e9" }] },
          { featureType: "poi", elementType: "labels.text.fill", stylers: [{ color: "#b2bec3" }] },
          { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] },
          { featureType: "poi.park", elementType: "geometry", stylers: [{ color: "#263238" }] },
          { featureType: "poi.park", elementType: "labels.text.fill", stylers: [{ color: "#95a5a6" }] },
          { featureType: "road", elementType: "geometry.fill", stylers: [{ color: "#4a5568" }] },
          { featureType: "road", elementType: "labels.text.fill", stylers: [{ color: "#cbd5e0" }] },
          { featureType: "road.arterial", elementType: "geometry", stylers: [{ color: "#556270" }] },
          { featureType: "road.highway", elementType: "geometry", stylers: [{ color: "#5f6a78" }] },
          { featureType: "road.highway.controlled_access", elementType: "geometry", stylers: [{ color: "#6c7a89" }] },
          { featureType: "road.local", elementType: "labels.text.fill", stylers: [{ color: "#a0aec0" }] },
          { featureType: "transit", elementType: "labels.text.fill", stylers: [{ color: "#b2bec3" }] },
          { featureType: "water", elementType: "geometry", stylers: [{ color: "#1a252f" }] },
          { featureType: "water", elementType: "labels.text.fill", stylers: [{ color: "#718096" }] }
        ]
      } as any;
      
      map.value = new googleMaps.maps.Map(document.getElementById('drop-points-map'), mapOptions);

      // Pridėti drop points marker'ius
      const markerSize = isMobileDevice ? 68 : 40;
      const markerIcon = (size: number) => ({
        url: '/icons/sosvan-marker.svg',
        scaledSize: new googleMaps.maps.Size(size, size),
        anchor: new googleMaps.maps.Point(size / 2, size - 4),
      });
      let activeMarker: any = null;

      const resetActiveMarker = () => {
        if (activeMarker) {
          activeMarker.setIcon(markerIcon(markerSize));
          activeMarker.setZIndex(1);
          activeMarker = null;
        }
      };

      map.value.addListener('click', () => {
        resetActiveMarker();
        selectedPoint.value = null;
      });

      watch(selectedPoint, (point) => {
        if (!point) {
          resetActiveMarker();
        }
      });

      dropPoints.value.forEach((point) => {
        // LP Express paštomatai žemėlapyje neberodomi
        if (point.type === 'udrop') {
          return;
        }

        if (point.coordinates && point.coordinates.latitude && point.coordinates.longitude) {
          const marker = new googleMaps.maps.Marker({
            position: {
              lat: parseFloat(point.coordinates.latitude),
              lng: parseFloat(point.coordinates.longitude)
            },
            map: map.value,
            title: point.address,
            icon: markerIcon(markerSize),
            zIndex: 1,
          });

          const openPoint = () => {
            resetActiveMarker();
            activeMarker = marker;
            marker.setIcon(markerIcon(Math.round(markerSize * 1.35)));
            marker.setZIndex(10);
            selectedPoint.value = point;

            if ((map.value.getZoom() || 0) < 12) {
              map.value.setZoom(13);
            }
            map.value.panTo(marker.getPosition() as any);
            if (isMobileDevice) {
              // kortelė atsidaro apačioje – žymeklį pakeliame aukščiau
              map.value.panBy(0, 150);
            } else {
              // kortelė dešinėje – žymeklį paliekame kairėje žemėlapio pusėje
              map.value.panBy(170, 0);
            }
          };

          marker.addListener('click', openPoint);
          markerActions[point.id] = openPoint;
        }
      });
    };

    onMounted(async () => {
      loadFeaturedFaq();
      await loadDropPoints();
      
      // Palaukti, kol Google Maps API bus užkrautas
      const checkGoogleMaps = () => {
        if (typeof (window as any).google !== 'undefined') {
          initializeGoogleMap();
        } else {
          setTimeout(checkGoogleMaps, 100);
        }
      };
      checkGoogleMaps();
    });

    const businessText = {
      lt: {
        title: 'Sosvan verslui',
        subtitle: 'Kodėl verta rinktis „Sosvan“?',
        points: [
          'Greitis – siunta išsiųsta ryte ar per pietus, bus pristatyta dar tą pačią dieną.',
          'Patikimumas – kiekvienas pervežimas atliekamas atsakingai, su asmeniniu požiūriu į Jūsų siuntas.',
          'Efektyvumas – tiesioginis pristatymas nuo siuntėjo iki gavėjo, be papildomų grandžių ir uždelsimų.',
          'Bendruomeniškumas – remiame smulkius vežėjus, kurie užtikrina lankstumą ir rūpestį.'
        ],
        summary: 'Su „Sosvan“ Jūsų verslas gali pasiūlyti klientams greitą, saugų ir patikimą pristatymą.',
        founderRole: 'Sosvan įkūrėjas',
        founderName: 'Raimundas Duoba',
        founderAlt: 'Raimundas Duoba',
        cta: 'Pasikalbėkime'
      },
      en: {
        title: 'Sosvan for Business',
        subtitle: 'Why choose Sosvan?',
        points: [
          'Speed – shipments sent in the morning or afternoon are delivered the same day.',
          'Reliability – every transport is handled responsibly, with personal care for your parcels.',
          'Efficiency – direct delivery from sender to recipient, without extra links or delays.',
          'Community – we support small carriers who provide flexibility and care.'
        ],
        summary: 'With Sosvan your business can offer clients fast, safe and reliable delivery.',
        founderRole: 'Sosvan Founder',
        founderName: 'Raimundas Duoba',
        founderAlt: 'Raimundas Duoba',
        cta: 'Let’s talk'
      },
      ru: {
        title: 'Sosvan для бизнеса',
        subtitle: 'Почему стоит выбрать Sosvan?',
        points: [
          'Скорость – отправление, сделанное утром или днём, доставляется в тот же день.',
          'Надёжность – каждую перевозку выполняем ответственно, с личным подходом к вашим посылкам.',
          'Эффективность – прямая доставка от отправителя к получателю, без лишних звеньев и задержек.',
          'Сообщество – поддерживаем малых перевозчиков, обеспечивающих гибкость и заботу.'
        ],
        summary: 'С Sosvan ваш бизнес может предлагать клиентам быструю, безопасную и надёжную доставку.',
        founderRole: 'Основатель Sosvan',
        founderName: 'Раймундас Дуоба',
        founderAlt: 'Раймундас Дуоба',
        cta: 'Поговорим'
      }
    } as const;

    const businessLocale = computed(() => {
      return businessText[currentLocale.value as 'lt' | 'en' | 'ru'] || businessText.lt;
    });

    const missionText = {
      lt: {
        left: '„Sosvan atsirado tam, kad siuntos keliautų saugiai, greitai ir be sandėlių. Dalindamiesi pervežimais bei užmokesčiu, mes remiame smulkius vežėjus ir kuriame bendruomenišką pristatymo būdą.“',
        right: [
          '„Sosvan jau 5 metus buria bendruomenę, prie kurios prisijungė 18 000 vežėjų. Lietuvoje yra daugiau nei 1,7 mln. vairuojamų automobilių, tad augimo galimybės – milžiniškos. Tikimės, kad kasmet mūsų gretas papildys nauji vežėjai, o tai leis plėstis ne tik į kitus Lietuvos miestus, bet ir į Europos rinką.“',
          '„Mes siūlome tos pačios dienos pristatymą, o ypatingą dėmesį skiriame sudėtingoms siuntoms: dūžtančioms, nestandartinėms ar reikalaujančioms papildomos priežiūros. Mūsų filosofija paprasta – ten, kur kiti sako „ne“, Sosvan visada sako „taip“.“',
          '„Vis daugiau žmonių prisijungia prie Sosvan bendruomenės, įvertindami jos naudą verslui ir siuntėjams. Šiais metais planuojame pervežti siuntas ir pasidalinti užmokesčiu su vežėjais net už 500 000 eurų.“'
        ]
      },
      en: {
        left: '“Sosvan was created so parcels travel safely, quickly and without warehousing. By sharing deliveries and rewards, we support small carriers and build a community‑driven way of delivery.”',
        right: [
          '“For 5 years Sosvan has been building a community, joined by 18,000 carriers. In Lithuania there are more than 1.7 million vehicles, so growth opportunities are huge. We expect new carriers to join every year, enabling us to expand not only to other Lithuanian cities but also across Europe.”',
          '“We offer same‑day delivery and pay special attention to complex shipments: fragile, non‑standard or requiring extra care. Our philosophy is simple – where others say “no”, Sosvan always says “yes”.“',
          '“More and more people are joining the Sosvan community, valuing its benefits for businesses and senders. This year we plan to transport parcels and share rewards with carriers for up to €500,000.”'
        ]
      },
      ru: {
        left: '«Sosvan появился, чтобы посылки доставлялись безопасно, быстро и без складов. Делясь перевозками и вознаграждением, мы поддерживаем малых перевозчиков и создаём сообщественный способ доставки.»',
        right: [
          '«Уже 5 лет Sosvan создаёт сообщество, к которому присоединились 18 000 перевозчиков. В Литве более 1,7 млн автомобилей, поэтому возможности роста колоссальные. Мы ожидаем, что каждый год к нам будут присоединяться новые перевозчики, что позволит расширяться не только в другие города Литвы, но и на рынки Европы.»',
          '«Мы предлагаем доставку в тот же день и уделяем особое внимание сложным отправлениям: хрупким, нестандартным или требующим дополнительного ухода. Наша философия проста — там, где другие говорят “нет”, Sosvan всегда говорит “да”.»',
          '«Всё больше людей присоединяются к сообществу Sosvan, оценивая его пользу для бизнеса и отправителей. В этом году мы планируем перевезти посылки и разделить вознаграждение с перевозчиками на сумму до 500 000 евро.»'
        ]
      }
    } as const;

    const missionLocale = computed(() => missionText[currentLocale.value as 'lt' | 'en' | 'ru'] || missionText.lt);

    return {
      setType,
      openChat,
      closeModal,
      handleFormSubmit,
      showModal,
      store,
      router,
      activeQuestion,
      toggleQuestion,
      featuredFaqItems,
      isLoadingFaq,
      currentLocale,
      getTranslation,
      error,
      businessLocale,
      missionLocale,
      map,
      dropPoints,
      isLoadingMap,
      selectedPoint,
      closePointCard,
      locator,
      focusPoint,
      choosePoint,
      handleLocated,
    };
  },
  data() {
    return data.data();
  },
  methods: {
    setType(type: string) {
      this.store.dispatch('setUserType', type);
      this.$router.push('/login');
    },
  },
});
</script>

<style lang="scss" scoped>
.loading-spinner {
    width: 24px;
    height: 24px;
    border: 3px solid #e5e7eb;
    border-top-color: #3b82f6;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>
