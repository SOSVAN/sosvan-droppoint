<template>
  <div v-if="isMapReady" class="google-map-wrapper">
    <GMapMap
      :center="mapCenter"
      :zoom="zoomLevel"
      map-type-id="roadmap"
      :options="mapOptions"
      style="width: 100%; height: 560px"
    >
      <GMapMarker
        v-for="(marker, index) in markers"
        @click="isModalOpen = index"
        :key="`marker-${index}-${marker.position.lat}-${marker.position.lng}`"
        :position="marker.position"
        :icon="getMarkerIcon(marker.type, marker.isSelected)"
      />
    </GMapMap>
  </div>
  <div
    v-else
    class="google-map-empty"
  >
    <p>{{ $t('map_loading') || 'Kraunama...' }}</p>
  </div>
  <GoogleMapModal
    :arrIndex="isModalOpen"
    :isModalShowing="isModalOpen !== null"
    :objectData="data"
    @closeModal="isModalOpen = null"
    @selectDropPoint="handleSelectDropPoint"
  />
</template>

<script lang="ts">
import { computed, defineComponent, onMounted, ref, toRefs, watch } from 'vue';
import GoogleMapModal from './components/GoogleMapModal/GoogleMapModal.vue';
export default defineComponent({
  name: 'GoogleMap',
  components: {
    GoogleMapModal,
  },
  props: {
    markers: {
      Array,
      default: () => [],
    },
  },
  emits: ['selectDropPoint'],
  setup(props, { emit }) {
    const { markers } = toRefs(props); // spread array
    const isModalOpen = ref(null);
    const isMapReady = ref(false);

    onMounted(() => {
      // Small delay to ensure DOM is ready
      setTimeout(() => {
        isMapReady.value = true;
      }, 100);
    });

    // Watch for markers changes to ensure map updates
    watch(() => markers.value, (newMarkers) => {
      if (newMarkers && newMarkers.length > 0 && !isMapReady.value) {
        // If markers are loaded but map isn't ready, wait a bit more
        setTimeout(() => {
          isMapReady.value = true;
        }, 200);
      }
    }, { immediate: true, deep: true });

    const data = computed(() => {
      return markers.value.map((dropPoint) => ({
        id: dropPoint.id,
        title: dropPoint.user_name,
        address: dropPoint.name,
        work_hours: dropPoint.work_hours,
        phone: dropPoint.user_phone,
        city_name: dropPoint.city_name,
        accepted_shipment_types: dropPoint.accepted_shipment_types,
        photo: dropPoint.photo,
      }));
    });

    const transformedMarkers = computed(() => {
      if (!markers.value || markers.value.length === 0) {
        return [];
      }
      
      const transformed = markers.value
        .map((marker) => {
          // Handle coordinates that might be a string or object
          let coordinates = marker.coordinates;
          
          // If coordinates is a string, try to parse it
          if (typeof coordinates === 'string') {
            try {
              coordinates = JSON.parse(coordinates);
            } catch (e) {
              console.warn('Failed to parse coordinates string:', coordinates, e);
              return null;
            }
          }
          
          // Skip if coordinates is null, undefined, or not an object
          if (!coordinates || typeof coordinates !== 'object') {
            return null;
          }
          
          // Get latitude and longitude - handle both string and number types
          let lat: number | null = null;
          let lng: number | null = null;
          
          if (coordinates.latitude !== undefined && coordinates.latitude !== null) {
            lat = typeof coordinates.latitude === 'string' 
              ? parseFloat(coordinates.latitude) 
              : Number(coordinates.latitude);
          }
          
          if (coordinates.longitude !== undefined && coordinates.longitude !== null) {
            lng = typeof coordinates.longitude === 'string' 
              ? parseFloat(coordinates.longitude) 
              : Number(coordinates.longitude);
          }
          
          // Validate that both lat and lng are valid numbers
          if (lat === null || lng === null || isNaN(lat) || isNaN(lng)) {
            console.warn('Invalid coordinates for marker:', marker.id, { lat, lng, coordinates });
            return null;
          }
          
          // Validate latitude and longitude ranges
          if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
            console.warn('Coordinates out of range for marker:', marker.id, { lat, lng });
            return null;
          }
          
          return {
            position: {
              lat,
              lng,
            },
            type: marker.type,
            isSelected: marker.isSelected || false,
          };
        })
        .filter((marker) => marker !== null); // Remove null entries
      
      return transformed;
    });

    // Find selected droppoint to center map on it
    const selectedMarker = computed(() => {
      return transformedMarkers.value.find(marker => marker.isSelected);
    });

    // calculate center map - prioritize selected droppoint
    const mapCenter = computed(() => {
      if (transformedMarkers.value.length === 0) {
        // Default center for Lithuania (Kaunas area)
        return { lat: 54.8985, lng: 23.9036 };
      }
      
      // If there's a selected droppoint, center on it
      if (selectedMarker.value) {
        return {
          lat: selectedMarker.value.position.lat,
          lng: selectedMarker.value.position.lng,
        };
      }
      
      // Otherwise, center on average of all markers
      const sum = transformedMarkers.value.reduce(
        (acc, marker) => {
          acc.lat += marker.position.lat;
          acc.lng += marker.position.lng;
          return acc;
        },
        { lat: 0, lng: 0 },
      );
      return {
        lat: sum.lat / transformedMarkers.value.length,
        lng: sum.lng / transformedMarkers.value.length,
      };
    });

    // Calculate zoom level based on number of markers
    const zoomLevel = computed(() => {
      if (transformedMarkers.value.length === 0) {
        return 10; // Default zoom for Lithuania
      }
      
      if (transformedMarkers.value.length === 1) {
        return 14; // Close zoom for single marker
      }
      
      // Calculate bounds to determine appropriate zoom
      const lats = transformedMarkers.value.map(m => m.position.lat);
      const lngs = transformedMarkers.value.map(m => m.position.lng);
      const minLat = Math.min(...lats);
      const maxLat = Math.max(...lats);
      const minLng = Math.min(...lngs);
      const maxLng = Math.max(...lngs);
      
      const latDiff = maxLat - minLat;
      const lngDiff = maxLng - minLng;
      const maxDiff = Math.max(latDiff, lngDiff);
      
      // Adjust zoom based on spread of markers
      if (maxDiff > 0.1) return 10;
      if (maxDiff > 0.05) return 11;
      if (maxDiff > 0.02) return 12;
      if (maxDiff > 0.01) return 13;
      return 14;
    });

    const handleSelectDropPoint = (dropPoint) => {
      emit('selectDropPoint', dropPoint);
    };

    const getMarkerIcon = (type: string, isSelected: boolean = false) => {
      // console.log('=== MAP DEBUG ===');
      // console.log('Getting marker icon for type:', type, 'isSelected:', isSelected);
      
      // Use existing icons - no separate selected icons
      if (type === 'udrop') {
        // console.log('Using LP Paštas icon: /icons/ltpastas.svg');
        return '/icons/ltpastas.svg';
      }
      // console.log('Using default sosvan marker icon: /icons/sosvan-marker.svg');
      return '/icons/sosvan-marker.svg'; // default for drop_point
    };

    const mapOptions = {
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
    };

    return {
      mapCenter,
      zoomLevel,
      isModalOpen,
      data,
      markers: transformedMarkers,
      handleSelectDropPoint,
      getMarkerIcon,
      mapOptions,
      isMapReady,
    };
  },
});
</script>

<style scoped>
.google-map-empty {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 560px;
  background-color: #ececec;
  color: #4a5568;
  font-size: 1rem;
}
</style>
