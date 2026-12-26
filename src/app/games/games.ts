import { Component, inject, signal } from '@angular/core';
import { Games as GamesApi } from '../service/games';
import { Games as GamesModel } from '../models/games';
import { NgOptimizedImage } from '@angular/common';
import { debounceTime, distinctUntilChanged, startWith, switchMap } from 'rxjs';
import { FormBuilder, ReactiveFormsModule } from '@angular/forms';
import { RouterLink } from '@angular/router';
@Component({
  imports: [NgOptimizedImage, ReactiveFormsModule, RouterLink],
  selector: 'app-games',
  styleUrl: './games.css',
  templateUrl: './games.html',
})
export class Games {
  private gamesApi = inject(GamesApi);
  private fb = inject(FormBuilder);

  games = signal<GamesModel[]>([]);
  isLoading = signal<boolean>(true);

  // Formulaire de recherche et filtres
  filterForm = this.fb.nonNullable.group({
    search: [''],
    category: [''],
    players: [null as number | null],
    max_duration: [null as number | null],
    onlyAvailable: [false], // Case à cocher "Disponibles uniquement"
  });

  ngOnInit(): void {
    this.filterForm.valueChanges
      .pipe(
        startWith(this.filterForm.getRawValue()), // Charge les 12 jeux dès l'ouverture
        debounceTime(300), // Attend 300ms après la dernière frappe
        distinctUntilChanged(),
        switchMap((values) => {
          this.isLoading.set(true);
          return this.gamesApi.getGames({
            search: values.search,
            category: values.category,
            players: values.players,
            max_duration: values.max_duration,
            status: values.onlyAvailable ? 'AVAILABLE' : undefined,
          });
        }),
      )
      .subscribe({
        next: (response) => {
          this.games.set(response.data);
          this.isLoading.set(false);
        },
        error: () => {
          this.isLoading.set(false);
        },
      });
  }

  resetFilters(): void {
    this.filterForm.reset();
  }
}
