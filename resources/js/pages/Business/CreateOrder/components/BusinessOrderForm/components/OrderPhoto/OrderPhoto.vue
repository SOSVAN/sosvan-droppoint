<template>
  <div class="order-photo-card">
    <div class="card-order-photo-content">
        <div class="title-wrapper">
          <p class="title">{{ $t('shipment_photos') }}</p>
          <p class="subtitle">{{ $t('add_photos_optional') }}</p>
        </div>
        
        <div class="photo-upload-area">
          <div class="upload-zone" @click="triggerFileInput" @drop="handleDrop" @dragover="handleDragOver">
            <div v-if="uploadedImages.length === 0" class="upload-placeholder">
              <i class="fas fa-camera"></i>
              <p>{{ $t('click_to_upload_photos') }}</p>
              <p class="upload-hint">{{ $t('or_drag_and_drop') }}</p>
            </div>
            
            <div v-else class="photo-grid">
              <div 
                v-for="(image, index) in uploadedImages" 
                :key="index"
                class="photo-item"
              >
                <img :src="image" />
                <button @click.stop="removePhoto(index)" class="remove-photo">
                  <i class="fas fa-times"></i>
                </button>
              </div>
              
              <div v-if="uploadedImages.length < maxPhotos" class="add-photo-btn" @click.stop="triggerFileInput">
                <i class="fas fa-plus"></i>
                <p>{{ $t('add_more_photos') }}</p>
              </div>
            </div>
          </div>
          
          <input 
            ref="fileInput"
            type="file" 
            multiple 
            accept="image/*"
            @change="handleFileSelect"
            style="display: none"
          />
        </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const props = defineProps<{
  uploadedImages: string[]
}>()

const emit = defineEmits<{
  'update:uploadedImages': [value: string[]]
  'filesSelected': [files: File[]]
  'removeFile': [index: number]
}>()

// State
const fileInput = ref<HTMLInputElement | null>(null)
const maxPhotos = 5

// Methods
const triggerFileInput = () => {
  if (fileInput.value) {
    fileInput.value.click()
  }
}

const handleFileSelect = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files) {
    handleFiles(Array.from(target.files))
  }
}

const handleDrop = (event: DragEvent) => {
  event.preventDefault()
  if (event.dataTransfer?.files) {
    handleFiles(Array.from(event.dataTransfer.files))
  }
}

const handleDragOver = (event: DragEvent) => {
  event.preventDefault()
}

const handleFiles = (files: File[]) => {
  const imageFiles = files.filter(file => file.type.startsWith('image/'))
  
  if (imageFiles.length + props.uploadedImages.length > maxPhotos) {
    return
  }

  // Emit real File objektus tėvui, kad galėtų siųsti per FormData
  emit('filesSelected', imageFiles)

  // Generuojame preview atvaizdus
  imageFiles.forEach(file => {
    const reader = new FileReader()
    reader.onload = (e) => {
      const result = e.target?.result
      if (typeof result === 'string') { // <-- čia svarbiausia
        const newImages: string[] = [...props.uploadedImages, result]
        emit('update:uploadedImages', newImages)
      }
    }
    reader.readAsDataURL(file)
  })
}

const removePhoto = (index: number | string | symbol) => {
  const imageIndex = Number(index)
  const newImages: string[] = [...props.uploadedImages]
  newImages.splice(imageIndex, 1)
  emit('update:uploadedImages', newImages)
  emit('removeFile', imageIndex)
}


</script>

<style scoped>
.card-order-photo-content {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.title-wrapper .title {
  margin: 0;
}

.photo-upload-area {
  width: 100%;
}

.upload-zone {
  border: 1px dashed #d1d5db;
  border-radius: 8px;
  padding: 0.75rem;
  background: #fafafa;
  cursor: pointer;
}

.upload-placeholder {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: #6b7280;
  min-height: 120px;
}

.photo-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.photo-item {
  position: relative;
  width: 120px;
  height: 120px;
  border-radius: 8px;
  overflow: hidden;
  background: #f3f4f6;
  flex: 0 0 auto;
}

.photo-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.remove-photo {
  position: absolute;
  top: 4px;
  right: 4px;
  width: 24px;
  height: 24px;
  border: none;
  border-radius: 9999px;
  background: rgba(0,0,0,0.55);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

.add-photo-btn {
  width: 120px;
  height: 120px;
  border: 1px dashed #d1d5db;
  border-radius: 8px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: #6b7280;
}
</style>