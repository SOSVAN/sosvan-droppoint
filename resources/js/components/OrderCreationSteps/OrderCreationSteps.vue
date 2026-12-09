<template>
  <div class="steps-container">
    <div class="step-wrapper" v-for="(item, index) in steps" :key="index">
      <div
        class="dashed-steps-border"
        v-if="index !== 0"
        v-bind:style="[index === step ? 'opacity: 1' : 'opacity: 0.3']"
      ></div>
      <div class="number-circle" v-bind:style="[index === step ? 'opacity: 1' : 'opacity: 0.3']">
        {{ item.value }}
      </div>
      <span class="step-name" v-bind:style="[index === step ? 'opacity: 1' : 'opacity: 0.3']">{{
        $t(item.name).toUpperCase()
      }}</span>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { creationSteps } from './data';
import './styles.scss';

export default defineComponent({
  name: 'OrderCreationSteps',
  components: {},
  created() {},
  props: {
    step: {
      type: Number,
    },
  },
  data() {
    return {
      steps: creationSteps,
    };
  },
  methods: {},
});
</script>
