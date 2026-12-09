export interface UpdateProfilePayload {
  id: number;
  name: string;
  surname: string;
  email: string;
  phone: string;
  image: string | File | null;
  imageString: string | null;
  dropPoint?: {
    address: string;
    city: string;
    zip_code: string;
    work_hours?: Record<string, string> | null;
    accepted_shipment_types?: string[];
    photo?: string | null;
    coordinates: {
      latitude: string;
      longitude: string;
    }
  };
  business_data?: {
    business_name: string;
    business_code: string;
    business_phone: string;
    business_address: string;
    business_city: string;
    business_zip_code: string;
    vat_number: string;
    pickup_preference: 'office' | 'drop_point';
  };
  driver_data?: {
    bank_account_number: string;
  };
}
