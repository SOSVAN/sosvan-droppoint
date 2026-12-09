<template>
  <div class="main-page-wrapper">
    <OrderCreationSteps :step="0" />
    <div class="data-list" v-for="(item, index) in senderOrderData" :key="item">
      <div class="delete-shipment-button-wrapper" v-if="senderOrderData.length > 0 && index !== 0">
        <div class="border-divider"></div>
        <ButtonComponent v-on:click="handleOpenDeleteShipmentModal(index)" :btnTitle="$t('remove')"
          :btnWidth="'7.188rem'" :btnHeight="'1.75rem'" :isIcon="true"
          :iconSrc="'/icons/small-icons/trashcan-small.svg'" />
      </div>
      <div class="flex-wrapper">
        <ShipmentInformation ref="shipmentInformation" :arrayIndex="index" :deliveryType="item.delivery_type" v-model:pickupCityId="item.pickup_city_id"
          v-model:pickupCityName="item.pickup_city_name" v-model:deliveryCityId="item.delivery_city_id"
          v-model:deliveryCityName="item.delivery_city_name" v-model:pickupDroppointId="item.pickup_id"
          v-model:pickupDroppointName="item.pickup_name" v-model:dropOffDroppointId="item.drop_off_id"
          v-model:dropOffDroppointName="item.drop_off_name" v-model:dropOffAddress="item.drop_off_address"
          v-model:dropOffApartment="item.drop_off_apartment"
          v-model:dropOffAddressCity="item.delivery_city_name" v-model:dropOffZipCode="item.drop_off_zip_code"
          v-model:droppointType="item.droppoint_type" @update:droppointType="updateDroppointType" 
          @clearShipmentData="clearShipmentData" />
        <ContactInformation ref="contactInformation" :arrayIndex="index" v-model:senderPhone="item.sender_phone"
          :recipientPhone="item.recipient_phone" @update:senderPhone="updateSenderPhone"
          @update:recipientPhone="updateRecipientPhone" />
      </div>
      <div class="flex-wrapper">
        <ShipmentDimensions 
          ref="shipmentDimensions"
          v-if="item.droppoint_type !== 'udrop'"
          :array-index="index"
          v-model:shipmentLength="item.length"
          v-model:shipmentWidth="item.width"
          v-model:shipmentHeight="item.height"
          @update:shipmentLength="updateShipmentLength"
          @update:shipmentWidth="updateShipmentWidth"
          @update:shipmentHeight="updateShipmentHeight"
        />
        <PackageInfo ref="packageInformation" :arrayIndex="index" v-model:shipmentWeight="item.order_weight"
          v-if="item.droppoint_type === 'udrop'"
          v-model:shipmentWorth="item.item_price" v-model:shipmentDescription="item.order_description"
          v-model:udropSize="item.udrop_size"
          :isShipmentFragile="item.fragile === 1" :isUdropSelected="item.droppoint_type === 'udrop'"
          @update:shipmentWeight="updateShipmentWeight"
          @update:shipmentWorth="updateShipmentWorth"
          @update:shipmentDescription="updateShipmentDescription"
          @update:isShipmentFragile="updateShipmentFragile"
          @update:udropSize="updateUdropSize"
          @updatePrice="updatePrice" />
        <ShipmentType ref="shipmentType" :arrayIndex="index" v-model:shipmentType="item.order_type" />

      </div>
      <div class="flex-wrapper">
        <PackageInfo ref="packageInformation" :arrayIndex="index" v-model:shipmentWeight="item.order_weight"
          v-if="item.droppoint_type !== 'udrop'"
          v-model:shipmentWorth="item.item_price" v-model:shipmentDescription="item.order_description"
          v-model:udropSize="item.udrop_size"
          :isShipmentFragile="item.fragile === 1" :isUdropSelected="item.droppoint_type === 'udrop'"
          @update:shipmentWeight="updateShipmentWeight"
          @update:shipmentWorth="updateShipmentWorth"
          @update:shipmentDescription="updateShipmentDescription"
          @update:isShipmentFragile="updateShipmentFragile"
          @update:udropSize="updateUdropSize"
          @updatePrice="updatePrice" />
          <div class="shipment-type-card"></div>
      </div>
    </div>
    <div class="bottom-container">
      <div class="border-divider"></div>
      <div class="additional-shipment-button">
        <ButtonComponent v-on:click="handleAdditionalShipment" :btnTitle="$t('add_additional_shipment')"
          :btnWidth="'auto'" :btnHeight="'1.75rem'" :isIcon="true" :iconSrc="'/icons/plus-icon.svg'" />
      </div>
      <div class="next-button">
        <ButtonComponent 
          v-on:click="handleNextPage" 
          :btnTitle="$t('next')" 
          :btnWidth="'10.188rem'"
          :btnHeight="'2.688rem'"
        />

      </div>
    </div>
    <DeleteShipmentModal :deleteShipmentIndex="selectedShipment" :showModal="isDeleteModalOpen"
      @closeModal="handleCloseDeleteShipmentModal" />
  </div>
</template>

