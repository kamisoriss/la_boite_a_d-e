import { inject, Service } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { environment } from '../../environments/environment';
import { Games as GamesModel } from '../models/games';
import { map } from 'rxjs';


export interface GameFilters {
  search?: string;
  category?: string;
  players?: number | null;
  max_duration?: number | null;
  status?: string;
}
@Service()
export class Games {
  private http = inject(HttpClient);

  getGames(filters?: GameFilters) {
    let params = new HttpParams();

    if (filters) {
      if (filters.search?.trim()) {
        params = params.set('search', filters.search.trim());
      }
      if (filters.category) {
        params = params.set('category', filters.category);
      }
      if (filters.players) {
        params = params.set('players', filters.players);
      }
      if (filters.max_duration) {
        params = params.set('max_duration', filters.max_duration);
      }
      if (filters.status) {
        params = params.set('status', filters.status);
      }
    }

    return this.http.get<{ data: GamesModel[] }>(`${environment.apiUrl}/api/games`, { params });
  }
  getGameById(id: string | number) {
    return this.getGames().pipe(
      map((response) => response.data.find((game) => game.id_games == id))
    );
  }


}
