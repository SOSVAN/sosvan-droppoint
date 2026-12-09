import apiService from './apiService';
import { apiEndpoint } from '../constants/api';
import { AxiosResponse } from 'axios';

export interface BusinessStats {
  totalOrders: number;
  activeOrders: number;
  completedOrders: number;
}

export interface BusinessOrder {
  id: number;
  order_ref: string;
  status: 'PENDING' | 'READY' | 'RESERVED' | 'IN_TRANSIT' | 'DELIVERED' | 'COLLECTED' | 'HIDDEN';
  status_raw: string;
  created_at: string;
  created_at_formatted: string;
  pickup_info: {
    city?: string;
    address?: string;
    zip_code?: string;
    drop_point?: string;
    drop_point_address?: string;
    drop_point_zip_code?: string;
    drop_point_city?: string;
  };
  delivery_info: {
    city?: string;
    address?: string;
    apartment?: string;
    zip_code?: string;
    drop_point?: string;
    drop_point_address?: string;
    drop_point_zip_code?: string;
    drop_point_city?: string;
    droppoint_type?: string;
  };
  contact_info: {
    sender_phone: string;
    recipient_phone: string;
  };
  package_info: {
    weight?: number;
    length?: number;
    width?: number;
    height?: number;
    price?: number;
    description?: string;
    fragile: boolean;
    udrop_size?: string;
    udrop_info?: {
      label: string;
      description: string;
      dimensions: string;
      price: number;
    };
  };
  codes: {
    sender_code?: string;
    recipient_code?: string;
  };
  shipment_code?: string;
  price: number;
  delivery_type?: string;
}

export interface BusinessProfile {
  id: number;
  name: string;
  surname: string;
  email: string;
  phone: string;
  business_name: string;
  business_code: string;
  business_address: string;
  business_city: string;
  business_zip_code: string;
  vat_number?: string;
  monthly_billing_enabled?: boolean;
}

export interface VerificationStatus {
  is_verified: boolean;
  verified_at?: string;
  message?: string;
}

class BusinessDashboardService {
  // Get business statistics
  async getStats(): Promise<BusinessStats> {
    try {
      const response: AxiosResponse<{ data: BusinessStats }> = await apiService.get(
        apiEndpoint.getBusinessStats()
      );
      return response.data.data;
    } catch (error) {
      console.error('Failed to fetch business stats:', error);
      throw error;
    }
  }

  // Get business orders with pagination
  async getOrders(page: number = 1): Promise<{ data: BusinessOrder[]; meta: any }> {
    try {
      const response: AxiosResponse<{ data: BusinessOrder[]; meta: any }> = await apiService.get(
        apiEndpoint.getBusinessOrders(),
        { params: { page } }
      );
      return response.data;
    } catch (error) {
      console.error('Failed to fetch business orders:', error);
      throw error;
    }
  }

  // Get business orders list with filtering
  async getOrdersList(page: number = 1, filters?: any): Promise<{ data: BusinessOrder[]; meta: any }> {
    try {
      const response: AxiosResponse<{ data: BusinessOrder[]; meta: any }> = await apiService.get(
        apiEndpoint.getBusinessOrdersList(page, filters)
      );
      return response.data;
    } catch (error) {
      console.error('Failed to fetch business orders list:', error);
      throw error;
    }
  }

  // Get business profile
  async getProfile(): Promise<BusinessProfile> {
    try {
      const response: AxiosResponse<{ data: BusinessProfile }> = await apiService.get(
        apiEndpoint.getBusinessProfile()
      );
      return response.data.data;
    } catch (error) {
      console.error('Failed to fetch business profile:', error);
      throw error;
    }
  }

  // Update business profile
  async updateProfile(profileData: Partial<BusinessProfile>): Promise<BusinessProfile> {
    try {
      const response: AxiosResponse<{ data: BusinessProfile }> = await apiService.post(
        apiEndpoint.updateBusinessProfile(),
        profileData
      );
      return response.data.data;
    } catch (error) {
      console.error('Failed to update business profile:', error);
      throw error;
    }
  }

  // Check verification status
  async checkVerificationStatus(): Promise<VerificationStatus> {
    try {
      const response: AxiosResponse<{ data: VerificationStatus }> = await apiService.get(
        apiEndpoint.checkBusinessVerification()
      );
      return response.data.data;
    } catch (error) {
      console.error('Failed to check verification status:', error);
      throw error;
    }
  }

  // Delete business order
  async deleteOrder(orderId: number): Promise<void> {
    try {
      await apiService.delete(apiEndpoint.deleteBusinessOrder(orderId));
    } catch (error) {
      console.error('Failed to delete order:', error);
      throw error;
    }
  }

  async hideOrderAdvertisement(orderId: number): Promise<void> {
    try {
      await apiService.post(apiEndpoint.hideBusinessOrderAdvertisement(orderId));
    } catch (error) {
      console.error('Failed to hide order advertisement:', error);
      throw error;
    }
  }

  async showOrderAdvertisement(orderId: number): Promise<void> {
    try {
      await apiService.post(apiEndpoint.showBusinessOrderAdvertisement(orderId));
    } catch (error) {
      console.error('Failed to show order advertisement:', error);
      throw error;
    }
  }

  async getInvoices(): Promise<any> {
    try {
      return await apiService.get(apiEndpoint.getBusinessInvoices());
    } catch (error) {
      console.error('Failed to get invoices:', error);
      throw error;
    }
  }
}

export default new BusinessDashboardService();
