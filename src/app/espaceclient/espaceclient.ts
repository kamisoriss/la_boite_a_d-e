import { Component, computed, inject, signal } from '@angular/core';
import { DatePipe } from '@angular/common';
import { RouterLink } from '@angular/router';
import { Auth } from '../service/auth';
import { Reservation as ReservationApi} from '../service/reservation';

@Component({
  imports: [DatePipe, RouterLink],
  selector: 'app-espaceclient',
  styleUrl: './espaceclient.css',
  templateUrl: './espaceclient.html',
})
export class Espaceclient {
  public auth = inject(Auth);
  private reservationService = inject(ReservationApi);

  // Signaux d'état et de données
  protected isLoading = signal<boolean>(true);
  protected errorMessage = signal<string>('');
  private allReservations = signal<any[]>([]);

  // Filtre automatique : réservations à venir (date >= aujourd'hui)
  protected upcomingReservations = computed(() => {
    const today = new Date().toISOString().split('T')[0]; // Format YYYY-MM-DD
    return this.allReservations().filter((resa) => resa.reservation_date >= today);
  });

  // Filtre automatique : réservations passées (date < aujourd'hui)
  protected pastReservations = computed(() => {
    const today = new Date().toISOString().split('T')[0];
    return this.allReservations().filter((resa) => resa.reservation_date < today);
  });

  ngOnInit(): void {
    this.loadReservations();
  }

  private loadReservations(): void {
    this.isLoading.set(true);
    this.errorMessage.set('');

    this.reservationService.getMyReservations().subscribe({
      next: (data) => {
        this.allReservations.set(data);
        this.isLoading.set(false);
      },
      error: (err) => {
        this.errorMessage.set(err.error?.message || 'Impossible de charger vos réservations.');
        this.isLoading.set(false);
      },
    });
  }

  protected cancelReservation(id_reservations: number): void {
    if (!confirm('Voulez-vous vraiment annuler cette réservation ?')) {
      return;
    }

    this.reservationService.deleteReservation(id_reservations).subscribe({
      next: () => {
        // Retire immédiatement la réservation annulée de la liste affichée
        this.allReservations.update((list) =>
          list.filter((resa) => resa.id_reservations !== id_reservations),
        );
      },
      error: (err) => {
        alert(err.error?.message || "Erreur lors de l'annulation de la réservation.");
      },
    });
  }
}
