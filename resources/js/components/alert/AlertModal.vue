<template>
  <teleport to="body">
    <div class="alert-modal">
      <div class="alert-modal-bg" @click="closeAlertModal"></div>
      <div class="alert-modal-container">
        <img class="close-icon" :src="XIcon" @click="closeAlertModal" />
        <img class="alert-image" :src="alertImage" />
        <span class="alert-title">{{ alertText }}</span>
        <div class="alert-buttons">
          <button class="alert-cancel-button" @click="closeAlertModal">
            {{ $t('cancel') }}
          </button>
          <ButtonComponent
            class="typeSubmitButton"
            @click="handleSubmit"
            :isLoading="isButonLoading"
            :disabled="isButonLoading"
          >
            <template #btnContent>{{ $t('remove') }}</template>
          </ButtonComponent>
        </div>
      </div>
    </div>
  </teleport>
</template>

<script>
import './alertmodal.scss';
import XIcon from '/images/x-icon.svg';
import DeleteImage from '/images/delete-image.png';
import ButtonComponent from './../button/ButtonComponent.vue';
import { computed } from 'vue';
import { useStore } from 'vuex';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';

export default {
  props: {
    type: {
      type: String,
      required: true,
    },
  },
  components: { ButtonComponent },
  setup(props, context) {
    const store = useStore();
    const { t } = useI18n();
    const router = useRouter();

    const closeAlertModal = () => {
      context.emit('close-alert-modal');
    };
    const isButonLoading = computed(() => {
      return store.getters.isUserButtonLoading;
    });

    const alertText = computed(() => {
      switch (props.type) {
        case 'delete':
          return t('delete_your_account');
        default:
          return 'No type provided';
      }
    });
    const alertImage = computed(() => {
      switch (props.type) {
        case 'delete':
          return DeleteImage;
        default:
          return null;
      }
    });
    const handleSubmit = async () => {
      switch (props.type) {
        case 'delete':
          await store.dispatch('deleteUser', t);
          await store.dispatch('logout');
          // Page will refresh automatically due to clearRootUser action
          break;
        default:
          return null;
      }
    };

    return { closeAlertModal, XIcon, alertImage, alertText, handleSubmit, isButonLoading };
  },
};
</script>
