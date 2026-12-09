import { IForm } from '../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data() {
    return {
      form: <IForm>{
        inputs: <IInput[]>[
          <IInput>{
            key: 'senderPhone', // NOTE prop binded with store
            name: 'phone',
            title: 'sender',
            subtitle: 'tel_number',
            type: 'sender',
            icon: '/icons/small-icons/phone-small.svg',
            dataType: InputDataTypes.TEL,
            placeholder: 'Enter phone number',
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
            key: 'recipientPhone', // NOTE prop binded with store
            name: 'phone',
            title: 'recipient',
            subtitle: 'tel_number',
            type: 'receiver',
            icon: '/icons/small-icons/phone-small.svg',
            dataType: InputDataTypes.TEL,
            placeholder: 'Enter phone number',
            value: null,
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
    };
  },
};
