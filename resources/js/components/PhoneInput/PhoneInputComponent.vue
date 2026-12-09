<template>
  <div class="form-input">
    <p v-if="translation">{{ translation }}</p>
    <MazPhoneNumberInput
      v-model="phone"
      :translations="translations"
      :country-code="countryCode"
      :noFormattingAsYouType="true"
      :noExample="true"
      style="border-color: 1px solid #cacaca"
      class="phone-input-container"
      @update="handleUpdate"
    />
    <div class="error-wrapper">
      <span class="error-color font-small" v-if="!msg.state">{{ $t(msg.message) }}</span>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, PropType, ref, watch } from 'vue';
import MazPhoneNumberInput from 'maz-ui/components/MazPhoneNumberInput';
import { useI18n } from 'vue-i18n';
import './phoneInput.scss';

interface Message {
  state: Boolean;
  message: string;
}

export default defineComponent({
  name: 'PhoneInputComponent',
  components: {
    MazPhoneNumberInput,
  },
  props: {
    msg: {
      type: Object as PropType<Message>,
      default: { state: true, message: '' },
      required: false,
    },
    translation: {
      type: String,
      required: false,
    },
  },
  setup(props, { emit }) {
    const phone = ref();
    const countryCode = ref('LT');

    const { t } = useI18n();
    const translations = {
      countrySelector: {
        placeholder: t('country_selector_placeholder'),
        error: t('country_selector_error'),
        searchPlaceholder: t('country_selector_search_placeholder'),
      },
      phoneInput: {
        placeholder: t('tel_number'),
      },
    };
    const handleUpdate = (result) => {
      // save only national number in UI
      phone.value = result.nationalNumber;
      // translations.phoneInput.example = result.nationalNumber;
      //create full number with national code send to server
      const fullNumber = `+${result.countryCallingCode}${result.nationalNumber}`;
      //send full number to parent component
      emit('update:phone', fullNumber);
    };
    return {
      phone,
      countryCode,
      translations,
      t,
      handleUpdate,
    };
  },
});
</script>
