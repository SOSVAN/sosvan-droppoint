<template>
  <div class="route-map-container">
    <div v-if="isLoading" class="map-loading">
      <i class="fas fa-spinner fa-spin"></i>
      <p>{{ $t('loading_route') }}</p>
    </div>
    <div v-if="error" class="map-error">
      <i class="fas fa-exclamation-triangle"></i>
      <p>{{ error }}</p>
    </div>
    <div ref="mapContainer" class="map-canvas" v-show="!isLoading && !error"></div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, onMounted, watch, nextTick } from 'vue';
import { useI18n } from 'vue-i18n';

// Declare google maps type
declare const google: any;

export default defineComponent({
  name: 'RouteMap',
  props: {
    pickup: {
      type: Object,
      required: true,
      // { address: string, city: string, coordinates?: { latitude: string, longitude: string } }
    },
    delivery: {
      type: Object,
      required: true,
      // { address: string, city: string, coordinates?: { latitude: string, longitude: string } }
    },
  },
  setup(props) {
    const { t } = useI18n();
    const mapContainer = ref<HTMLElement | null>(null);
    const isLoading = ref(false);
    const error = ref('');
    let map: any = null;
    let directionsService: any = null;
    let directionsRenderer: any = null;
    let retryCount = 0;
    const maxRetries = 10;

    const initMap = async () => {
      try {
        error.value = '';
        
        // Wait for DOM to be ready
        await nextTick();

        // Check if mapContainer is available
        if (!mapContainer.value) {
          retryCount++;
          if (retryCount < maxRetries) {
            setTimeout(initMap, 100);
            return;
          } else {
            error.value = 'Map container could not be initialized';
            isLoading.value = false;
            return;
          }
        }

        isLoading.value = true;

        // Check if Google Maps is loaded
        if (typeof google === 'undefined' || !google.maps) {
          error.value = t('google_maps_not_loaded');
          isLoading.value = false;
          return;
        }

        // Initialize map
        map = new google.maps.Map(mapContainer.value, {
          zoom: 8,
          center: { lat: 54.687157, lng: 25.279652 }, // Vilnius
          mapTypeControl: false,
          streetViewControl: false,
          fullscreenControl: true,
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
        });

        directionsService = new google.maps.DirectionsService();
        directionsRenderer = new google.maps.DirectionsRenderer({
          map: map,
          suppressMarkers: false,
          polylineOptions: {
            strokeColor: '#C4262D',
            strokeWeight: 5,
            strokeOpacity: 0.8,
          },
        });

        // Get coordinates and calculate route
        const origin = await getCoordinates(props.pickup);
        const destination = await getCoordinates(props.delivery);

        if (!origin || !destination) {
          error.value = t('could_not_find_addresses');
          isLoading.value = false;
          return;
        }

        // Calculate route
        calculateRoute(origin, destination);

      } catch (err: any) {
        console.error('Map initialization error:', err);
        error.value = err.message || t('map_load_error');
        isLoading.value = false;
      }
    };

    const getCoordinates = async (location: any): Promise<string | null> => {
      // PIRMA: Bandyti koordinatės (jei yra)
      if (location.coordinates?.latitude && location.coordinates?.longitude) {
        return `${location.coordinates.latitude},${location.coordinates.longitude}`;
      }

      // ANTRA: Jei nėra koordinačių - grąžinti adresą (Google Directions API pačios geocoding padarys)
      if (location.address && location.city) {
        return `${location.address}, ${location.city}, Lithuania`;
      }

      return null;
    };

    const calculateRoute = (origin: string, destination: string) => {
      const request = {
        origin: origin,
        destination: destination,
        travelMode: google.maps.TravelMode.DRIVING,
      };

      directionsService.route(request, (result: any, status: any) => {
        if (status === 'OK') {
          // VEIKIA - rodyti maršrutą
          directionsRenderer.setDirections(result);
          isLoading.value = false;
        } else {
          // NEVEIKIA - bandyti su raw adresais
          tryRawAddresses();
        }
      });
    };

    const tryRawAddresses = () => {
      // TREČIA: Bandyti su raw adresų tekstais (be "Lithuania")
      const rawOrigin = `${props.pickup.address}, ${props.pickup.city}`;
      const rawDestination = `${props.delivery.address}, ${props.delivery.city}`;
      
      const rawRequest = {
        origin: rawOrigin,
        destination: rawDestination,
        travelMode: google.maps.TravelMode.DRIVING,
      };

      directionsService.route(rawRequest, (result: any, status: any) => {
        if (status === 'OK') {
          // VEIKIA su raw adresais
          directionsRenderer.setDirections(result);
          isLoading.value = false;
        } else {
          // Jei ir tai neveikia - rodyti adresų tekstą vietoj klaidos
          showAddressTextFallback();
        }
      });
    };

    const showAddressTextFallback = () => {
      // Vietoj klaidos - rodyti adresų informaciją
      error.value = '';
      isLoading.value = false;
      
      // Paslėpti map ir rodyti adresų tekstą
      if (mapContainer.value) {
        mapContainer.value.style.display = 'none';
      }
      
      // Rodyti adresų tekstą
      const addressText = document.createElement('div');
      addressText.className = 'address-fallback';
      addressText.innerHTML = `
        <div style="padding: 20px; text-align: center; background: #f8f9fa; border-radius: 8px; margin: 10px;">
          <h4 style="color: #333; margin-bottom: 10px;">Maršruto informacija</h4>
          <div style="color: #666;">
            <div><strong>Nuo:</strong> ${props.pickup.address}, ${props.pickup.city}</div>
            <div style="margin: 10px 0;">↓</div>
            <div><strong>Iki:</strong> ${props.delivery.address}, ${props.delivery.city}</div>
          </div>
        </div>
      `;
      
      if (mapContainer.value?.parentNode) {
        mapContainer.value.parentNode.appendChild(addressText);
      }
    };

    onMounted(async () => {
      // Wait for DOM to be fully rendered
      await nextTick();
      
      // Wait for Google Maps to be ready
      const checkGoogleMaps = () => {
        if (typeof google !== 'undefined' && google.maps) {
          initMap();
        } else {
          setTimeout(checkGoogleMaps, 100);
        }
      };
      checkGoogleMaps();
    });

    watch(() => [props.pickup, props.delivery], () => {
      if (map) {
        retryCount = 0;
        initMap();
      }
    }, { deep: true });

    return {
      mapContainer,
      isLoading,
      error,
      t,
    };
  },
});
</script>

<style scoped>
.route-map-container {
  width: 100%;
  height: 300px;
  border-radius: 8px;
  overflow: hidden;
  margin: 0;
  border: 1px solid #e5e7eb;
}

.map-canvas {
  width: 100%;
  height: 100%;
}

.map-loading,
.map-error {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100%;
  background: #f9fafb;
  color: #6b7280;
}

.map-loading i,
.map-error i {
  font-size: 32px;
  margin-bottom: 12px;
}

.map-loading i {
  color: #C4262D;
}

.map-error i {
  color: #ef4444;
}

.map-loading p,
.map-error p {
  margin: 0;
  font-size: 14px;
}

@media (max-width: 768px) {
  .route-map-container {
    height: 250px;
  }
}
</style>