<script lang="ts">
import { computed, defineComponent, onUnmounted, toRaw } from 'vue';
import ContactInformation from './components/ContactInformation/ContactInformation.vue';
import ShipmentType from './components/ShipmentType/ShipmentType.vue';
import PackageInfo from './components/PackageInfo/PackageInfo.vue';
import ShipmentDimensions from './components/ShipmentDimensions/ShipmentDimensions.vue';
import ShipmentInformation from './components/ShipmentInformation/ShipmentInformation.vue';
import ButtonComponent from '../../../components/button/ButtonComponent.vue';
import OrderCreationSteps from '../../../components/OrderCreationSteps/OrderCreationSteps.vue';
import DeleteShipmentModal from './components/DeleteShipmentModal/DeleteShipmentModal.vue';
import { useState } from '../../../hooks/useState';
import { routesConst } from '../../../routes';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import './styles.scss';

export default defineComponent({
  name: 'NewOrderPage',
  components: {
    ContactInformation,
    ShipmentType,
    PackageInfo,
    ShipmentDimensions,
    ButtonComponent,
    ShipmentInformation,
    OrderCreationSteps,
    DeleteShipmentModal,
  },
  setup() {
    const [isDeleteModalOpen, setIsDeleteModalOpen] = useState(false);
    const [selectedShipment, setSelectedShipment] = useState(-1);

    const store = useStore();
    const router = useRouter();

    const isAuthorized = computed(() => {
      return !store.getters.getIsGuestUser;
    });
    const senderOrderData = computed(() => {
      return store.getters.getSenderOrderData;
    });





    const handleOpenDeleteShipmentModal = (index: number) => {
      setSelectedShipment(index);
      setIsDeleteModalOpen(true);
    };
    const handleCloseDeleteShipmentModal = () => {
      setIsDeleteModalOpen(false);
    };

    const handleAdditionalShipment = () => {
      store.dispatch('addAdditionalShipment');
    };

    return {
      senderOrderData,
      handleAdditionalShipment,
      isAuthorized,
      isDeleteModalOpen,
      handleOpenDeleteShipmentModal,
      handleCloseDeleteShipmentModal,
      selectedShipment,
    };
  },
  emits: [],
  data() {
    return {};
  },
  methods: {

    handleNextPage() {
      // Saugus $refs tikrinimas ir validacija
      let isContactInfoValid = true;
      let isPackageInfoValid = true;
      let isShipmentTypeValid = true;
      let isShipmentInfoValid = true;
      let isShipmentDimensionsValid = true;

      try {
        // Validate each contact information instance
        if (this.$refs.contactInformation && Array.isArray(this.$refs.contactInformation)) {
          this.$refs.contactInformation.forEach((contactInfo) => {
            if (contactInfo && typeof contactInfo.onFormSubmit === 'function') {
              if (!contactInfo.onFormSubmit()) {
                isContactInfoValid = false;
              }
            }
          });
        }

        // Validate each package information instance
        if (this.$refs.packageInformation && Array.isArray(this.$refs.packageInformation)) {
          this.$refs.packageInformation.forEach((packageInfo) => {
            if (packageInfo && typeof packageInfo.onFormSubmit === 'function') {
              if (!packageInfo.onFormSubmit()) {
                isPackageInfoValid = false;
              }
            }
          });
        }

        // Validate each shipment type instance
        if (this.$refs.shipmentType && Array.isArray(this.$refs.shipmentType)) {
          this.$refs.shipmentType.forEach((shipmentType) => {
            if (shipmentType && typeof shipmentType.validateIsTypeChecked === 'function') {
              if (!shipmentType.validateIsTypeChecked()) {
                isShipmentTypeValid = false;
              }
            }
          });
        }

        // Validate each shipment information instance
        if (this.$refs.shipmentInformation && Array.isArray(this.$refs.shipmentInformation)) {
          this.$refs.shipmentInformation.forEach((shipmentInfo) => {
            if (shipmentInfo && typeof shipmentInfo.validateOnFormSubmit === 'function') {
              if (!shipmentInfo.validateOnFormSubmit()) {
                isShipmentInfoValid = false;
              }
            }
          });
        }

        // Validate each shipment dimensions instance
        if (this.$refs.shipmentDimensions && Array.isArray(this.$refs.shipmentDimensions)) {
          this.$refs.shipmentDimensions.forEach((shipmentDimensions) => {
            if (shipmentDimensions && typeof shipmentDimensions.validateDimensions === 'function') {
              if (!shipmentDimensions.validateDimensions()) {
                isShipmentDimensionsValid = false;
              }
            }
          });
        }
      } catch (error) {
        console.error('Validation error:', error);
        return;
      }

      // console.log('$refs state:', {
      //   contactInformation: this.$refs.contactInformation,
      //   packageInformation: this.$refs.packageInformation,
      //   shipmentType: this.$refs.shipmentType,
      //   shipmentInformation: this.$refs.shipmentInformation
      // });
      // console.log('Validation results:', {
      //   isShipmentInfoValid,
      //   isContactInfoValid,
      //   isPackageInfoValid,
      //   isShipmentTypeValid,
      //   isShipmentDimensionsValid
      // });
      
      // Always proceed if all validations pass
      if (isContactInfoValid && isPackageInfoValid && isShipmentTypeValid && isShipmentInfoValid && isShipmentDimensionsValid) {
        if (!this.isAuthorized) {
          this.$router.push({ name: routesConst.SenderUnauthorizedOrderReviewPage });
        } else {
          this.$router.push({ name: routesConst.SenderOrderPreviewPage });
        }
      } else {
        console.log('Form validation failed - some fields are invalid');
        // Errors are already shown by individual components
        // Scroll to the first error
        this.scrollToFirstError();
      }
    },
    updateSenderPhone(data) {
      this.$store.commit('UPDATE_SENDER_PHONE', { index: data.index, value: data.value });
    },
    updateRecipientPhone(data) {
      this.$store.commit('UPDATE_RECIPIENT_PHONE', { index: data.index, value: data.value });
    },
    updateShipmentWeight(data) {
      console.log(`Calculating price by weight: ${data.value}`)
      
      this.$store.commit('UPDATE_SHIPMENT_WEIGHT', {
        index: data.index,
        value: data.value
      });

      this.$store.dispatch('updateOrderPriceByWeight', {
        index: data.index,
        weight: data.value,
      })
    },
    updateShipmentLength(data) {
      this.$store.commit('UPDATE_SHIPMENT_LENGTH', { index: data.index, value: data.value });
    },
    updateShipmentWidth(data) {
      this.$store.commit('UPDATE_SHIPMENT_WIDTH', { index: data.index, value: data.value });
    },
    updateShipmentHeight(data) {
      this.$store.commit('UPDATE_SHIPMENT_HEIGHT', { index: data.index, value: data.value });
    },
    updateShipmentWorth(data) {
      this.$store.commit('UPDATE_SHIPMENT_WORTH', { index: data.index, value: data.value });
    },
    updateShipmentDescription(data) {
      this.$store.commit('UPDATE_SHIPMENT_DESCRIPTION', { index: data.index, value: data.value });
    },
    updateShipmentFragile(data) {
      this.$store.commit('UPDATE_SHIPMENT_FRAGILE', { index: data.index, value: data.value });
    },
    updateDroppointType(data) {
      this.$store.commit('UPDATE_DROPPOINT_TYPE', { index: data.index, value: data.value });
      
      // Clear shipment weight and price when droppoint type changes
      this.$store.commit('UPDATE_SHIPMENT_WEIGHT', { index: data.index, value: '' });
      this.$store.commit('UPDATE_PRICE', { index: data.index, value: '' });
    },
    updateUdropSize(data) {
      console.log('NewOrder updateUdropSize called with data:', data);
      this.$store.commit('UPDATE_UDROP_SIZE', { index: data.index, value: data.value });
    },
    updatePrice(data) {
      console.log('NewOrder updatePrice called with data:', data);
      // Update the price field (pervežimo kaina)
      this.$store.commit('UPDATE_PRICE', { index: data.index, value: data.price });
    },
    clearShipmentData(data) {
      console.log('NewOrder clearShipmentData called with data:', data);
      // Clear shipment weight and price when delivery type changes
      this.$store.commit('UPDATE_SHIPMENT_WEIGHT', { index: data.index, value: '' });
      this.$store.commit('UPDATE_PRICE', { index: data.index, value: '' });
    },
    scrollToFirstError() {
      // Wait for DOM to update with error messages
      this.$nextTick(() => {
        // Try multiple approaches to find error elements
        let targetElement = null;
        
        // 1. Look for input with red border (error state)
        const errorInput = document.querySelector('input[style*="border: 1px solid #C4262D"]');
        if (errorInput) {
          targetElement = errorInput.closest('.form-input') || errorInput;
        }
        
        // 2. Look for .error-wrapper elements
        
        
        // 3. Look for .error-color elements
        if (!targetElement) {
          const errorColor = document.querySelector('.error-color');
          if (errorColor) {
            targetElement = errorColor.closest('.form-input') || errorColor;
          }
        }
        
        // 4. Look for .validation-error elements
        if (!targetElement) {
          const validationError = document.querySelector('.validation-error');
          if (validationError) {
            targetElement = validationError.closest('.form-input') || validationError;
          }
        }
        
        // 5. Look for any element with error in class name
        if (!targetElement) {
          const anyError = document.querySelector('[class*="error"]');
          if (anyError) {
            targetElement = anyError.closest('.form-input') || anyError;
          }
        }
        
        if (targetElement) {
          // Scroll to the error element with smooth behavior
          targetElement.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'center',
            inline: 'nearest'
          });
        } else {
          // If no specific error element found, scroll to the first form section
          const firstFormSection = document.querySelector('.data-list');
          if (firstFormSection) {
            firstFormSection.scrollIntoView({ 
              behavior: 'smooth', 
              block: 'start',
              inline: 'nearest'
            });
          }
        }
      });
    },
  },
});
</script>
