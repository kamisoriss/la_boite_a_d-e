import { Component, inject } from '@angular/core';
import { ActivatedRoute } from '@angular/router';
import { Games as GamesModel } from '../models/games';
import { Games as GamesApi } from '../service/games';
import { toSignal } from '@angular/core/rxjs-interop';
@Component({
  imports: [],
  selector: 'app-gamecomplete',
  styleUrl: './gamecomplete.css',
  templateUrl: './gamecomplete.html',
})
export class Gamecomplete {
  private route = inject(ActivatedRoute);
  private gamesApi = inject(GamesApi);

  private gameId = this.route.snapshot.paramMap.get('id_games')!;

  // 2. On crée le signal directement en propriété de classe
  game = toSignal(this.gamesApi.getGameById(this.gameId));
}
