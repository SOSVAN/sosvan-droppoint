const data = {
  form: {
    inputs: [
      {
        key: 'weight',
        name: 'weight',
        title: 'shipment_weight',
        subtitle: 'enter_shipment_weight',
        placeholder: 'enter_weight_kg',
        dataType: 'number',
        type: 'weight',
        icon: '/icons/small-icons/weight-small.svg',
        validation: '',
        value: ''
      },
      {
        key: 'worth',
        name: 'worth',
        title: 'shipment_worth',
        subtitle: 'enter_shipment_worth',
        placeholder: 'enter_worth_euro',
        dataType: 'number',
        type: 'worth',
        icon: '/icons/small-icons/euro-small.svg',
        validation: '',
        value: ''
      },
      {
        key: 'description',
        name: 'description',
        title: 'shipment_description',
        subtitle: 'enter_shipment_description',
        placeholder: 'enter_description',
        dataType: 'text',
        type: 'description',
        icon: '',
        validation: '',
        value: ''
      }
    ]
  }
}

export default data
