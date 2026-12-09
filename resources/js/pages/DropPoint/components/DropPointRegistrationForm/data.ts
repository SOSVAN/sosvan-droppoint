import { IForm } from '../../../../interfaces/IForm.interface';
import { IInput } from '../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data() {
    return {
      form: <IForm>{
        inputs: <IInput[]>[
          <IInput>{
            key: 'name', // NOTE prop binded with store
            name: 'drop_point_name',
            dataType: InputDataTypes.TEXT,
            placeholder: 'name',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
              },
            },
          },
          <IInput>{
            key: 'surname', // NOTE prop binded with store
            dataType: InputDataTypes.HIDDEN,
            value: 'drop-point',
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
              },
            },
          },
          <IInput>{
            key: 'email', // NOTE prop binded with store
            name: 'email',
            dataType: InputDataTypes.TEXT,
            placeholder: 'enter_your_email',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
                email: { message: 'please_enter_valid_email' },
              },
            },
          },
          <IInput>{
            key: 'phone', // NOTE prop binded with store
            name: 'phone',
            dataType: InputDataTypes.NUMBER,
            placeholder: '',
            value: null,
            prefix: '+370',
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
                phone: { message: 'please_enter_valid_phone_number' },
              },
            },
          },
          <IInput>{
            key: 'address',
            name: 'address',
            dataType: InputDataTypes.TEXT,
            placeholder: 'address',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
              },
            },
          },
          <IInput>{
            key: 'city',
            name: 'city',
            disabled: true,
            dataType: InputDataTypes.TEXT,
            placeholder: 'city',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
              },
            },
          },
          <IInput>{
            key: 'zip_code',
            name: 'zip_code',
            disabled: true,
            dataType: InputDataTypes.NUMBER,
            placeholder: 'zip_code',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
              },
            },
          },
          <IInput>{
            key: 'password', // NOTE prop binded with store
            name: 'password',
            dataType: InputDataTypes.PASSWORD,
            placeholder: 'password',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
                password: {
                  message: 'password_must_contain_uppercase_lowercase_number_and_symbol',
                },
              },
            },
          },
          <IInput>{
            key: 'password_confirmation', // NOTE prop binded with store
            name: 'password_confirmation',
            dataType: InputDataTypes.PASSWORD,
            placeholder: 'password_confirmation',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
                confirmation_password: { message: 'passwords_do_not_match' },
              },
            },
          },
          <IInput>{
            key: 'registration_type',
            dataType: InputDataTypes.HIDDEN,
            value: 'drop_point',
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required_field' },
              },
            },
          },
        ],
      },
      marketingAgreement: false,
      licenseAndAgreement: false,
      showModal: false,
      showPrivacyPoliceModal: false,
    };
  },
};
