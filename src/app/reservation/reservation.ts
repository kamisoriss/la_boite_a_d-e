import { Component, inject, signal } from '@angular/core';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router } from '@angular/router';
import { Tables } from '../models/tables';
import { Reservation as ReservationApi } from '../service/reservation';
@Component({
  imports: [ReactiveFormsModule],
  selector: 'app-reservation',
  styleUrl: './reservation.css',
  templateUrl: './reservation.html',
})
export class Reservation {
  private reservationService = inject(ReservationApi);
  private route = inject(ActivatedRoute);
  private router = inject(Router);
  private fb = inject(FormBuilder);

  tables = signal<Tables[]>([]);
  errorMessage = signal<string>('');
  isSubmitting = signal<boolean>(false);

  reservationForm = this.fb.nonNullable.group({
    reservation_date: ['', [Validators.required]],
    id_tables: [null as number | null, [Validators.required]],
    time_slot_start_at: ['', [Validators.required]],
    time_slot_end_at: ['', [Validators.required]],
    participants: [2, [Validators.required, Validators.min(1)]],
  });

  ngOnInit(): void {
    // 1. Charge toutes les tables actives pour la liste déroulante
    this.reservationService.getTables().subscribe({
      next: (data) => this.tables.set(data),
    });

    // 2. Pré-remplit le formulaire avec l'ID et les horaires passés dans l'URL
    const params = this.route.snapshot.queryParamMap;
    const tableId = params.get('table');

    this.reservationForm.patchValue({
      reservation_date: params.get('date') || '',
      id_tables: tableId ? Number(tableId) : null,
      time_slot_start_at: params.get('start') || '',
      time_slot_end_at: params.get('end') || '',
    });
  }

  onSubmit(): void {
    if (this.reservationForm.invalid) return;

    this.isSubmitting.set(true);
    this.errorMessage.set('');

    const raw = this.reservationForm.getRawValue();

    this.reservationService
      .createReservation({
        reservation_date: raw.reservation_date,
        id_tables: Number(raw.id_tables),
        time_slot_start_at: raw.time_slot_start_at,
        time_slot_end_at: raw.time_slot_end_at,
        participants: raw.participants,
      })
      .subscribe({
        next: () => {
          this.isSubmitting.set(false);
          void this.router.navigate(['/']); // ou vers la page "Mes réservations"
        },
        error: (err) => {
          this.isSubmitting.set(false);
          this.errorMessage.set(err.error?.message || 'Erreur lors de la réservation.');
        },
      });
  }
}
