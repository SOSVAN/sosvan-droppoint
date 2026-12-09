import { IForm } from '../../../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data() {
    return {
      addressInputs: <IForm>{
        inputs: <IInput[]>[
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
            key: 'apartment',
            name: 'apartment',
            dataType: InputDataTypes.TEXT,
            placeholder: 'enter_apartment',
            value: null,
            disabled: false,
            validation: {
              state: true,
              message: null,
              rules: {},
            },
          },
          <IInput>{
            key: 'city',
            name: 'city',
            dataType: InputDataTypes.TEXT,
            placeholder: 'city',
            value: null,
            disabled: false,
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
            dataType: InputDataTypes.TEXT,
            placeholder: 'zip_code',
            value: null,
            disabled: false,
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
