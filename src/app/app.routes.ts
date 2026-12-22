import { Routes } from '@angular/router';
import { Accueil } from './accueil/accueil';
import { Login } from './login/login';

export const routes: Routes = [
  { path: '', redirectTo: 'accueil', pathMatch: 'full'},
  { path: 'accueil', component: Accueil },
  { path: 'login', component: Login }
];
