<template>
  <CardComponent
    class="contact-information-card"
    :id="`contactInfo + ${arrayIndex}`"
    :cardHeight="367"
    :isToggleBtn="true"
  >
    <template #cardContent>
      <div class="card-contact-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('contact_info') }}</p>
        </div>
        <div class="input-wrapper" v-for="(item, index) in formData.form.inputs" :key="index">
          <div class="data-title-wrapper">
            <p class="data-title">{{ $t(item.title) }}</p>
          </div>
          <div class="data-subtitle-wrapper">
            <p class="data-subtitle">{{ $t(item.subtitle) }}</p>
          </div>
          <div class="input-component-wrapper">
            <InputComponent
              :name-input="item.name"
              :data-type="item.dataType"
              v-model:data="item.value"
              @input="handleInputChange(item.key, $event)"
              :msg="item.validation"
              :iconSrc="item.icon"
              :isIconLeft="true"
              @click="setInputType(item.type)"
            />
            <span class="phone-prefix">+</span>
          </div>
        </div>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import { defineComponent, ref, watchEffect } from 'vue';
import FormValidationService from '../../../../../services/formValidationService';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import InputComponent from '../../../../../components/input/InputComponent.vue';
import { useState } from '../../../../../hooks/useState';
import data from './data';
import './styles.scss';
export default defineComponent({
  name: 'ContactInformation',
  components: {
    CardComponent,
    InputComponent,
  },
  props: {
    senderPhone: {
      type: String,
    },
    recipientPhone: {
      type: String,
    },
    arrayIndex: {
      type: Number,
    },
  },
  setup(props) {
    const [inputType, setInputType] = useState(undefined);

    const formData = ref(data.data());

    watchEffect(() => {
      formData.value.form.inputs.forEach((input) => {
        if (input.key === 'senderPhone') {
          input.value = props.senderPhone;
          // Clear validation error when value is provided
          if (props.senderPhone && props.senderPhone.length > 0) {
            input.validation.state = true;
            input.validation.message = null;
          }
        } else if (input.key === 'recipientPhone') {
          input.value = props.recipientPhone;
          // Clear validation error when value is provided
          if (props.recipientPhone && props.recipientPhone.length > 0) {
            input.validation.state = true;
            input.validation.message = null;
          }
        }
      });
    });

    return { inputType, setInputType, formData };
  },
  data() {
    return data.data();
  },
  emits: ['update:senderPhone', 'update:recipientPhone'],

  methods: {
    handleInput(event) {
      const inputKey = event.target.getAttribute('name-input');
      let value = event.target.value;

      if (value.startsWith('+')) {
        value = value.substring(1);
      }

      this.$emit('update:' + inputKey, { index: this.arrayIndex, value });
    },
    onFormSubmit() {
      const isValid = FormValidationService.validate(this.formData.form.inputs);
      return isValid;
    },
    handleInputChange(key: string, event: Event) {
      const target = event.target as HTMLInputElement;
      const value = target.value;
      
      if (key === 'senderPhone') {
        this.$emit('update:senderPhone', {
          index: this.arrayIndex,
          value: value,
        });
      } else if (key === 'recipientPhone') {
        this.$emit('update:recipientPhone', {
          index: this.arrayIndex,
          value: value,
        });
      }
    },
  },
});
</script>
