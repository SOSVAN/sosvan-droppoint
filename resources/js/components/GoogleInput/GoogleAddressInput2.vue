<template>
  <div class="form-input">
    <p v-if="translation">{{ translation }}</p>
    <input
      type="text"
      :id="`google-address-input-${uniqueId}`"
      v-model="address"
      :placeholder="placeholder"
      v-bind:style="[!msg.state ? 'border: 1px solid #C4262D' : '']"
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
  name: 'GooleAddressInput2',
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
    addressValue: {
      type: String,
      default: '',
    },
    latitudeValue: {
      type: String,
      default: '',
    },
    longitudevalue: {
      type: String,
      default: '',
    },
    cityValue: {
      type: String,
      default: '',
    },
  },
  emits: ['updateAddressData', 'inputValidation'],
  setup(props, { emit }) {
    const address = ref(props.addressValue);
    const latitude = ref(props.latitudeValue);
    const longitude = ref(props.longitudevalue);
    const city = ref(props.cityValue);

    //Watching input is empty
    watch(address, (newValue) => {
      if (newValue === '') {
        emit('inputValidation', false);
      } else {
        emit('inputValidation', true);
      }
    });

    const parseAddressComponents = (place) => {
      let parsedData = { address: '', city: '', zip_code: '' };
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

      // Created full address with street, street nummber and apartment nummber.
      parsedData.address = `${route} ${streetNumber}${subpremise ? '-' + subpremise : ''}`;
      if (address.value !== parsedData.address || city.value !== parsedData.city) {
        latitude.value = place.geometry.location.lat();
        longitude.value = place.geometry.location.lng();
        city.value = parsedData.city;

        // Renew v-model value with address
        address.value = parsedData.address;

        // Send full address to parent component
        emit('updateAddressData', {
          address: parsedData.address,
          city: parsedData.city,
          zip_code: parsedData.zip_code,
          lat: latitude.value,
          lng: longitude.value,
        });
      }
    };

    onMounted(() => {
      const inputId = `google-address-input-${props.uniqueId}`;
      const input = document.getElementById(inputId);
      const options = {
        types: ['address'],
        componentRestrictions: { country: 'lt' },
      };

      const autocomplete = new google.maps.places.Autocomplete(input, options);

      autocomplete.addListener('place_changed', () => {
        const place = autocomplete.getPlace();
        if (place.address_components) {
          parseAddressComponents(place);
        }
      });
    });

    return {
      address,
      latitude,
      longitude,
    };
  },
});
</script>
