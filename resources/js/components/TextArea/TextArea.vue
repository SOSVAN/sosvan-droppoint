<template>
  <div class="text-area-wrapper">
    <p>{{ translation }}</p>
    <textarea
      ref="textarea"
      :placeholder="placeholder"
      :value = "data"
      cols="35"
      rows="1"
      @input="$emit('update:data', handleInputValue($event))"
      v-bind:style="[!msg.state ? 'border: 1px solid #C4262D' : '']"
    ></textarea>
    <div class="teaxtare-error-wrapper">
      <span class="error-color font-small" v-if="!msg.state">{{ msg.message ? t(msg.message) : t('field_required') }}</span>
    </div>
  </div>
</template>

<script lang="ts">
import './styles.scss';
import { defineComponent } from 'vue';
import type { PropType } from 'vue';
import { useI18n } from 'vue-i18n';

interface Message {
  state: Boolean;
  message: String;
}

export default defineComponent({
  name: 'TextAreaComponent',
  props: {
    data: [String, Number],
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
    },
    msg: {
      type: Object as PropType<Message>,
      default: { state: true, message: '' },
      required: false,
    },
  },
  emits: ['update:data', 'togglePassword'],
  setup() {
    const { t } = useI18n();
    return { t };
  },
  data() {
    return {};
  },
  methods: {
    resizeOnTextHeight() {
      const element = this.$refs['textarea'];
      element.style.height = '1.125rem';
      element.style.height = element.scrollHeight + 'px';
    },
    handleInputValue(event: Event) {
      this.resizeOnTextHeight();
      return (event.target as HTMLInputElement).value;
    },
  },
});
</script>

<style scoped></style>
