import axios from 'axios'
import { apiEndpoint } from '../constants/api'

const STORAGE_KEY = 'business_order_draft_v1'

type DraftOwner = {
  userId?: number | string | null
  businessSenderId?: number | string | null
}

export type BusinessOrderDraftPayload = {
  draftId: string
  orderData: any[]
  userId?: number | string | null
  businessSenderId?: number | string | null
  updatedAt: string
  version: 1
}

const createDraftId = (): string => {
  if (window.crypto && 'randomUUID' in window.crypto) {
    return window.crypto.randomUUID()
  }

  return `draft-${Date.now()}-${Math.random().toString(36).slice(2)}`
}

const sanitizeShipment = (shipment: any) => {
  const sanitized = { ...shipment }
  sanitized.uploadedImages = []
  sanitized.imageFiles = []
  sanitized.images = []
  return sanitized
}

export const sanitizeOrderDraftData = (orderData: any[]): any[] => {
  return orderData.map(sanitizeShipment)
}

export const hasDraftContent = (orderData: any[]): boolean => {
  return orderData.some((shipment) => {
    return Boolean(
      shipment.delivery_type ||
      shipment.pickup_city_id !== -1 ||
      shipment.delivery_city_id !== -1 ||
      shipment.pickup_id !== -1 ||
      shipment.drop_off_id !== -1 ||
      shipment.drop_off_address ||
      shipment.drop_off_apartment ||
      shipment.drop_off_zip_code ||
      shipment.recipient_phone ||
      shipment.order_size ||
      shipment.udrop_size ||
      shipment.item_price ||
      shipment.order_description ||
      shipment.length ||
      shipment.width ||
      shipment.height
    )
  })
}

const sameOwner = (draft: BusinessOrderDraftPayload, owner: DraftOwner): boolean => {
  return String(draft.userId || '') === String(owner.userId || '') &&
    String(draft.businessSenderId || '') === String(owner.businessSenderId || '')
}

class BusinessOrderDraftService {
  createDraftId() {
    return createDraftId()
  }

  loadLocalDraft(owner: DraftOwner): BusinessOrderDraftPayload | null {
    try {
      const rawDraft = window.localStorage.getItem(STORAGE_KEY)
      if (!rawDraft) return null

      const draft = JSON.parse(rawDraft) as BusinessOrderDraftPayload
      if (!draft?.draftId || !Array.isArray(draft.orderData) || !sameOwner(draft, owner)) {
        return null
      }

      return draft
    } catch (error) {
      console.warn('Failed to load business order draft', error)
      return null
    }
  }

  saveLocalDraft(draftId: string, orderData: any[], owner: DraftOwner): BusinessOrderDraftPayload | null {
    try {
      const payload: BusinessOrderDraftPayload = {
        draftId,
        orderData: sanitizeOrderDraftData(orderData),
        userId: owner.userId,
        businessSenderId: owner.businessSenderId,
        updatedAt: new Date().toISOString(),
        version: 1,
      }

      window.localStorage.setItem(STORAGE_KEY, JSON.stringify(payload))
      return payload
    } catch (error) {
      console.warn('Failed to save business order draft', error)
      return null
    }
  }

  clearLocalDraft() {
    try {
      window.localStorage.removeItem(STORAGE_KEY)
    } catch (error) {
      console.warn('Failed to clear business order draft', error)
    }
  }

  async saveRemoteDraft(token: string, draftPayload: BusinessOrderDraftPayload, event = 'draft_saved') {
    return axios.post('/api' + apiEndpoint.businessOrderDraft(), {
      draft_id: draftPayload.draftId,
      payload: draftPayload,
      event,
    }, {
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`,
      },
    })
  }

  async fetchRemoteDraft(token: string, draftId?: string) {
    const params = draftId ? `?draft_id=${encodeURIComponent(draftId)}` : ''

    return axios.get('/api' + apiEndpoint.businessOrderDraft() + params, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })
  }

  async deleteRemoteDraft(token: string, draftId: string) {
    return axios.delete('/api' + apiEndpoint.businessOrderDraftById(draftId), {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })
  }

  async logTelemetry(token: string, event: string, context: any = {}, draftId?: string, error?: any) {
    return axios.post('/api' + apiEndpoint.businessOrderTelemetry(), {
      event,
      draft_id: draftId,
      context,
      error: error ? String(error?.message || error).slice(0, 1000) : undefined,
    }, {
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`,
      },
    })
  }
}

export default new BusinessOrderDraftService()
