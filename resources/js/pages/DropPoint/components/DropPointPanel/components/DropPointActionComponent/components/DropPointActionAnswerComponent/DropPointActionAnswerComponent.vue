<template>
  <div class="drop-point-action-answer-container">
    <img
      v-if="!showDriversParcels"
      class="drop-point-action-answer-verified-image"
      :src="verifiedImage"
    />
    <p class="drop-point-action-answer-text">{{ $t(answerText) }}</p>
    <div class="drop-point-action-answer-buttons-container" v-if="!showDriversParcels">
      <ButtonComponent class="typeSubmitButton" @click="enterAnotherCode">
        <template #btnContent>
          <p>{{ $t(nextButtonText) }}</p>
        </template>
      </ButtonComponent>
      <ButtonComponent class="whiteButton" @click="handleCloseButton">
        <template #btnContent>
          <p>{{ $t(closeButtonText) }}</p>
        </template>
      </ButtonComponent>
    </div>
    <DropPointActionPickingParcel
      v-if="showDriversParcels"
      :currentButton="currentButton"
      :driversParcels="driversParcels"
      :nextButtonText="$t(nextButtonText)"
      @enter-another-code="enterAnotherCode"
      @set-answer-text="setAnswerText"
      @set-show-drivers-parcels="setShowDriversParcels"
    />
  </div>
</template>

<script lang="ts">
import ButtonComponent from '../../../../../../../../components/button/ButtonComponent.vue';
import DropPointActionPickingParcel from './components/DropPointActionPickingParcel.vue';
import { computed, defineComponent, ref, watch } from 'vue';
import './dropPointActionAnswerComponent.scss';
import verifiedImage from '/images/verified-image.png';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import { useStore } from 'vuex';

export default defineComponent({
  props: {
    answerText: {
      type: String,
      default: '',
    },
    driversParcels: {
      validator: (value: any): boolean => {
        return Array.isArray(value) || value === undefined;
      },
    },
    currentButton: {
      type: Object,
    },
  },
  components: {
    ButtonComponent,
    DropPointActionPickingParcel,
  },
  emits: ['enter-another-code', 'reset-active-element'],
  setup(props, { emit }) {
    const router = useRouter();
    const showDriversParcels = ref(false);
    const driversParcels = ref(undefined);
    const answerText = ref(props.answerText);
    const { t } = useI18n();

    const setShowDriversParcels = (value: boolean) => {
      showDriversParcels.value = value;
    };

    watch(
      () => props.driversParcels,
      (newValue) => {
        if (Array.isArray(newValue)) {
          setShowDriversParcels(true);
          driversParcels.value = newValue;
        } else {
          setShowDriversParcels(false);
          driversParcels.value = undefined;
        }
      },
      { immediate: true },
    );

    const nextButtonText = computed(() => {
      return 'enter_another_code';
    });

    const closeButtonText = computed(() => {
      return 'close';
    });

    const enterAnotherCode = () => {
      emit('enter-another-code');
    };

    const handleCloseButton = () => {
      emit('reset-active-element');
    };

    const setAnswerText = (value: string) => {
      answerText.value = value;
    };

    return {
      answerText,
      verifiedImage,
      nextButtonText,
      closeButtonText,
      enterAnotherCode,
      handleCloseButton,
      showDriversParcels,
      driversParcels,
      setAnswerText,
      setShowDriversParcels,
      t,
    };
  },
});
</script>
