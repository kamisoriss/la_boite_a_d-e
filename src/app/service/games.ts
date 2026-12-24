import { inject, Service } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { environment } from '../../environments/environment';
import { Games as GamesModel } from '../models/games';

@Service()
export class Games {
  private http = inject(HttpClient);

  // Récupère la liste des jeux (adapté au format { data: Game[] } de GameResource)
  getGames() {
    return this.http.get<{ data: GamesModel[] }>(`${environment.apiUrl}/api/games`);
  }
}
