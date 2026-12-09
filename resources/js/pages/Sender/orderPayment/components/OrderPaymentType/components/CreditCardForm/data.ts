import { IForm } from '../../../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data() {
    return {
      form: <IForm>{
        inputs: <IInput[]>[
          <IInput>{
            key: 'name_lastname', // NOTE prop binded with store
            name: '',
            title: 'name_surname',
            type: 'name_lastname',
            dataType: InputDataTypes.TEXT,
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required field' },
              },
            },
          },
          <IInput>{
            key: 'card_number', // NOTE prop binded with store
            name: '',
            title: 'card_number',
            type: 'card_number',
            dataType: InputDataTypes.TEXT,
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required field' },
              },
            },
          },
          <IInput>{
            key: 'date_of_expiry', // NOTE prop binded with store
            name: '',
            title: 'date_of_expiry',
            type: 'date_of_expiry',
            dataType: InputDataTypes.TEXT,
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required field' },
              },
            },
          },
          <IInput>{
            key: 'cvc', // NOTE prop binded with store
            name: '',
            title: 'CVC',
            type: 'cvc',
            dataType: InputDataTypes.TEXT,
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {
                required: { message: 'required field' },
              },
            },
          },
        ],
      },
    };
  },
};
