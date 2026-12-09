<template>
  <form @submit.prevent="handleFormSubmit" class="userprofile-container">
    <div class="userprofile-icon-and-title">
      <img :src="MyProfileIcon" alt="Profile Icon" />
      <span class="userprofile-page-title">{{ $t('my_profile') }}</span>
    </div>
    <div class="userprofile-user-image-container">
      <img class="userprofile-profile-photo" :src="getProfileImage" />
      <img :src="SelectProfilePhotoIcon" class="userprofile-select-profile-photo" @click="handleSelectProfileImage" />
      <input type="file" accept="image/jpeg, image/png" style="display: none" id="fileInput"
        @change="handleImageUpload" />
    </div>
    <div class="userprofile-form-container">
      <div v-if="userRole.includes('Driver')" class="userprofile-inputs driver-additional-container">
        <span class="userprofile-contact-info-title">{{ $t('driver_info') }}</span>
        <div class="driver-additional-info">
          <div>
            <InputComponent 
              name-input="bankAccountNumber" 
              data-type="text" 
              v-model:data="driverData.bank_account_number"
              translation="Sąskaita į kurią pervesti užmokestį." 
              :placeholder="'LT000000000000000000'" />
          </div>
          <div>
            <div class="drivercode">{{ $t('driver_code') }}</div>
            <div class="drivercode__code"><b>{{ driverData.driver_code }}</b></div>
            <!-- <InputComponent name-input="driverCode" data-type="text" v-model:data="driverData.driver_code"
              :disabled="true" :translation="$t('driver_code')" /> -->
          </div>
          <div>
            <InputComponent name-input="bonus" data-type="text" v-model:data="formattedBonus" :disabled="true"
              :translation="$t('accumulated_bonus')" />
          </div>
        </div>
      </div>
      <!-- Droppoint -->
      <div v-if="userRole.includes('DropPoint')" class="userprofile-inputs driver-additional-container">
        <span class="userprofile-contact-info-title">{{ $t('drop_point_information') }}</span>
        <div class="driver-additional-info">
          <div>
            <InputComponent name-input="dropPointName" data-type="text" v-model:data="name"
              :translation="$t('drop_point_name')" :disabled="true" />
          </div>
          <div>
            <InputComponent name-input="dropPointCode" data-type="text" v-model:data="dropPointData.drop_point_code"
              :translation="$t('drop_point_code')" :disabled="true" />
          </div>
        </div>
      </div>

      <!-- Pickup Preference Settings -->
      <!-- <div v-if="userRole.includes('BusinessSender')" class="pickup-preference-section">
        <span class="userprofile-contact-info-title">{{ $t('pickup_preference') }}</span>
        <div class="pickup-preference-select">
          <select 
            v-model="businessData.pickup_preference"
            class="pickup-preference-dropdown"
            @change="setPickupPreference(businessData.pickup_preference)"
          >
            <option value="drop_point">{{ $t('leave_at_drop_point') }}</option>
            <option value="office">{{ $t('pickup_from_office') }}</option>
          </select>
          <div class="select-arrow">
            <i class="fas fa-chevron-down"></i>
          </div>
        </div>
      </div> -->

      <!-- Business Sender -->
      <div v-if="userRole.includes('BusinessSender')" class="userprofile-inputs driver-additional-container">
        <span class="userprofile-contact-info-title">{{ $t('business_information') }}</span>
        <div class="business-info-grid">
          <!-- First row: Basic business info -->
          <div class="business-info-row">
            <div class="business-info-item">
              <InputComponent name-input="businessName" data-type="text" v-model:data="businessData.business_name"
                :translation="$t('business_name')" :placeholder="$t('enter_business_name')" 
                :msg="businessValidationErrors.business_name" />
            </div>
            <div class="business-info-item">
              <InputComponent name-input="businessCode" data-type="text" v-model:data="businessData.business_code"
                :translation="$t('business_code')" :placeholder="$t('enter_business_code')" 
                :msg="businessValidationErrors.business_code" />
            </div>
            <div class="business-info-item">
              <InputComponent name-input="businessPhone" data-type="text" v-model:data="businessData.business_phone"
                :translation="$t('business_phone')" :placeholder="$t('enter_business_phone')" 
                :msg="businessValidationErrors.business_phone" @input="validateBusinessPhoneInput" />
            </div>
            <div class="business-info-item">
              <InputComponent name-input="businessAddress" data-type="text" v-model:data="businessData.business_address"
                :translation="$t('business_address')" :placeholder="$t('enter_business_address')" 
                :msg="businessValidationErrors.business_address" />
            </div>
          </div>
          
          <!-- Second row: Address and tax info -->
          <div class="business-info-row">
            <div class="business-info-item">
              <InputComponent name-input="businessCity" data-type="text" v-model:data="businessData.business_city"
                :translation="$t('business_city')" :placeholder="$t('business_city_auto_filled')" 
                :msg="businessValidationErrors.business_city" />
            </div>
            <div class="business-info-item">
              <InputComponent name-input="businessZipCode" data-type="text" v-model:data="businessData.business_zip_code"
                :translation="$t('business_zip_code')" :placeholder="$t('business_zip_code_auto_filled')" 
                :msg="businessValidationErrors.business_zip_code" />
            </div>
            <div class="business-info-item">
              <InputComponent name-input="vatNumber" data-type="text" v-model:data="businessData.vat_number"
                :translation="$t('vat_number')" :placeholder="$t('enter_vat_number')" 
                :msg="businessValidationErrors.vat_number" />
            </div>
          </div>
        </div>
      </div>

      <span class="userprofile-contact-info-title">{{ $t('contact_info') }}</span>
      <div class="userprofile-inputs">
        <div v-if="isSenderDriverOrAdmin" class="userprofile-input-groups">
          <InputComponent v-for="input in form.nameInputs" :key="input.key" :name-input="input.name" :data-type="input.dataType"
            :placeholder="$t(input.placeholder)" v-model:data="input.value" :msg="input.validation"
            :translation="$t(input.name)">
          </InputComponent>
        </div>

        <div class="userprofile-input-groups">
          <InputComponent v-for="input in form.infoInputs" :key="input.key" :name-input="input.name" :data-type="input.dataType"
            :placeholder="$t(input.placeholder)" v-model:data="input.value" :msg="input.validation"
            :translation="$t(input.name)" :prefix="input.prefix">
          </InputComponent>
        </div>
        <div v-if="userRole.includes('DropPoint') && dropPointData" class="userprofile-input-groups">
          <div v-for="input in form.dropPointInputs" :key="input.name" class="drop-points-inputs">
            <InputComponent v-if="input.dataType !== InputDataTypes.HIDDEN && input.name !== 'address'"
              :name-input="input.name" :data-type="input.dataType" :placeholder="$t(input.placeholder)"
              v-model:data="input.value" :msg="input.validation" :translation="$t(input.name)"
              :disabled="input.name === 'city' || input.name === 'zip_code'">
            </InputComponent>

            <GoogleAddressInput2 v-if="input.name === 'address'" :placeholder="$t(input.placeholder)"
              :translation="$t(input.name)" v-model:addressValue="input.value"
              v-model:latitudeValue="dropPointData.coordinates.latitude"
              v-model:longitudevalue="dropPointData.coordinates.longitude" v-model:cityValue="dropPointData.city"
              :msg="input.validation" @input-validation="handleInputValidation" @updateAddressData="handleAddressData">
            </GoogleAddressInput2>
          </div>
        </div>
        <div class="work-hours-container" v-if="userRole.includes('DropPoint') && dropPointData">
          <p>{{ $t('work_hours') }}:</p>
          <WorkHoursInputComponent :initialWorkHours="dropPointData.work_hours" @updateWorkHours="updateWorkHours" />
        </div>
        <div class="drop-point-extra" v-if="userRole.includes('DropPoint') && dropPointData">
          <div class="drop-point-extra__block" data-shipment-types>
            <p>{{ $t('dp_accepted_shipments') }}:</p>
            <span class="drop-point-extra__hint">{{ $t('dp_accepted_shipments_hint') }}</span>
            <div class="shipment-type-options">
              <label
                v-for="type in shipmentTypeOptions"
                :key="type.value"
                class="shipment-type-option"
                :class="{ 'shipment-type-option--active': acceptedShipmentTypes.includes(type.value) }"
              >
                <input type="checkbox" :value="type.value" v-model="acceptedShipmentTypes" />
                <img :src="type.icon" alt="" />
                <span>{{ $t(type.label) }}</span>
              </label>
            </div>
            <span v-if="acceptedShipmentTypes.length === 0" class="drop-point-extra__error">
              {{ $t('dp_accepted_shipments_required') }}
            </span>
          </div>
          <div class="drop-point-extra__block" data-drop-point-photo>
            <p>{{ $t('dp_photo') }}:</p>
            <span class="drop-point-extra__hint">{{ $t('dp_photo_hint') }}</span>
            <div class="drop-point-photo">
              <img v-if="dropPointPhotoPreview" :src="dropPointPhotoPreview" class="drop-point-photo__preview" alt="" />
              <div v-else class="drop-point-photo__empty">{{ $t('dp_photo_empty') }}</div>
              <label class="drop-point-photo__button">
                <input type="file" accept="image/jpeg, image/png, image/webp" @change="handleDropPointPhoto" />
                {{ dropPointPhotoPreview ? $t('dp_photo_change') : $t('dp_photo_upload') }}
              </label>
            </div>
          </div>
        </div>
        <div class="userprofile-submit-container">
          <span></span>
          <div class="userprofile-button-submit">
            <ButtonComponent class="typeSubmitButton" :isLoading="isButonLoading" :disabled="isButonLoading">
              <template #btnContent @click="handleFormSubmit">{{ $t('save') }}</template>
            </ButtonComponent>
          </div>
        </div>
      </div>
    </div>
    <div class="userprofile-delete-account-container" @click="openAlertModal">
      <img :src="DeleteIcon" />
      <span>{{ $t('delete_account') }}</span>
    </div>
  </form>
  <AlertModal v-if="isAlertOpen" @close-alert-modal="closeAlertModal" type="delete" />
