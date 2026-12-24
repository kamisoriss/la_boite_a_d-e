import { Component, inject, signal } from '@angular/core';
import { Games as GamesApi } from '../service/games';
import { Games as GamesModel } from '../models/games';
import { NgOptimizedImage } from '@angular/common';
@Component({
  imports: [NgOptimizedImage],
  selector: 'app-games',
  styleUrl: './games.css',
  templateUrl: './games.html',
})
export class Games {
  private gamesApi = inject(GamesApi);

  games = signal<GamesModel[]>([]);
  isLoading = signal<boolean>(true);

  ngOnInit(): void {
    this.gamesApi.getGames().subscribe({
      next: (response) => {
        this.games.set(response.data);
        this.isLoading.set(false);
      },
      error: () => {
        this.isLoading.set(false);
      },
    });
  }
}
