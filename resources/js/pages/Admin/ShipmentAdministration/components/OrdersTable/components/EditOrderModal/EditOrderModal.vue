<template>
  <Modal v-if="isModalOpen" @close="$emit('closeModal')" :headerWithBorder="!successResponse ? true : false"
    :modalTitle="$t('edit_info').toUpperCase()" :modalWidth="'26.688rem'" :modalHeight="'auto'">
    <template v-slot:body>
      <div class="edit-order-modal-body">
        <div v-if="!successResponse" class="edit-order-modal-main-content">
          <div class="edit-order-dropdown-wrapper">
            <p>{{ $t('order_status') }}:</p>
            <Dropdown :data="statuses" :activeItem="selectedOrder.status" :useTranslations="true"
              @selectedValue="handleStatusSelection" />
          </div>
          <div class="edit-order-dropdown-wrapper">
            <p>{{ $t('shipping_from') }}:</p>
            <Dropdown :data="cities" :activeItem="selectedOrder.pickup_city.name"
              @selectedValue="handlePickupCitySelection" />
            <Dropdown class="dropdown-margin" :data="pickupDroppoints" :activeItem="selectedOrder.pickup.address"
              @selectedValue="handlePickupDroppointSelection" />
          </div>
          <div class="edit-order-dropdown-wrapper">
            <p>{{ $t('shipping_to') }}:</p>
            <Dropdown :data="cities" :activeItem="selectedOrder.delivery_city.name"
              @selectedValue="handleDeliveryCitySelection" />
            <Dropdown v-if="selectedOrder.delivery_type.name === 'drop_point'" class="dropdown-margin"
              :data="deliveryDroppoints" :activeItem="selectedOrder.drop_off.address"
              @selectedValue="handleDeliveryDroppointSelection" />
            <div v-if="selectedOrder.delivery_type.name === 'address'" class="edit-order-address-dropdowns">
              <InputComponent v-for="input in form.addressInputs" :name-input="input.name" :data-type="input.dataType"
                :placeholder="$t(input.placeholder)" v-model:data="input.value" :msg="input.validation"
                :key="input.name" :class="'admin-order-edit-address-input'" />
            </div>
          </div>
          <!-- Modal Footer -->
          <div class="edit-order-modal-divider"></div>
          <div class="edit-order-modal-bottom-buttons">
            <Button v-for="(item, index) in bottomModalButtons" :key="index"
              v-bind:class="[index !== 1 ? 'button-back' : '']" @click="handleModalButtonsClick(item.action)"
              :btnTitle="$t(item.title)" :btnWidth="'10.938rem'" :btnHeight="'2.688rem'" />
          </div>
        </div>
        <div v-if="successResponse" class="edit-order-success-response-content">
          <img src="/icons/small-icons/note-small.svg" alt="completed-icon" />
          <p>
            {{ $t('shipment_no') }} {{ selectedOrder.shipment_code }}
            {{ $t('info_changed_successfully') }}!
          </p>
        </div>
      </div>
    </template>
  </Modal>
</template>

<script lang="ts">
import { computed, defineComponent, onMounted, ref, toRaw, watch, watchEffect } from 'vue';
import Modal from '../../../../../../../components/modal/Modal.vue';
import Dropdown from '../../../../../../../components/Dropdown2/DropdownComponent.vue';
import Button from '../../../../../../../components/button/ButtonComponent.vue';
import { Order } from '../../../../../../../store/admin/types';
import { OrderStatuses } from '../../../../../../../constants/orderStatuses';
import { useState } from '../../../../../../../hooks/useState';
import { useStore } from 'vuex';
import './styles.scss';
import { useI18n } from 'vue-i18n';
import { InputDataTypes } from '../../../../../../../interfaces/enums/InputDataTypes.enum';
import { IInput } from '../../../../../../../interfaces/IInput.interface';
import InputComponent from '../../../../../../../components/input/InputComponent.vue';
import FormValidationService from '../../../../../../../services/formValidationService';

