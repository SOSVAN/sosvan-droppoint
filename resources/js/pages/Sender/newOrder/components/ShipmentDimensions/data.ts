import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';
import { IForm } from '../../../../../interfaces/IForm.interface';

export default {
  data(): { form: IForm } {
    return {
      form: {
        isValid: true,
        inputs: [
          {
            key: 'shipmentLength',
            name: 'length',
            title: 'shipment_length',
            subtitle: 'enter_shipment_length',
            type: 'length',
            icon: '',
            dataType: InputDataTypes.NUMBER,
            placeholder: 'enter',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {},
            },
          },
          {
            key: 'shipmentWidth',
            name: 'width',
            title: 'shipment_width',
            subtitle: 'enter_shipment_width',
            type: 'width',
            icon: '',
            dataType: InputDataTypes.NUMBER,
            placeholder: 'enter',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {},
            },
          },
          {
            key: 'shipmentHeight',
            name: 'height',
            title: 'shipment_height',
            subtitle: 'enter_shipment_height',
            type: 'height',
            icon: '',
            dataType: InputDataTypes.NUMBER,
            placeholder: 'enter',
            value: null,
            validation: {
              state: true,
              message: null,
              rules: {},
            },
          },
        ],
      },
    };
  },
};
