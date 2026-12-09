export default interface ObjectData {
  id: number;
  title: string;
  address: string;
  city_name?: string | null;
  // monday…sunday + lunch (naujas formatas) arba mondayFriday / saturday / sunday (senas)
  work_hours: Record<string, any> | null;
  phone: string;
  accepted_shipment_types?: string[];
  photo?: string | null;
}
