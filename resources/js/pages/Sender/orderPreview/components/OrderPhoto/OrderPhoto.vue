<template>
  <CardComponent
    class="card-order-photo"
    :id="`orderPhotos + ${arrayIndex}`"
    :cardHeight="'auto'"
    :isToggleBtn="true"
  >
    <template #cardContent>
      <div class="order-photo-buttons">
        <div class="title-wrapper">
          <p class="title">{{ $t('shipment_image') }} ({{ $t('optional') }})</p>
        </div>
        <div class="buttons-container">
          <label class="image-upload-button">
            <input
              type="file"
              @change="onFileChange($event,'gallery')"
              accept="image/png, image/jpg, image/jpeg"
              multiple
              hidden
            />
            <img src="/icons/small-icons/gallery-small.svg" alt="gallery-icon" />
            {{ $t('gallery') }}
          </label>

          <div class="image-upload-button">
            
            <label class="image-upload-button">
              <input
              type="file"
              @change="onFileChange($event, 'camera')"
              accept="image/png, image/jpg, image/jpeg"
              capture="environment"
              multiple
              hidden
            />
            <img src="/icons/small-icons/add-photo-small.svg" alt="photo-icon" />
            {{ $t('camera') }}
          </label>
          </div>
        </div>
        <span class="span">{{ $t('can_upload') }}</span>
      </div>
      <div v-if="uploadedImages.length" class="images-flex-wrapper">
        <div class="relative-wrapper" v-for="(item, index) in uploadedImages" :key="index">
          <img class="uploaded-image" :src="readImageFile(item)" />
          <button class="delete-image-button" @click="deleteUploadedImage(index)">
            <img class="btn-icon" src="/icons/cross-icon.svg" alt="close" />
          </button>
        </div>
      </div>
    </template>
  </CardComponent>
</template>

<script lang="ts">
import { defineComponent } from 'vue';
import CardComponent from '../../../../../components/card/CardComponent.vue';
import Button from '../../../../../components/button/ButtonComponent.vue';
import './styles.scss';

export default defineComponent({
  name: 'OrderInformation',
  components: { CardComponent, Button },
  setup() {},
  props: {
    arrayIndex: {
      type: Number,
    },
  },
  emits: ['update:uploadedImages'],
  data() {
    return {
      imageOnUpload: null,
      uploadedImages: [],
    };
  },
  
  methods: {
    onFileChange(event: Event, source: string) {
      const target = event.target as HTMLInputElement;
      if (target.files && target.files.length) {
        for (let i = 0; i < target.files.length; i++) {
          const image = target.files[i];
          const reader = new FileReader();
          reader.readAsDataURL(image);
          reader.onload = (event: Event) => {
            if (this.uploadedImages.length < 3) {
              // Convert File to base64 string like business sender does
              const base64String = (reader.result as string);
              this.uploadedImages.push(base64String);
            }
            this.$emit('update:uploadedImages', this.uploadedImages);
          };
        }
      }
    },
    deleteUploadedImage(index: number) {
      this.uploadedImages.splice(index, 1);
    },
    readImageFile(image: string) {
      // If it's already a base64 string, return it directly
      if (typeof image === 'string' && image.startsWith('data:image/')) {
        return image;
      }
      // Fallback for File objects (shouldn't happen now)
      return image;
    },
  },
});
</script>
