<template>
  <ModalComponent
    v-if="showBonusModal"
    @close="$emit('closeModal')"
    :modalWidth="'59.5rem'"
    :modalHeight="'auto'"
    :modalTitleWihoutBorder="true"
  >
    <template v-slot:header>
      <h3>{{ $t('instructions_for_becoming_new_driver') }}</h3>
    </template>
    <template v-slot:body>
      <div class="register-terms-of-contract-modal-content-wrapper">
        <div class="terms-of-contract-modal-content modal-body">
            <p>
                <b>{{ $t('if_want_become_driver') }}:</b> 
            </p>
          
          <p>
            1. {{ $t('must_log_out_of_your_account') }}.
          </p>
          <p>
            2. {{ $t('after_successful_registration') }}.   
          </p>
          <p>
            3. {{ $t('after_successful_registration_reserve_parcels') }}.  
          </p><br>
          <p>
            <b>{{ $t('if_you_have_questions') }}:</b> 
          </p>
          <p>
            {{ $t('email') }}: hello@sosvan.com
          </p>
          <p>
            {{ $t('tel_nr') }}: +37069432000
          </p>
        </div>
      </div>
    </template>
  </ModalComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import { useStore } from 'vuex';
import ModalComponent from '../../../../../components/modal/Modal.vue';


export default defineComponent({
  name: 'BonusModal',
  components: {
    ModalComponent,
  },
  props: {
    showBonusModal: {
      type: Boolean,
    },
  },
  emits: ['closeModal'],
  setup() {
    const store = useStore();
    return {
      store,
    };
  },
});
</script>
