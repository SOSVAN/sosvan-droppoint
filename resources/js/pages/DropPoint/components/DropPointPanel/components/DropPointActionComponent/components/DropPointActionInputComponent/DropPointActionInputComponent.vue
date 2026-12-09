<template>
  <div class="drop-point-action-input-container">
    <div class="drop-point-action-input-group">
      <p>{{ $t(inputTitleText) }}:</p>
      <div class="drop-point-action-inputs">
        <InputComponent v-for="(input, index) in inputData.inputs" :key="index" :msg="input.validation"
          :translation="input.name" v-model:data="input.value" :data-type="input.dataType" :name-input="input.name"
          :isAdded="input.isAdded" :index="index" @remove-input="removeInput(index)" />
      </div>
      <DropPointActionInputAddParcel v-if="isParcelDelivery" @add-input="addInput" />
    </div>
    <ButtonComponent class="typeSubmitButton" @click="submitCode" :isLoading="isButtonLoading"
      :disabled="isButtonLoading">
      <template #btnContent>
        <p>{{ $t(buttonText) }}</p>
      </template>
    </ButtonComponent>
  </div>
</template>

<script lang="ts">
import InputComponent from '../../../../../../../../components/input/InputComponent.vue';
import ButtonComponent from '../../../../../../../../components/button/ButtonComponent.vue';
import DropPointActionInputAddParcel from './components/DropPointActionInputAddParcel.vue';
import { defineComponent, computed, ref, watch, nextTick } from 'vue';
import './dropPointActionInputComponent.scss';
import { InputDataTypes } from '../../../../../../../../interfaces/enums/InputDataTypes.enum';
import { IInput } from '../../../../../../../../interfaces/IInput.interface';
import FormValidationService from '../../../../../../../../services/formValidationService';
import { useStore } from 'vuex';

export default defineComponent({
  name: 'DropPointActionInputComponent',
  components: { InputComponent, ButtonComponent, DropPointActionInputAddParcel },
  props: {
    inputTitleText: {
      type: String,
    },
    btnText: {
      type: String,
    },
    isParcelDelivery: {
      type: Boolean,
    },
    activeElement: {
      type: String,
      required: true,
    },
  },
  emits: ['set-code'],
  setup(props, { emit }) {
    const store = useStore();
    const isButtonLoading = computed(() => {
      return store.getters.isDroppointButtonLoading;
    });
    //Function to deep copy an object
    const deepCopy = (obj: Object) => JSON.parse(JSON.stringify(obj));

    console.log(props.activeElement);

    const initialInput = <IInput>{
      key: 'code',
      name: props.activeElement === 'CollectionParcel' ? 'recipient_code' : '',
      dataType: InputDataTypes.TEXT,
      placeholder: '',
      value: '',
      validation: {
        state: true,
        message: null,
        rules: {
          required: { message: 'required_field' },
        },
      },
    };

    const inputData = ref({
      inputs: [<IInput>deepCopy(initialInput)],
    });

    // (props.activeElement == 'DeliveryParcel' || props.activeElement == 'CollectionParcel' ? 'SC' : '')

    const buttonText = computed(() => {
      return props.btnText;
    });
    const inputTitleText = computed(() => {
      return props.inputTitleText;
    });
    const isParcelDelivery = computed(() => {
      return props.isParcelDelivery;
    });

    initialInput.value = '';
    inputData.value = {
      inputs: [<IInput>deepCopy(initialInput)],
    };

    //When activeElement has changed - resetting input fields
    watch(
      () => props.activeElement,
      () => {
        nextTick(() => {
          console.log(props.activeElement);

          initialInput.name = props.activeElement === 'CollectionParcel' ? 'recipient_code' : '';
          initialInput.value = '';

          inputData.value = {
            inputs: [<IInput>deepCopy(initialInput)],
          };
        });
      },
    );

    const submitCode = () => {
      const isValid = FormValidationService.validate(inputData.value.inputs);

      if (isValid) {
        const enteredCodes = inputData.value.inputs.map((input) => input.value);

        const payload =
          enteredCodes.length === 1 && props.activeElement !== 'ParcelDelivery'
            ? enteredCodes[0]
            : enteredCodes;

        emit('set-code', payload);
      }
    };

    const addInput = () => {
      const newInput = <IInput>deepCopy(initialInput);
      newInput.isAdded = true;
      inputData.value.inputs.push(newInput);
    };

    const removeInput = (index: number) => {
      inputData.value.inputs.splice(index, 1);
    };

    return {
      buttonText,
      inputTitleText,
      inputData,
      submitCode,
      isParcelDelivery,
      addInput,
      removeInput,
      isButtonLoading,
    };
  },
});
</script>
