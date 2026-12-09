<template>
  <div class="drop-point-action-container">
    <div class="drop-point-action-header">
      <img :src="boxIcon" />
      <h3>{{ $t(headerTitle) }}</h3>
    </div>
    <div class="drop-point-action">
      <DropPointActionInputComponent v-if="!isSubmitted" :btnText="buttonText" :inputTitleText="inputTitleText"
        @set-code="setCode" :isParcelDelivery="isParcelDelivery" :activeElement="activeElement" />
      <DropPointActionAnswerComponent v-else :answerText="$t(answerText)" @enter-another-code="resetComponent"
        :driversParcels="driversParcels" :currentButton="currentButton" @reset-active-element="resetActiveElement" />
    </div>
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, ref, watch, nextTick, onMounted } from 'vue';
import { useStore } from 'vuex';
import './dropPointActionComponent.scss';
import DropPointActionInputComponent from './components/DropPointActionInputComponent/DropPointActionInputComponent.vue';
import DropPointActionAnswerComponent from './components/DropPointActionAnswerComponent/DropPointActionAnswerComponent.vue';
import boxIcon from '/images/fluent-box-icon.png';
import data from '../../data';
import { useI18n } from 'vue-i18n';

export default defineComponent({
  name: 'DropPointActionComponent',
  components: { DropPointActionInputComponent, DropPointActionAnswerComponent },
  emits: ['set-active-element'],
  props: {
    activeElement: {
      type: String,
      required: true,
    },
  },
  setup(props, { emit }) {
    const store = useStore();
    const isSubmitted = ref(false);
    const enteredCode = ref(null);
    const { t } = useI18n();

    //When button was clicked, scroll to the botoom on first load
    onMounted(() => {
      scrollToBottom();
    });

    watch(enteredCode, (newValue) => {
      console.log('Entered Code updated:', newValue);  // Log whenever enteredCode updates
    });

    //When route has changed (another button clicked), scroll to bottom
    watch(
      () => props.activeElement,
      () => {
        nextTick(() => {
          scrollToBottom();
          resetComponent();
        });
      },
    );

    const scrollToBottom = () => {
      window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
    };

    //Selected drop point info
    const currentButton = computed(() => {
      const id = activeElement.value;
      return data.data().dropPointsButtons.find((d) => d.classId === id);
    });

    // Using the common logic to derive the properties
    const activeElement = computed(() => props.activeElement);
    const headerTitle = computed(() => currentButton.value.title);
    const buttonText = computed(() => currentButton.value.submitInputBtnText);
    const inputTitleText = computed(() => currentButton.value.inputTitleText);

    const answerText = computed(() => {
      console.log(enteredCode.value);
      if (
        Array.isArray(enteredCode.value) &&
        enteredCode.value.length > 1 &&
        activeElement.value === 'ParcelDelivery'
      ) {
        const IDs = enteredCode.value.join(', ');
        return parseTranslation(currentButton.value.extra.answer, { IDs });
      }
      return parseTranslation(currentButton.value.submittedAnswer, { ID: enteredCode.value });
    });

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
    const driversParcels = computed(() => {
      //Returning drivers pickup shipments
      if (activeElement.value === 'PickingParcel' && enteredCode.value) {
        return store.state.dropPoint.driver_pickup_shipments;
      } else {
        return undefined;
      }
    });
    const isParcelDelivery = computed(() => {
      return activeElement.value === 'ParcelDelivery';
    });

    const setCode = async (code: string | Array<string> | null) => {
      console.log(code);
      try {
        switch (activeElement.value) {
          case 'CollectionParcel':
            const payload = { recipient_code: code };
            const response = await store.dispatch('completePickup', { payload, translate: t });

            // Ensure the response has the correct property
            console.log(response);
            console.log(response.data);
            console.log(response.data.shipping_code);  // Check if it's the expected value

            enteredCode.value = response.data.shipping_code;  // Assign the correct value
            console.log(enteredCode.value);  // Verify assignment

            await store.dispatch('getStats');
            break;
          case 'DeliveryParcel':
            enteredCode.value = code;
            const senderCode = { shipment_code: code };
            await store.dispatch('receiveSenderOrder', { payload: senderCode, translate: t });
            await store.dispatch('getStats');
            break;
          case 'PickingParcel':
            enteredCode.value = code;
            const driverCode = { driver_code: code };
            await store.dispatch('getDriverPickupShipments', { payload: driverCode, translate: t });
            await store.dispatch('getStats');
            break;
          case 'ParcelDelivery':
            enteredCode.value = code;
            const deliverCode = { deliver_shipments_codes: code };
            await store.dispatch('deliverShipments', { payload: deliverCode, translate: t });
            await store.dispatch('getStats');
            break;
        }
        // Set isSubmitted to true only after successful dispatch
        isSubmitted.value = true;
      } catch (error) {

      }
    };

    const resetComponent = () => {
      console.log(`Reset`)
      enteredCode.value = null;
      isSubmitted.value = false;
    };

    const resetActiveElement = () => {
      emit('set-active-element', null);
    };

    return {
      boxIcon,
      isSubmitted,
      headerTitle,
      buttonText,
      inputTitleText,
      answerText,
      setCode,
      resetComponent,
      driversParcels,
      currentButton,
      isParcelDelivery,
      resetActiveElement,
      activeElement,
      t,
    };
  },
});
</script>
