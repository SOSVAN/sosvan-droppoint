export default {
  data() {
    return {
      dropPointsButtons: [
        {
          classId: 'CollectionParcel',
          title: 'receiving_shipment',
          paragraph: 'shipment_recipient',
          image: '/images/parcel.png',
          inputTitleText: 'enter_shipment_code',
          submitInputBtnText: 'complete_order',
          submittedAnswer: 'shipments {ID} order_complete',
        },
        {
          classId: 'DeliveryParcel',
          title: 'handing_over_shipment',
          paragraph: 'shipments_senders',
          image: '/images/delivery-of-the-shipment.png',
          inputTitleText: 'enter_shipment_code',
          submitInputBtnText: 'accept_shipment',
          submittedAnswer: 'shipment {ID} accepted',
        },
        {
          classId: 'PickingParcel',
          title: 'shipment_pickup',
          paragraph: 'shipments_to_driver',
          image: '/images/delivery.png',
          inputTitleText: 'enter_carrier_code',
          submitInputBtnText: 'confirm_2',
          submittedAnswer: 'for_driver {ID} belonging_shipments',
          extra: {
            buttonText: 'complete',
            answer: 'shipments_1 {IDs} handover_completed',
          },
        },
        {
          classId: 'ParcelDelivery',
          title: 'shipment_delivery',
          paragraph: 'shipments_to_driver',
          image: '/images/delivery-courier.png',
          inputTitleText: 'enter_shipment_driver_code',
          submitInputBtnText: 'complete_order',
          submittedAnswer: 'shipments {ID} delivery_confirmed',
          extra: {
            answer: 'shipments_1 {IDs} delivery_confirmed',
          },
        },
      ],
    };
  },
};
