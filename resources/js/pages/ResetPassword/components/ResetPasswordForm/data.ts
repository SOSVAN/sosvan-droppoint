import { IForm } from '../../../../interfaces/IForm.interface';
import { IInput } from '../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data(user_type) {
    if (user_type === 'sender')
      return {
        form: <IForm>{
          inputs: <IInput[]>[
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
        showModal: false,
      };
    if (user_type === 'driver')
      return {
        form: <IForm>{
          inputs: <IInput[]>[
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
        showModal: false,
      };
  },
};
