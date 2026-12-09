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
          {{ $t(checkbox.paragraph) }}
          <a @click="handleOpenTermsOfUseModal" v-if="checkbox.termsOfUse">{{
            $t(checkbox.termsOfUse)
          }}</a>
          {{ checkbox.privacyPolicy ? $t('or') : '' }}
          <a @click="handleOpenTermsOfUseModal" v-if="checkbox.privacyPolicy">{{
            $t(checkbox.privacyPolicy)
          }}</a>
        </p>
      </template>
    </CheckBoxComponent>
  </div>
  <TermsOfUseModal :showModal="showModal" @closeModal="handleCloseTermsOfUseModal" />
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import CheckBoxComponent from '../../../../../components/checkBox/CheckBoxComponent.vue';
import TermsOfUseModal from '../TermsOfUseModal/TermsOfUseModal.vue';
import data from './data';
import './styles.scss';

export default defineComponent({
  name: 'Agreements',
  components: {
    CheckBoxComponent,
    TermsOfUseModal,
  },
  data() {
    return {
      data,
      showModal: false,
    };
  },
  methods: {
    checkboxHandler(action: string) {
      switch (action) {
        case 'marketingAgreement':
          break;
        case 'licenseAgreement':
          break;
      }
    },
    handleOpenTermsOfUseModal() {
      this.showModal = true;
    },
    handleCloseTermsOfUseModal() {
      this.showModal = false;
    },
  },
});
</script>
