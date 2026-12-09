<template>
  <div class="form-input">
    <p v-if="translation">{{ translation }}</p>
    <input
      type="text"
      :id="`google-address-input-${uniqueId}`"
      v-model="address"
      :placeholder="placeholder"
      v-bind:style="[!msg.state ? 'border: 1px solid #C4262D' : '']"
      @input="handleManualInput"
    />
    <input type="hidden" v-model="latitude" />
    <input type="hidden" v-model="longitude" />

    <div class="error-wrapper">
      <span class="error-color font-small" v-if="!msg.state">{{ $t(msg.message) }}</span>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, onMounted, PropType, ref, watch } from 'vue';
import './googleInput.scss';
declare var google: any;

interface Message {
  state: Boolean;
  message: string;
}

export default defineComponent({
  name: 'GooleAddressInput',
  components: {},
  props: {
    translation: {
      type: String,
      required: false,
    },
    placeholder: {
      type: String,
      required: false,
    },
    msg: {
      type: Object as PropType<Message>,
      default: { state: true, message: '' },
      required: false,
    },
    uniqueId: {
      type: String,
      required: false,
    },
    initialAddress: {
      type: String,
      default: '',
    },
  },
  emits: ['updateAddressData', 'addressSelected', 'updateValidationMessage'],
  setup(props, { emit }) {
    const address = ref(props.initialAddress || '');
    const latitude = ref('');
    const longitude = ref('');
    const isAddressSelected = ref(false);
    let debounceTimeout = null;

    watch(
      () => props.initialAddress,
      (newVal) => {
        if (newVal) {
          address.value = newVal;
          isAddressSelected.value = true;
        }
      },
    );
    watch(address, () => {
      if (debounceTimeout) clearTimeout(debounceTimeout);

      debounceTimeout = setTimeout(() => {
        try {
          if (!address.value) {
            emit('updateValidationMessage', { state: false, message: 'required_field' });
          } else if (!isAddressSelected.value && address.value) {
            // If Google Maps failed, allow manual input
            if (address.value.length > 5) {
              // console.log('Allowing manual address input:', address.value);
              emit('updateValidationMessage', { state: true, message: '' });
              // Emit manual address data
              emit('updateAddressData', {
                address: address.value,
                apartment: '',
                city: '',
                zip_code: '',
                lat: null,
                lng: null,
              });
            } else {
              emit('updateValidationMessage', { state: false, message: 'invalid_address_error' });
            }
          }
        } catch (error) {
          console.error('Error in address validation:', error);
          emit('updateValidationMessage', { state: false, message: 'invalid_address_error' });
        }
      }, 1000);
    });

    const parseAddressComponents = (place) => {
      let parsedData = { address: '', apartment: '', city: '', zip_code: '' };
      let streetNumber = '';
      let route = '';
      let subpremise = '';

      place.address_components.forEach((component) => {
        const types = component.types;
        if (types.includes('street_number')) {
          streetNumber = component.short_name;
        } else if (types.includes('route')) {
          route = component.short_name;
        } else if (types.includes('subpremise')) {
          subpremise = component.short_name;
        } else if (types.includes('locality')) {
          parsedData.city = component.long_name;
        } else if (types.includes('postal_code')) {
          parsedData.zip_code = component.long_name;
        }
      });

      parsedData.address = `${route} ${streetNumber}`.trim();
      parsedData.apartment = subpremise;
      latitude.value = place.geometry.location.lat();
      longitude.value = place.geometry.location.lng();

      // Renew v-model value with address
      address.value = parsedData.address;

      // Send full address to parent component
      emit('updateAddressData', {
        address: parsedData.address,
        apartment: parsedData.apartment,
        city: parsedData.city,
        zip_code: parsedData.zip_code,
        lat: latitude.value,
        lng: longitude.value,
      });
    };

    const initializeAutocomplete = () => {
      try {
        const inputId = `google-address-input-${props.uniqueId}`;
        const input = document.getElementById(inputId) as HTMLInputElement;
        
        if (!input) {
          console.error('Input element not found:', inputId);
          return;
        }
        
        if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
          console.error('Google Maps Places API is not loaded');
          return;
        }

        // Try to use modern PlaceAutocompleteElement first
        if (google.maps.places.PlaceAutocompleteElement) {
          // console.log('Using modern PlaceAutocompleteElement');
          // For now, fallback to Autocomplete but with better error handling
        }

        const options = {
          types: ['address'],
          componentRestrictions: { country: 'lt' },
        };

        const autocomplete = new google.maps.places.Autocomplete(input, options);
        
        // Add error handling
        autocomplete.addListener('place_changed', () => {
          try {
            const place = autocomplete.getPlace();
            console.log('Place selected:', place);
            
            if (place.geometry) {
              parseAddressComponents(place);
              emit('addressSelected', true);
              isAddressSelected.value = true;
              emit('updateValidationMessage', { state: true, message: '' });
            } else {
              console.warn('Place has no geometry:', place);
              emit('updateValidationMessage', { state: false, message: 'invalid_address_error' });
            }
          } catch (error) {
            console.error('Error in place_changed event:', error);
            emit('updateValidationMessage', { state: false, message: 'invalid_address_error' });
          }
        });
        
        // console.log('Autocomplete initialized successfully');
        
      } catch (error) {
        console.error('Error initializing autocomplete:', error);
        // Fallback: allow manual input
        emit('updateValidationMessage', { state: true, message: '' });
      }
    };

    const checkAndInitializeAutocomplete = () => {
      try {
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
          console.log('Google Maps API loaded, initializing autocomplete...');
          initializeAutocomplete();
        } else {
          console.log('Google Maps API not ready, retrying in 500ms...');
          setTimeout(checkAndInitializeAutocomplete, 500);
        }
      } catch (error) {
        console.error('Error checking Google Maps API:', error);
        // Fallback: allow manual input after 1 second
        setTimeout(() => {
          console.log('Fallback: allowing manual input');
          emit('updateValidationMessage', { state: true, message: '' });
        }, 1000);
      }
    };

    const handleManualInput = () => {
      // Allow manual input if Google Maps fails
      if (address.value && address.value.length > 5) {
        console.log('Manual address input detected:', address.value);
        emit('updateValidationMessage', { state: true, message: '' });
        emit('addressSelected', true);
        isAddressSelected.value = true;
      }
    };

    onMounted(() => {
      checkAndInitializeAutocomplete();
    });

    return {
      address,
      latitude,
      longitude,
      isAddressSelected,
      handleManualInput,
    };
  },
});
</script>