export default defineComponent({
  name: 'PaymenAndOrderCompletionModal',
  components: { Modal, Dropdown, Button, InputComponent },
  props: {
    isModalOpen: {
      type: Boolean,
      default: false,
    },
    selectedOrder: {
      type: Object as () => Order,
    },
  },
  emits: ['closeModal'],
  setup(props, { emit }) {
    const store = useStore();
    const { t } = useI18n();
    const [status, setStatus] = useState('');
    const [pickupCity, setPickupCity] = useState({ id: -1, name: '' });
    const [deliveryCity, setDeliveryCity] = useState({ id: -1, name: '' });
    const [pickupAddress, setPickupAddress] = useState({ id: -1, name: '' });
    const [dropOffAddress, setDropOffAddress] = useState({ id: -1, name: '' });
    const [successResponse, setSuccessResponse] = useState(false);
    //if shipping to specific address
    const [street, setStreet] = useState('');
    const [houseNumber, setHouseNumber] = useState('');
    const [apartmentNumber, setApartmentNumber] = useState('');
    const cities = computed(() => {
      return store.getters.getAllCities;
    });

    const pickupDroppoints = computed(() => {
      return store.getters.getPickupDroppointsByCity;
    });
    const deliveryDroppoints = computed(() => {
      return store.getters.getDeliveryDroppointsByCity;
    });
    const bottomModalButtons = [
      { title: 'cancel', action: 'cancel' },
      { title: 'save', action: 'confirm' },
    ];

    const form = ref({
      addressInputs: <IInput[]>[
        <IInput>{
          key: 'address', // NOTE prop binded with store
          name: 'address',
          dataType: InputDataTypes.TEXT,
          placeholder: 'address',
          value: props.selectedOrder ? props.selectedOrder.drop_off || '' : '',
          validation: {
            state: true,
            message: null,
            rules: {
              required: {
                message: 'required_field',
              },
            },
          },
        },
      ],
    });

    watch(
      () => props.selectedOrder,
      (newOrder) => {
        if (newOrder && newOrder.delivery_type) {
          if (
            newOrder.delivery_type.name === 'drop_point' &&
            newOrder.drop_off &&
            newOrder.drop_off.address
          ) {
            // If delivery_type is drop_point use drop_off.address from order object 
            form.value.addressInputs[0].value = newOrder.drop_off.address;
          } else if (newOrder.delivery_type.name === 'address' && newOrder.drop_off) {
            //If delivery_type is address, use drop_off like string
            form.value.addressInputs[0].value = newOrder.drop_off;
          }
        }
      },
      { immediate: true },
    );

    const statuses = [
      { id: 1, name: OrderStatuses.PENDING },
      { id: 2, name: OrderStatuses.READY },
    ];

    const handleStatusSelection = (selectedStatus) => {
      const originalStatus = statuses.find((status) => status.id === selectedStatus.id);
      if (originalStatus) {
        setStatus(originalStatus.name);
      }
    };

    const handlePickupCitySelection = async (value: any) => {
      setPickupCity({ id: value.id, name: value.name });
      getDroppoints(value.id, 'pickup');
    };
    const handleDeliveryCitySelection = (value: any) => {
      setDeliveryCity({ id: value.id, name: value.name });
      getDroppoints(value.id, 'drop_off');
    };
    const handlePickupDroppointSelection = (value: any) => {
      setPickupAddress({ id: value.id, name: value.name });
    };
    const handleDeliveryDroppointSelection = (value: any) => {
      setDropOffAddress({ id: value.id, name: value.name });
    };
    // shipping to address
    const handleStreetSelection = (value: any) => {
      setStreet(value);
    };
    const handleHouseNumberSelection = (value: any) => {
      setHouseNumber(value);
    };
    const handleApartmentNumberSelection = (value: any) => {
      setApartmentNumber(value);
    };
    const getDroppoints = async (city_id: number, type: string) => {
      if (type === 'pickup') {
        await store.dispatch('fetchDroppointsByCity', {
          cityId: city_id,
          type: 'pickup',
        });
      }
      if (type === 'drop_off') {
        await store.dispatch('fetchDroppointsByCity', {
          cityId: city_id,
          type: 'drop_off',
        });
      }
    };

    const updateOrder = async () => {
      let isValidDropOffInputs = true;
      if (props.selectedOrder.delivery_type.name === 'address') {
        isValidDropOffInputs = FormValidationService.validate(form.value.addressInputs);
      }
      if (!isValidDropOffInputs) {
        return;
      }

      let updateData = {
        delivery_type_id: props.selectedOrder.delivery_type.id,
        status: status.value,
        pickup_city_id: pickupCity.value.id,
        delivery_city_id: deliveryCity.value.id,
        pickup_id: pickupAddress.value.id,
        drop_off_address: form.value.addressInputs[0].value,
        drop_off_id: dropOffAddress.value.id,
      };

      await store.dispatch('updateOrder', {
        order_id: props.selectedOrder.id,
        data: updateData,
        translate: t,
      });
      await store.dispatch('setUpdateOrderUI', {
        id: props.selectedOrder.id,
        status: status.value,
        pickupCity: pickupCity.value.name,
        deliveryCity: deliveryCity.value.name,
        pickupAddress: pickupAddress.value.name,
        dropOffAddress: dropOffAddress.value.name,
      });
      setSuccessResponse(true);
    };
    const handleModalButtonsClick = (action: string) => {
      switch (action) {
        case 'cancel':
          emit('closeModal');
          break;
        case 'confirm':
          updateOrder();
          break;
      }
    };
    onMounted(async () => {
      await store.dispatch('getCities', { showAll: false });
    });
    watchEffect(() => [
      setStatus(props.selectedOrder?.status),
      setPickupCity({
        id: props.selectedOrder?.pickup_city.id,
        name: props.selectedOrder?.pickup_city.name,
      }),
      setDeliveryCity({
        id: props.selectedOrder?.delivery_city.id,
        name: props.selectedOrder?.delivery_city.name,
      }),
      setPickupAddress({
        id: props.selectedOrder?.pickup.id,
        name: props.selectedOrder?.pickup.address,
      }),
    ]);
    watchEffect(() => {
      if (props.selectedOrder && props.selectedOrder.drop_off) {
        setDropOffAddress({
          id: props.selectedOrder.drop_off.id,
          name: props.selectedOrder.drop_off.address,
        });
      }
    });
    watchEffect(() => {
      if (props.selectedOrder?.pickup_city.id === undefined) {
        return;
      }
      getDroppoints(props.selectedOrder?.pickup_city.id, 'pickup');
    });
    watchEffect(() => {
      if (props.selectedOrder?.delivery_city.id === undefined) {
        return;
      }
      getDroppoints(props.selectedOrder?.delivery_city.id, 'drop_off');
    });
    watch(
      () => props.isModalOpen,
      () => {
        if (!props.isModalOpen) {
          setSuccessResponse(false);
        }
      },
    );
    return {
      store,
      cities,
      bottomModalButtons,
      handleStatusSelection,
      handlePickupCitySelection,
      handlePickupDroppointSelection,
      handleDeliveryCitySelection,
      handleDeliveryDroppointSelection,
      handleStreetSelection,
      handleHouseNumberSelection,
      handleApartmentNumberSelection,
      handleModalButtonsClick,
      statuses,
      pickupDroppoints,
      deliveryDroppoints,
      successResponse,
      houseNumber,
      form,
    };
  },
});
</script>
