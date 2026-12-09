import axios from 'axios'
import { apiEndpoint } from '../constants/api'

const imageFileToBase64 = (file: File): Promise<string> => {
  return new Promise((resolve) => {
    const reader = new FileReader()

    reader.onload = () => {
      const originalExtension = file.name.split('.').pop()?.toLowerCase() || 'jpeg'
      const result = reader.result as string

      resolve(result.replace('data:image/jpeg;base64,', `data:image/${originalExtension};base64,`))
    }

    reader.readAsDataURL(file)
  })
}

const buildShipmentsPayload = async (orderData: any[]) => {
  return Promise.all(orderData.map(async (shipment) => ({
    pickup_preference: shipment.pickup_preference,
    pickup_type: shipment.pickup_preference,
    delivery_type: shipment.delivery_type === 'udrop' ? 'drop_point' : shipment.delivery_type,
    pickup_city_id: shipment.pickup_preference === 'drop_point' && shipment.pickup_city_id !== -1 ? shipment.pickup_city_id : null,
    pickup_city_name: shipment.pickup_preference === 'drop_point' ? shipment.pickup_city_name : '',
    delivery_city_id: shipment.delivery_type !== 'address' && shipment.delivery_city_id !== -1 ? shipment.delivery_city_id : null,
    delivery_city_name: shipment.delivery_city_name || '',
    pickup_id: shipment.pickup_preference === 'drop_point' && shipment.pickup_id !== -1 ? shipment.pickup_id : null,
    pickup_name: shipment.pickup_preference === 'drop_point' ? shipment.pickup_name : '',
    drop_off_id: shipment.delivery_type !== 'address' && shipment.drop_off_id !== -1 ? shipment.drop_off_id : null,
    drop_off_name: shipment.delivery_type !== 'address' ? shipment.drop_off_name : '',
    drop_off_address: shipment.delivery_type === 'address' ? shipment.drop_off_address : '',
    drop_off_apartment: shipment.delivery_type === 'address' ? shipment.drop_off_apartment || '' : '',
    drop_off_zip_code: shipment.delivery_type === 'address' ? shipment.drop_off_zip_code : '',
    sender_phone: shipment.sender_phone || '',
    recipient_phone: shipment.recipient_phone || '',
    recipient_name: 'Business Recipient',
    recipient_email: '',
    order_weight: shipment.droppoint_type === 'udrop' ? 0 : Number(shipment.order_size || 0),
    order_size: shipment.droppoint_type === 'udrop' ? shipment.udrop_size : null,
    length: parseInt(shipment.length as any) || 0,
    width: parseInt(shipment.width as any) || 0,
    height: parseInt(shipment.height as any) || 0,
    item_price: parseFloat(shipment.item_price as any) || 0,
    price: shipment.price || 0,
    order_description: shipment.order_description || '',
    order_type: shipment.order_type || 'Business',
    fragile: Boolean(shipment.fragile),
    office_address: shipment.pickup_preference === 'office' ? shipment.office_address : '',
    office_address_city: shipment.pickup_preference === 'office' ? shipment.office_address_city : '',
    office_address_zip_code: shipment.pickup_preference === 'office' ? shipment.office_address_zip_code : '',
    droppoint_type: shipment.delivery_type === 'drop_point' ? 'drop_point' : (shipment.delivery_type === 'udrop' ? 'udrop' : null),
    udrop_size: shipment.delivery_type === 'udrop' ? shipment.udrop_size : null,
    images: shipment.imageFiles ? await Promise.all(shipment.imageFiles.map(imageFileToBase64)) : [],
  })))
}

class BusinessOrderService {
  async createOrder(orderData: any[], token: string, draftId?: string) {
    const shipments = await buildShipmentsPayload(orderData)

    return axios.post('/api' + apiEndpoint.createBusinessOrder(), {
      shipments,
      draft_id: draftId,
    }, {
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`,
      },
    })
  }
}

export { buildShipmentsPayload }
export default new BusinessOrderService()
