import { Component, inject, signal, WritableSignal } from '@angular/core';
import { Reservation as Reservationapi} from '../service/reservation';
import { Reservation as ReservationModels} from '../models/reservation';
import { Tables } from '../models/tables';
import { Auth } from '../service/auth';
import { Router } from '@angular/router';

@Component({
  imports: [],
  selector: 'app-table_dispo',
  styleUrl: './table_dispo.css',
  templateUrl: './table_dispo.html',
})
export class Table_dispo {
  // 1. Le SERVICE HTTP
  private reservationService = inject(Reservationapi);
  private auth = inject(Auth);
  private router = inject(Router);
  // 2. Les DONNÉES (Signals typés avec tes interfaces Models)
  selectedDate = signal<string>(new Date().toISOString().split('T')[0]);
  tables = signal<Tables[]>([]);
  reservations = signal<ReservationModels[]>([]);
  slots = ['10:00', '12:00', '14:00', '16:00', '18:00', '20:00'];

  ngOnInit(): void {
    this.loadPlanning(this.selectedDate());
  }

  loadPlanning(date: string): void {
    // Appel au SERVICE HTTP
    this.reservationService.getAvailability(date).subscribe({
      next: (res) => {
        this.tables.set(res.tables);
        this.reservations.set(res.reservations);
      },
    });
  }

  onDateChange(event: Event): void {
    const date = (event.target as HTMLInputElement).value;
    if (!date) return;
    this.selectedDate.set(date);
    this.loadPlanning(date);
  }

  isSlotFree(tableId: number, slot: string): boolean {
    const startHour = parseInt(slot.split(':')[0], 10);
    const slotStart = `${slot}:00`;
    const slotEnd = `${String(startHour + 2).padStart(2, '0')}:00:00`;

    // Vérification dans le SIGNAL des réservations
    return !this.reservations().some(
      (r) =>
        r.id_tables === tableId && r.time_slot_start_at < slotEnd && r.time_slot_end_at > slotStart,
    );
  }

  selectSlot(tableId: number, slot: string): void {
    if (!this.auth.isLoggedIn()) {
      void this.router.navigate(['/login']);
      return;
    }
    void this.router.navigate(['/reserver'], {
      queryParams: {
        date: this.selectedDate(),
        table: tableId,
        start: slot,
        end: this.reservationService.getEndHour(slot),
      },
    });
  }
  changeDay(offset: number): void {
    const nextDate = this.reservationService.calculateNextDate(this.selectedDate(), offset);
    this.selectedDate.set(nextDate);
    this.loadPlanning(nextDate);
  }

  getEndHour(slot: string): string {
    return this.reservationService.getEndHour(slot);
  }
}
