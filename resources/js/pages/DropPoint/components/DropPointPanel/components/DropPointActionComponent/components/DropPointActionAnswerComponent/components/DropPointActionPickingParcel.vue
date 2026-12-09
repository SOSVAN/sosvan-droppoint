<template>
  <div class="drop-point-action-answer-drivers-parcels-container">
    <div v-if="driversParcels.length === 0" class="drop-point-action-answer-drivers-parcel">
      <p>{{ $t('no_deliveries') }}</p>
    </div>
    <div v-else-if="driversParcels.length > 0" class="drop-point-action-answer-drivers-parcel">
      <div
        v-for="(parcel, index) in driversParcels"
        :key="index"
        class="drop-point-action-answer-drivers-parcel-looped"
      >
        <CheckBoxComponent
          :isChecked="isParcelChecked(parcel)"
          :id="index.toString()"
          :name="parcel"
          @onClick="() => updateSelectedParcels(parcel)"
          class="grey-Checkbox-component"
        />
        <img :src="parcelImage" />
        <label :for="index.toString()">{{ parcel }}</label>
      </div>
    </div>
    <ButtonComponent
      class="typeSubmitButton"
      @click="handleNext"
      :isLoading="isButtonLoading"
      :disabled="isButtonLoading"
    >
      <template #btnContent>
        <p>{{ $t(buttonText) }}</p>
      </template>
    </ButtonComponent>
  </div>
</template>

<script lang="ts">
import ButtonComponent from '../../../../../../../../../components/button/ButtonComponent.vue';
import CheckBoxComponent from '../../../../../../../../../components/checkBox/CheckBoxComponent.vue';
import { computed, defineComponent, ref } from 'vue';
import './dropPointActionPickingParcel.scss';
import parcelImage from '/images/parcel.png';
import { useStore } from 'vuex';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'DropPointActionPickingParcel',
  components: {
    ButtonComponent,
    CheckBoxComponent,
  },
  props: {
    driversParcels: {
      type: Array,
    },
    currentButton: {
      type: Object,
    },
    nextButtonText: {
      type: String,
    },
  },
  emits: ['enter-another-code', 'set-answer-text', 'set-show-drivers-parcels'],
  setup(props, { emit }) {
    const store = useStore();
    const driversParcels = ref(props.driversParcels);
    const selectedParcels = ref([]);
    const { t } = useI18n();
    const isButtonLoading = computed(() => {
      return store.getters.isDroppointButtonLoading;
    });

    const updateSelectedParcels = (parcel: string) => {
      if (!selectedParcels.value.includes(parcel)) {
        selectedParcels.value.push(parcel);
      } else {
        // Remove the parcel from the array
        selectedParcels.value = selectedParcels.value.filter((p) => p !== parcel);
      }
    };

    const buttonText = computed(() => {
      if (driversParcels.value.length > 0) {
        return props.currentButton.extra.buttonText;
      } else {
        return props.nextButtonText;
      }
    });

    const isParcelChecked = (parcel) => {
      return selectedParcels.value.includes(parcel);
    };

    function parseTranslation(submittedAnswer, replacements) {
      return submittedAnswer
        .split(/(\{[^}]+\})/) // seperate texts to parts
        .map((part) => {
          //If text part is dynamic variable "{ID}"
          if (part.startsWith('{') && part.endsWith('}')) {
            const key = part.slice(1, -1);
            return replacements[key] || part;
          }

          // If text is translation key
          const trimmedPart = part.trim();
          if (trimmedPart) {
            return t(trimmedPart);
          }

          return part;
        })
        .join(' ');
    }

    const handleNext = async () => {
      if (driversParcels.value.length > 0) {
        if (selectedParcels.value.length > 0) {
          let data = new FormData();
          selectedParcels.value.forEach((el, index) => {
            data.append(`data[${index}][shipment_code]`, el);
          });

          await store.dispatch('updateDriverPickupShipments', { data: data, translate: t });
          const parcelIds = selectedParcels.value.join(', ');
          const replacements = { IDs: parcelIds };
          const answerTemplate = props.currentButton.extra.answer;
          const processedAnswer = parseTranslation(answerTemplate, replacements);

          emit('set-show-drivers-parcels', false);
          emit('set-answer-text', t(processedAnswer, replacements));
        } else {
          return;
        }
      } else {
        emit('enter-another-code');
      }
    };

    return {
      buttonText,
      parcelImage,
      handleNext,
      driversParcels,
      updateSelectedParcels,
      isParcelChecked,
      isButtonLoading,
    };
  },
});
</script>

<style></style>
