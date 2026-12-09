import { IForm } from '../../../../../interfaces/IForm.interface';
import { IInput } from '../../../../../interfaces/IInput.interface';
import { InputDataTypes } from '../../../../../interfaces/enums/InputDataTypes.enum';

export default {
  data() {
    return {
      form: <IForm>{
        inputs: <IInput[]>[
          <IInput>{
            key: 'shipmentWeight', // NOTE prop binded with store
            name: 'weight',
            title: 'shipment_weight',
            subtitle: 'enter_shipment_weight',
            type: 'weight',
            icon: '',
            dataType: InputDataTypes.NUMBER,
            placeholder: 'enter',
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
            key: 'shipmentWorth', // NOTE prop binded with store
            name: 'price',
            title: 'shipment_value',
            subtitle: 'enter_shipment_value',
            type: 'worth',
            icon: '',
            dataType: InputDataTypes.NUMBER,
            placeholder: 'enter',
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
            key: 'shipmentDescription', // NOTE prop binded with store
            name: '',
            title: 'shipment_contents',
            subtitle: 'describe_shipment_content',
            type: 'description',
            icon: '',
            dataType: InputDataTypes.TEXT,
            placeholder: 'enter',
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
