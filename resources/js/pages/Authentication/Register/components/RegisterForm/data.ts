import { IForm } from '../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data(user_type) {
      if (user_type === 'sender') return {
      form: <IForm>{
        inputs: <IInput[]>[
          <IInput>{
            key: 'name', // NOTE prop binded with store
            name: 'name',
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
            name: 'surname',
            dataType: InputDataTypes.TEXT,
            placeholder: 'surname',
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
            dataType: InputDataTypes.TEXT,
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
        ],
      },
      marketingAgreement: false,
      licenseAndAgreement: false,
      showModal: false,
    };
      if (user_type === 'driver') return {
          form: <IForm>{
              inputs: <IInput[]>[
                  <IInput>{
                      key: 'name', // NOTE prop binded with store
                      name: 'name',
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
                      name: 'surname',
                      dataType: InputDataTypes.TEXT,
                      placeholder: 'surname',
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
                      dataType: InputDataTypes.TEXT,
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
                      key: 'personal_code', // NOTE prop binded with store
                      name: 'personal_code',
                      dataType: InputDataTypes.TEXT,
                      placeholder: 'personal_code',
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
                      key: 'driver_license_number', // NOTE prop binded with store
                      name: 'driver_license_number',
                      dataType: InputDataTypes.TEXT,
                      placeholder: 'driver_license_number',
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
                      key: 'car_number', // NOTE prop binded with store
                      name: 'car_number',
                      dataType: InputDataTypes.TEXT,
                      placeholder: 'car_number',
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
              ],
          },
          marketingAgreement: false,
          licenseAndAgreement: false,
          showModal: false,
      };
  },
};
