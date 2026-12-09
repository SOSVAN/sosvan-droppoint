<template>
  <div class="register-form-containers register-form-checkbox">
    <CheckBoxComponent
      v-for="(checkbox, index) in data"
      :key="index"
      @on-click="checkboxHandler(checkbox.action)"
      :state="checkbox.state"
      :id="`${checkbox.id}`"
      class="checkbox-component"
      >
      <template #checkbox-text>
        <p
          class="register-form-checkbox-text"
          v-bind:style="[index === 0 ? 'margin-bottom: 1rem' : 'margin-bottom: 0px']"
        >
          {{ checkbox.paragraph }}
          <a @click="$emit('showModal')" v-if="checkbox.termsOfUse">{{ checkbox.termsOfUse }}</a>
          <span class="span" v-if="checkbox.privacyPolicy">ir</span>
          <router-link v-if="checkbox.privacyPolicy" to="/login">{{
            checkbox.privacyPolicy
          }}</router-link>
        </p>
      </template>
    </CheckBoxComponent>
  </div>
</template>

<script lang="ts">
import CheckBoxComponent from '../../../../../components/checkBox/CheckBoxComponent.vue';
import data from './data';
import './styles.scss';

export default {
  name: 'Agreements',
  components: {
    CheckBoxComponent,
  },
  props: {
    // handleModalShow: {
    //   type: Function,
    // },
    // marketingAgreement: {
    //   type: Boolean,
    // },
  },
  data() {
    return {
      data,
      showModal: false,
    };
  },
  emits: ['showModal'],
  methods: {
    checkboxHandler(action: string) {
      switch (action) {
        case 'marketingAgreement':
          break;
        case 'licenseAgreement':
          break;
      }
    },
  },
};
</script>
