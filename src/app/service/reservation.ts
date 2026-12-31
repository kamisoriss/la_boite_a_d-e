import { inject, Service } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { environment } from '../../environments/environment';
import { Reservation as ReservationModel } from '../models/reservation';
import { Tables } from '../models/tables';
@Service()
export class Reservation {
  private http = inject(HttpClient);

  getAvailability(date: string) {
    return this.http.get<{ tables: Tables[]; reservations: ReservationModel[] }>(
      `${environment.apiUrl}/api/tables/availability`,
      { params: { date }, withCredentials: true },
    );
  }

  // Calcule et renvoie la date décalée de +1 ou -1 jour
  calculateNextDate(currentDate: string, offset: number): string {
    const date = new Date(currentDate);
    date.setDate(date.getDate() + offset);
    return date.toISOString().split('T')[0];
  }

  // Calcule et renvoie l'heure de fin (+2h)
  getEndHour(slot: string): string {
    const hour = parseInt(slot.split(':')[0], 10);
    return `${String(hour + 2).padStart(2, '0')}:00`;
  }
  // Récupère la liste des tables actives pour le <select>
  getTables() {
    return this.http.get<Tables[]>(`${environment.apiUrl}/api/tables`);
  }

  // Envoie la réservation à Laravel (avec le cookie CSRF Sanctum)
  createReservation(payload: {
    reservation_date: string;
    id_tables: number;
    time_slot_start_at: string;
    time_slot_end_at: string;
    participants: number;
  }) {
    return this.http.post<ReservationModel>(`${environment.apiUrl}/api/reservations`, payload, {
      withCredentials: true,
    });
  }
  // Récupère l'historique des réservations du client connecté
  getMyReservations() {
    return this.http.get<any[]>(`${environment.apiUrl}/api/mes-reservations`, {
      withCredentials: true,
    });
  }

  // Annule (supprime) une réservation par son ID
  deleteReservation(id: number) {
    return this.http.delete(`${environment.apiUrl}/api/reservations/${id}`, {
      withCredentials: true,
    });
  }
}