</template>

<script lang="ts">
import './userprofile.scss';
import { ref, computed, onMounted, watch } from 'vue';
import { useStore } from 'vuex';
import ButtonComponent from './../button/ButtonComponent.vue';
import MyProfileIcon from '/images/myprofile-icon.svg';
import DeleteIcon from '/images/delete-icon.svg';
import DefaultProfileImage from '/images/incognito.png';
import SelectProfilePhotoIcon from '/images/select-profile-photo-icon.svg';
import AlertModal from './../alert/AlertModal.vue';
import InputComponent from './../input/InputComponent.vue';
import { IInput } from '../../interfaces/IInput.interface';
import { InputDataTypes } from '../../interfaces/enums/InputDataTypes.enum';
import FormValidationService from '../../services/formValidationService';
import { useI18n } from 'vue-i18n';
import { UpdateProfilePayload } from '../../interfaces/IUpdateProfile.interface';
import DropdownComponent from '../../components/dropdown/DropdownComponent.vue';
import WorkHoursInputComponent from '../workHoursInput/WorkHoursInputComponent.vue';
import GoogleAddressInput2 from '../../components/GoogleInput/GoogleAddressInput2.vue';

export default {
  components: {
    ButtonComponent,
    AlertModal,
    InputComponent,
    DropdownComponent,
    WorkHoursInputComponent,
    GoogleAddressInput2,
  },
  setup() {
    const store = useStore();
    type DriverDataState = {
      bank_account_number: string;
      driver_code: string | null;
      bonus: number | string | null;
      [key: string]: unknown;
    };

    const createDefaultDriverData = (): DriverDataState => ({
      bank_account_number: '',
      driver_code: null,
      bonus: null,
    });

    const driverData = ref<DriverDataState>({
      ...createDefaultDriverData(),
      ...(store.state.user.driver_data ?? {}),
    });
    const currentUserId = computed<number | null>(() => {
      const rawId = store.state.user?.id;
      return typeof rawId === 'number' ? rawId : rawId != null ? Number(rawId) : null;
    });
    const { t } = useI18n();
    const name = ref(store.state.user.name);
    const surname = ref(store.state.user.surname);
    const email = ref(store.state.user.email);
    const phone = ref(store.state.user.phone.replace(/^\+/, ''));
    const isAlertOpen = ref(false);

    const normalizeImageValue = (value: unknown): string | null => {
      if (value === null || value === undefined) {
        return null;
      }

      if (typeof value === 'string') {
        const trimmed = value.trim();
        if (!trimmed) {
          return null;
        }

        if (trimmed.startsWith('data:image')) {
          return trimmed;
        }

        const unquoted = trimmed.replace(/^"+|"+$/g, '');

        if (unquoted.startsWith('http') || unquoted.startsWith('/storage/')) {
          return unquoted;
        }

        try {
          const parsed = JSON.parse(unquoted);
          return normalizeImageValue(parsed);
        } catch (error) {
          return unquoted;
        }
      }

      if (Array.isArray(value)) {
        return value.length > 0 ? normalizeImageValue(value[0]) : null;
      }

      return null;
    };

    const resolveImageFromStore = (): string | null => {
      const candidates = [
        store.state.user?.image,
        store.state.user?.business_data?.image,
        store.state.user?.dropPoint?.image,
        store.state.user?.driver_data?.image,
      ];

      for (const candidate of candidates) {
        const normalized = normalizeImageValue(candidate);
        if (normalized) {
          return normalized;
        }
      }

      return null;
    };

    const profileImage = ref<string | null>(resolveImageFromStore());
    const uploadedFile = ref<File | null>(null);

    watch(
      () => [
        store.state.user?.image,
        store.state.user?.business_data?.image,
        store.state.user?.dropPoint?.image,
        store.state.user?.driver_data?.image,
      ],
      () => {
        if (!uploadedFile.value) {
          profileImage.value = resolveImageFromStore();
        }
      },
      { deep: false },
    );
    watch(
      () => store.state.user.driver_data,
      (newDriverData) => {
        driverData.value = {
          ...createDefaultDriverData(),
          ...(newDriverData ?? {}),
        };
      },
      { deep: false },
    );
    const dropPointData = ref(store.state.user.dropPoint ? store.state.user.dropPoint : {});
    const shipmentTypeOptions = [
      { value: 'standard', label: 'dp_shipments_standard', icon: '/icons/shipment-standard.svg' },
      { value: 'non_standard', label: 'dp_shipments_non_standard', icon: '/icons/shipment-non-standard.svg' },
    ];
    const acceptedShipmentTypes = ref<string[]>(
      Array.isArray(dropPointData.value?.accepted_shipment_types) && dropPointData.value.accepted_shipment_types.length
        ? [...dropPointData.value.accepted_shipment_types]
        : ['standard'],
    );
    const dropPointPhotoFile = ref<File | null>(null);
    const dropPointPhotoPreview = ref<string | null>(dropPointData.value?.photo || null);
    const handleDropPointPhoto = (event) => {
      const file = event.target.files && event.target.files[0] ? event.target.files[0] : null;
      if (!file) {
        return;
      }
      dropPointPhotoFile.value = file;
      dropPointPhotoPreview.value = URL.createObjectURL(file);
    };
    const dropPointAddress = ref(
      dropPointData.value && dropPointData.value.address ? dropPointData.value.address : '',
    );
    const businessData = ref(store.state.user.business_data ? {
      ...store.state.user.business_data,
      pickup_preference: store.state.user.business_data.pickup_preference || 'drop_point',
    } : {
      business_name: '',
      business_code: '',
      business_phone: '',
      business_address: '',
      business_city: '',
      business_zip_code: '',
      vat_number: '',
      pickup_preference: 'drop_point',
    });

    const businessValidationErrors = ref({
      business_name: { state: true, message: '' },
      business_code: { state: true, message: '' },
      business_phone: { state: true, message: '' },
      business_address: { state: true, message: '' },
      business_city: { state: true, message: '' },
      business_zip_code: { state: true, message: '' },
      vat_number: { state: true, message: '' },
    });

    const userRole = ref(store.state.user.roles);
    const isButonLoading = computed(() => {
      return store.getters.isUserButtonLoading;
    });

    const cities = computed(() =>
      store.state.dropPoint.cities.map((city) => ({
        id: city.id,
        name: city.name,
      })),
    );

    const selectedCity = ref({ id: null, name: '' });

    const updateWorkHours = (newWorkHours) => {
      dropPointData.value.work_hours = newWorkHours;
    };

    const isAddressValid = ref(true);
    const handleInputValidation = (isValid) => {
      isAddressValid.value = isValid;
    };

    function findCityByIdOrName(idOrName) {
      return cities.value.find((city) =>
        typeof idOrName === 'number' ? city.id === idOrName : city.name === idOrName,
      );
    }

    const initFormValues = () => {
      if (dropPointData.value) {
        form.value.dropPointInputs.forEach((input) => {
          if (input.name === 'address' && dropPointData.value.address) {
            input.value = dropPointData.value.address;
          } else if (input.name === 'city' && dropPointData.value.city) {
            const cityObj = findCityByIdOrName(dropPointData.value.city);
            input.value = cityObj ? cityObj.name : '';
          } else if (input.name === 'zip_code' && dropPointData.value.zip_code) {
            input.value = dropPointData.value.zip_code;
          }
        });
      }
    };

    onMounted(async () => {
      await store.dispatch('getCities', { showAll: false });
      initFormValues();
      const savedCityId = store.state.user.dropPoint?.city;
      if (savedCityId) {
        const savedCity = findCityByIdOrName(savedCityId);
        if (savedCity) {
          selectedCity.value = savedCity;
        }
      }
    });

    const isSenderDriverOrAdmin = computed(() => {
      const rolesToCheck = ['Sender', 'Driver', 'Admin', 'BusinessSender'];
      return rolesToCheck.some((role) => userRole.value.includes(role));
    });

    const form = ref({
      nameInputs: <IInput[]>[
        <IInput>{
          key: 'name', // NOTE prop binded with store
          name: 'name',
          dataType: InputDataTypes.TEXT,
          placeholder: 'name',
          value: name,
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
        <IInput>{
          key: 'surname', // NOTE prop binded with store
          name: 'surname',
          dataType: InputDataTypes.TEXT,
          placeholder: 'surname',
          value: surname,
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
      infoInputs: <IInput[]>[
        <IInput>{
          key: 'email', // NOTE prop binded with store
          name: 'email',
          dataType: InputDataTypes.TEXT,
          placeholder: 'enter_your_email',
          value: email,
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
        <IInput>{
          key: 'phone', // NOTE prop binded with store
          name: 'phone',
          dataType: InputDataTypes.NUMBER,
          placeholder: 'phone',
          value: phone,
          prefix: '+',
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
      dropPointInputs: <IInput[]>[
        <IInput>{
          key: 'address', // NOTE prop binded with store
          name: 'address',
          dataType: InputDataTypes.TEXT,
          placeholder: 'address',
          value: dropPointAddress,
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
        <IInput>{
          key: 'city', // NOTE prop binded with store
          name: 'city',
          dataType: InputDataTypes.TEXT,
          placeholder: 'city',
          value: '',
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
        <IInput>{
          key: 'zip_code', // NOTE prop binded with store
          name: 'zip_code',
          dataType: InputDataTypes.NUMBER,
          placeholder: 'zip_code',
          value: '',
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

    const formattedBonus = computed(() => {
      return driverData.value.bonus != null ? `${driverData.value.bonus} EUR` : '0,00 EUR';
    });

    const getProfileImage = computed(() => {
      if (!profileImage.value) {
        return DefaultProfileImage;
      }

      if (profileImage.value.startsWith('data:image')) {
        return profileImage.value;
      }

      if (profileImage.value.startsWith('http') || profileImage.value.startsWith('/storage/')) {
        return profileImage.value;
      }

      if (currentUserId.value !== null) {
        return `/storage/user/${currentUserId.value}/${profileImage.value}`;
      }

      return DefaultProfileImage;
    });

    const handleSelectProfileImage = () => {
      const inputElement = document.getElementById('fileInput');
      if (inputElement) {
        inputElement.click();
      }
    };

    const handleImageUpload = (event) => {
      const files = (event.target as HTMLInputElement).files;
      uploadedFile.value = files && files[0] ? files[0] : null;
      if (uploadedFile.value) {
        const reader = new FileReader();
        reader.onload = (e) => {
          if (e.target?.result && typeof e.target.result === 'string') {
            profileImage.value = e.target.result;
          }
        };
        reader.readAsDataURL(uploadedFile.value);
      }
    };

    const handleAddressData = (addressData) => {
      form.value.dropPointInputs.forEach((input) => {
        if (input.name === 'address') {
          input.value = addressData.address;
        } else if (input.name === 'city') {
          input.value = addressData.city;
        } else if (input.name === 'zip_code') {
          input.value = addressData.zip_code;
        }
      });

      if (addressData.lat && addressData.lng) {
        dropPointData.value.coordinates = {
          latitude: addressData.lat.toString(),
          longitude: addressData.lng.toString(),
        };
      }

      addressData.address = dropPointAddress;
    };

    const handleFormSubmit = () => {
      const isValidNameInputs = FormValidationService.validate(form.value.nameInputs);
      const isValidInfoInputs = FormValidationService.validate(form.value.infoInputs);
      let isValidDropPointInputs = true;
      let isADropPointddressValid = true;
      let isValidBusinessData = true;

      if (userRole.value.includes('DropPoint')) {
        isValidDropPointInputs = FormValidationService.validate(form.value.dropPointInputs);

        const addressInput = form.value.dropPointInputs.find((input) => input.name === 'address');
        if (!isAddressValid.value) {
          if (addressInput) {
            addressInput.validation.state = false;
            addressInput.validation.message = 'required_field';
          }
          isADropPointddressValid = false;
        } else {
          if (addressInput) {
            addressInput.validation.state = true;
            addressInput.validation.message = null;
          }
        }
      }

      if (userRole.value.includes('BusinessSender')) {
        isValidBusinessData = validateBusinessData();
      }

      if (
        isValidNameInputs &&
        isValidInfoInputs &&
        isValidDropPointInputs &&
        isADropPointddressValid &&
        isValidBusinessData
      ) {
        const phoneValueForDispatch = phone.value.startsWith('+') ? phone.value : `+${phone.value}`;

        let payload: UpdateProfilePayload = {
          id: store.state.user.id,
          name: name.value,
          surname: surname.value,
          email: email.value,
          phone: phoneValueForDispatch,
          image: uploadedFile.value !== null ? uploadedFile.value : store.state.user.image,
          imageString:
            uploadedFile.value !== null ? uploadedFile.value.name : normalizeImageValue(store.state.user.image),
        };

        const formData = new FormData();
        formData.append('name', payload.name || '');
        formData.append('surname', payload.surname || '');
        formData.append('email', payload.email || '');
        formData.append('phone', payload.phone || '');

        if (uploadedFile.value) {
          formData.append('image', uploadedFile.value);
        }

        const getDropPointInputValue = (key: string) => {
          const input = form.value.dropPointInputs?.find((item) => item.name === key);
          if (!input) {
            return '';
          }

          const inputValue = input.value;

          if (inputValue === null || inputValue === undefined) {
            return '';
          }

          if (typeof inputValue === 'object') {
            if ('value' in inputValue) {
              return inputValue.value ?? '';
            }

            if ('name' in inputValue) {
              return inputValue.name ?? '';
            }
          }

          return inputValue;
        };

        if (userRole.value.includes('DropPoint')) {
          let coordinates = dropPointData.value?.coordinates ?? null;
          if (typeof coordinates === 'string') {
            try {
              coordinates = JSON.parse(coordinates);
            } catch (error) {
              coordinates = null;
            }
          }

          let workHours = dropPointData.value?.work_hours ?? null;
          if (typeof workHours === 'string') {
            try {
              workHours = JSON.parse(workHours);
            } catch (error) {
              workHours = null;
            }
          }

          payload = {
            ...payload,
            dropPoint: {
              address: dropPointAddress.value || '',
              city: getDropPointInputValue('city') || '',
              work_hours: workHours,
              zip_code: getDropPointInputValue('zip_code') || '',
              coordinates,
              accepted_shipment_types: [...acceptedShipmentTypes.value],
              photo: dropPointPhotoPreview.value,
            },
          };

          acceptedShipmentTypes.value.forEach((type) => {
            formData.append('dropPoint[accepted_shipment_types][]', type);
          });

          if (dropPointPhotoFile.value) {
            formData.append('drop_point_photo', dropPointPhotoFile.value);
          }

          formData.append('dropPoint[address]', payload.dropPoint.address ?? '');
          formData.append('dropPoint[city]', payload.dropPoint.city ?? '');
          formData.append('dropPoint[zip_code]', payload.dropPoint.zip_code ?? '');

          if (payload.dropPoint.coordinates && typeof payload.dropPoint.coordinates === 'object') {
            const coordinatesData = payload.dropPoint.coordinates as Record<string, any>;
            const latitude = coordinatesData.latitude ?? coordinatesData.lat;
            const longitude = coordinatesData.longitude ?? coordinatesData.lng;

            if (latitude !== undefined && latitude !== null) {
              formData.append('dropPoint[coordinates][latitude]', String(latitude));
            }

            if (longitude !== undefined && longitude !== null) {
              formData.append('dropPoint[coordinates][longitude]', String(longitude));
            }
          }

          if (payload.dropPoint.work_hours && typeof payload.dropPoint.work_hours === 'object') {
            Object.entries(payload.dropPoint.work_hours).forEach(([day, value]) => {
              if (value === null || value === undefined) {
                return;
              }

              if (typeof value === 'string') {
                formData.append(`dropPoint[work_hours][${day}]`, value);
              } else if (typeof value === 'object') {
                const hoursValue = value as Record<string, any>;
                if ('from' in hoursValue && hoursValue.from !== undefined && hoursValue.from !== null) {
                  formData.append(`dropPoint[work_hours][${day}][from]`, String(hoursValue.from));
                }
                if ('to' in hoursValue && hoursValue.to !== undefined && hoursValue.to !== null) {
                  formData.append(`dropPoint[work_hours][${day}][to]`, String(hoursValue.to));
                }
                if ('closed' in hoursValue && hoursValue.closed !== undefined && hoursValue.closed !== null) {
                  formData.append(
                    `dropPoint[work_hours][${day}][closed]`,
                    hoursValue.closed ? '1' : '0',
                  );
                }
              }
            });
          }
        }

        if (userRole.value.includes('BusinessSender')) {
          payload = {
            ...payload,
            business_data: {
              business_name: businessData.value?.business_name || '',
              business_code: businessData.value?.business_code || '',
              business_phone: businessData.value?.business_phone || '',
              business_address: businessData.value?.business_address || '',
              business_city: businessData.value?.business_city || '',
              business_zip_code: businessData.value?.business_zip_code || '',
              vat_number: businessData.value?.vat_number || '',
              pickup_preference: businessData.value?.pickup_preference || 'drop_point',
            },
          };

          Object.entries(payload.business_data).forEach(([key, value]) => {
            if (value !== undefined && value !== null) {
              formData.append(`business_data[${key}]`, String(value));
            }
          });
        }

        if (userRole.value.includes('Driver')) {
          payload = {
            ...payload,
            driver_data: {
              bank_account_number: driverData.value?.bank_account_number || '',
            },
          } as UpdateProfilePayload;

          if (payload.driver_data.bank_account_number !== undefined && payload.driver_data.bank_account_number !== null) {
            formData.append(
              'driver_data[bank_account_number]',
              String(payload.driver_data.bank_account_number),
            );
          }
        }

        if (currentUserId.value === null) {
          console.warn('Cannot submit profile update: user id is not available.');
          return;
        }

        store.dispatch('updateUser', {
          payload: formData,
          translate: t,
          userId: currentUserId.value,
        });
      }
    };

    const openAlertModal = () => {
      isAlertOpen.value = true;
    };

    const closeAlertModal = () => {
      isAlertOpen.value = false;
    };

    const validateBusinessPhoneInput = (event: Event) => {
      const target = event.target as HTMLInputElement;
      const value = target.value;
      // Remove any characters that are not numbers or +
      const cleanedValue = value.replace(/[^0-9+]/g, '');
      // Limit to 20 characters
      const limitedValue = cleanedValue.substring(0, 20);
      
      if (value !== limitedValue) {
        businessData.value.business_phone = limitedValue;
        // Trigger reactivity update
        target.value = limitedValue;
      }
    };


    const validateBusinessData = () => {
      let isValid = true;
      
      // Reset all errors
      Object.keys(businessValidationErrors.value).forEach(key => {
        businessValidationErrors.value[key as keyof typeof businessValidationErrors.value] = { state: true, message: '' };
      });

      // Business name validation
      if (!businessData.value.business_name) {
        businessValidationErrors.value.business_name = { state: false, message: 'business_name_required' };
        isValid = false;
      }

      // Business code validation
      if (!businessData.value.business_code) {
        businessValidationErrors.value.business_code = { state: false, message: 'business_code_required' };
        isValid = false;
      }

      // Business phone validation
      if (!businessData.value.business_phone) {
        businessValidationErrors.value.business_phone = { state: false, message: 'business_phone_required' };
        isValid = false;
      } else if (!/^[0-9+]+$/.test(businessData.value.business_phone)) {
        businessValidationErrors.value.business_phone = { state: false, message: 'phone_invalid_characters' };
        isValid = false;
      } else if (businessData.value.business_phone.length > 20) {
        businessValidationErrors.value.business_phone = { state: false, message: 'phone_too_long' };
        isValid = false;
      }

      // Business address validation
      if (!businessData.value.business_address) {
        businessValidationErrors.value.business_address = { state: false, message: 'business_address_required' };
        isValid = false;
      }

      // Business city validation
      if (!businessData.value.business_city) {
        businessValidationErrors.value.business_city = { state: false, message: 'business_city_required' };
        isValid = false;
      }

      // Business zip code validation
      if (!businessData.value.business_zip_code) {
        businessValidationErrors.value.business_zip_code = { state: false, message: 'business_zip_code_required' };
        isValid = false;
      }

          return isValid;
  };

  const setPickupPreference = (preference: 'office' | 'drop_point') => {
    businessData.value.pickup_preference = preference;
  };

  return {
      form,
      MyProfileIcon,
      SelectProfilePhotoIcon,
      DeleteIcon,
      handleSelectProfileImage,
      handleFormSubmit,
      openAlertModal,
      closeAlertModal,
      isAlertOpen,
      profileImage,
      handleImageUpload,
      getProfileImage,
      driverData,
      formattedBonus,
      userRole,
      t,
      dropPointData,
      businessData,
      businessValidationErrors,
      setPickupPreference,
      name,
      isSenderDriverOrAdmin,
      cities,
      selectedCity,
      InputDataTypes,
      updateWorkHours,
      shipmentTypeOptions,
      acceptedShipmentTypes,
      dropPointPhotoPreview,
      handleDropPointPhoto,
      handleAddressData,
      handleInputValidation,
      validateBusinessPhoneInput,
      validateBusinessData,
      isButonLoading,
    };
  },
};
</script>

<style lang="scss">
.drivercode {
  font-size: 18px;

  &__code {
    margin-top: 10px;
    font-size: 14px;
  }
}

.business-info-grid {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  margin-top: 1rem;
}

.business-info-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1rem;
  
  @media (max-width: 768px) {
    grid-template-columns: 1fr;
    gap: 0.75rem;
  }
  
  @media (min-width: 1200px) {
    grid-template-columns: repeat(4, 1fr);
  }
}

.business-info-item {
  display: flex;
  flex-direction: column;
  min-width: 0; // Prevents grid items from overflowing
}

// Responsive adjustments
@media (max-width: 480px) {
  .business-info-grid {
    gap: 1rem;
  }
  
  .business-info-row {
    gap: 0.5rem;
  }
}

// Pickup preference styles
.pickup-preference-section {
  margin: 1.5rem 0;
}

.pickup-preference-select {
  position: relative;
  margin-top: 0.75rem;
  max-width: 300px;
}

.pickup-preference-dropdown {
  width: 100%;
  padding: 0.75rem 2.5rem 0.75rem 1rem;
  border: 1px solid #ced4da;
  border-radius: 4px;
  background: white;
  color: #495057;
  font-size: 0.95rem;
  font-weight: 400;
  cursor: pointer;
  appearance: none;
  transition: all 0.2s ease;
  
  &:focus {
    outline: none;
    border-color: #adb5bd;
  }
  
  &:hover {
    border-color: #adb5bd;
  }
  
  option {
    padding: 0.5rem;
    color: #495057;
  }
}

.select-arrow {
  position: absolute;
  right: 0.75rem;
  top: 50%;
  transform: translateY(-50%);
  pointer-events: none;
  color: #6c757d;
  font-size: 0.875rem;
  transition: transform 0.2s ease;
}

.pickup-preference-dropdown:focus + .select-arrow {
  transform: translateY(-50%) rotate(180deg);
}
</style>