import { Routes } from '@angular/router';
import { Accueil } from './accueil/accueil';
import { Login } from './login/login';
import { Register } from './register/register';
import { Games } from './games/games';
import { Gamecomplete } from './gamecomplete/gamecomplete';
import { Reservation } from './reservation/reservation';

export const routes: Routes = [
  { path: '', redirectTo: 'accueil', pathMatch: 'full'},
  { path: 'accueil', component: Accueil },
  { path: 'login', component: Login },
  {path: 'register', component: Register},
  {path: 'games', component: Games},
  {path: 'gamescomplete/:id_games', component:Gamecomplete},
  {path: 'reservation', component: Reservation},
];
