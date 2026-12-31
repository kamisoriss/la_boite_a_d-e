export interface Reservation {
  id_reservation: number;
  reservation_date: string;
  time_slot_start_at: string;
  time_slot_end_at: string;
  participants:string;
  status: string;
  created_at: string;
  id_tables: number;
  id_user: number;
}
