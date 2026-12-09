import { IForm } from '../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data() {
    return {
      form: <IForm>{
        inputs: <IInput[]>[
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
                required: { message: 'please_enter_valid_email' },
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
                required: { message: 'please_enter_valid_password' },
              },
            },
          },
        ],
      },
      rememberMe: 0,
    };
  },
};
