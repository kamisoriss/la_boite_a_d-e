import { Routes } from '@angular/router';
import { Accueil } from './accueil/accueil';
import { Login } from './login/login';
import { Register } from './register/register';
import { Games } from './games/games';
import { Gamecomplete } from './gamecomplete/gamecomplete';
import { Table_dispo } from './table_dispo/table_dispo';
import { Reservation } from './reservation/reservation';
import { Espaceclient } from './espaceclient/espaceclient';
import { authGuard } from './guards/auth-guard';

export const routes: Routes = [
  { path: '', redirectTo: 'accueil', pathMatch: 'full' },
  { path: 'accueil', component: Accueil },
  { path: 'login', component: Login },
  { path: 'register', component: Register },
  { path: 'games', component: Games },
  { path: 'gamescomplete/:id_games', component: Gamecomplete },
  { path: 'table_dispo', component: Table_dispo },
  { path: 'reserver', component: Reservation, canActivate: [authGuard] },
  { path: 'espaceclient', component: Espaceclient, canActivate: [authGuard] },
];
