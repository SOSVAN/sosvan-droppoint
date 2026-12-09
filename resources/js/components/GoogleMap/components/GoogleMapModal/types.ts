interface ObjectWorkHours {
    mondayFriday?: string;
    saturday?: string;
    sunday?: string;
}

export default interface ObjectData {
  id: number;
  title: string;
  address: string;
  work_hours: ObjectWorkHours;
  phone: string;
}
