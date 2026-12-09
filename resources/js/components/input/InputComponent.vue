<template>
  <div class="form-input">
    <p v-if="translation">{{ translation }}</p>
    <slot name="inputContent"></slot>
    <div v-if="fieldName !== 'password' && fieldName !== 'password_confirmation'">
      <div v-if="prefix && fieldName === 'phone'">
        <span class="input-prefix">{{ prefix }}</span>
      </div>
      <input
        :class="inputClass"
        :disabled="disabled"
        :type="dataType"
        :id="fieldName"
        :placeholder="placeholder"
        :value="data"
        @input="handleInputValue($event)"
        v-bind:style="[
          isIconLeft && 'text-indent: 40px',
          !msg.state ? 'border: 1px solid #C4262D' : '',
        ]"
      />
      <div
        v-if="iconSrc"
        class="input-icon-wrapper"
        v-bind:style="[isIconRight ? 'right: 8px' : 'left: 12px']"
      >
        <img :src="iconSrc" alt="input-icon" />
      </div>
      <i v-if="isInputAdded" class="fa-solid fa-trash" @click="removeInput"></i>
    </div>
    <div
      class="form-input-password-container"
      v-if="fieldName === 'password' || fieldName === 'password_confirmation'"
    >
      <input
        :type="dataType"
        :id="fieldName"
        :placeholder="placeholder"
        :value="data"
        @input="handleInputValue($event)"
        v-bind:style="[!msg.state ? 'border: 1px solid #C4262D' : '']"
      />
      <button type="button" @click="toggle(fieldName)">
        <img
          :src="
            dataType === 'password'
              ? '/icons/small-icons/eye-closed.svg'
              : '/icons/small-icons/eye-open.svg'
          "
          alt="eye-icon"
          style="width: 20px; height: 20px;"
        />
      </button>
    </div>
    <div class="error-wrapper">
      <span class="error-color font-small" v-if="!msg.state">{{ t(msg.message) }}</span>
    </div>
  </div>
</template>

<script lang="ts">
import './input.scss';
import { defineComponent } from 'vue';
import type { PropType } from 'vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { getMaxInputNumberLength } from '../../services/inputService';

interface Message {
  state: Boolean;
  message: string;
}

export default defineComponent({
  name: 'inputComponent',
  props: {
    data: [String, Number],
    name: {
      type: String,
    },
    nameInput: {
      type: String,
    },
    placeholder: {
      type: String,
    },
    dataType: {
      type: String,
    },
    translation: {
      type: String,
      required: false,
    },
    iconSrc: {
      type: String,
    },
    isIconLeft: {
      type: Boolean,
    },
    isIconRight: {
      type: Boolean,
    },
    msg: {
      type: Object as PropType<Message>,
      default: { state: true, message: '' },
      required: false,
    },
    isAdded: {
      type: Boolean,
      required: false,
    },
    index: {
      type: Number,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
    prefix: {
      type: String,
      default: '',
    },
  },
  emits: ['update:data', 'togglePassword', 'remove-input'],
  setup(props, { emit }) {
    const { t } = useI18n();

    // Use 'name' prop if available, otherwise fall back to 'nameInput'
    const fieldName = computed(() => props.name || props.nameInput);

    const isInputAdded = computed(() => {
      return props.isAdded;
    });

    const removeInput = () => {
      if (isInputAdded) {
        emit('remove-input', props.index);
      }
    };

    const inputClass = computed(() => {
      if (
        fieldName.value === 'phone' ||
        fieldName.value === 'zip_code' ||
        fieldName.value === 'price' ||
        fieldName.value === 'weight'
      ) {
        return 'input-no-arrows';
      } else {
        return undefined;
      }
    });

    return { isInputAdded, removeInput, t, inputClass, fieldName };
  },
  methods: {
    toggle(name: string) {
      this.$emit('togglePassword', name);
    },
    handleInputValue(event: Event) {
      const currentFieldName = this.name || this.nameInput;
      const maxNumberLength = getMaxInputNumberLength(currentFieldName);
      const inputElement = event.target as HTMLInputElement;
      let inputValue = inputElement.value;

      const inputElementLength = inputValue.length;
      if (currentFieldName === 'zip_code') {
        inputValue = inputValue.replace(/[^\d]/g, '');
        if (inputElementLength > maxNumberLength) {
          inputValue = inputValue.slice(0, maxNumberLength);
        }
      } else if (currentFieldName === 'recipient_code') {
        inputValue = inputValue.toUpperCase().replace(/[^0-9R]/g, '');
        if (inputValue.startsWith('R')) {
          inputValue = 'R' + inputValue.slice(1).replace(/\D/g, '').slice(0, 8);
        } else {
          inputValue = inputValue.replace(/\D/g, '').slice(0, maxNumberLength);
        }
      } else if (currentFieldName === 'weight') {
        // For weight: only allow numbers, min 1, max 9999
        inputValue = inputValue.replace(/[^\d]/g, '');
        const numValue = parseFloat(inputValue);
        if (inputValue && (numValue < 1 || numValue > 9999)) {
          // Don't update if out of range
          return;
        }
        if (inputElementLength > 4) { // Max 4 digits (9999)
          inputValue = inputValue.slice(0, 4);
        }
      }
      inputElement.value = inputValue;
      this.$emit('update:data', inputValue);
    },
  },
});
</script>

<style scoped></style>
