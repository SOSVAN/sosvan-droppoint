import { routesConst } from '../../routes';
export default {
  data() {
    return {
      cards: [
        {
          title: 'sender',
          image: '/images/parcel.png',
          type: 'sender',
        },
        {
          title: 'driver',
          image: '/images/delivery.png',
          type: 'driver',
        },
      ],
    };
  },
};
