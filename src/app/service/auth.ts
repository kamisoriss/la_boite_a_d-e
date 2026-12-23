import { computed, inject, Service, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { environment } from '../../environments/environment';
import { switchMap, tap } from 'rxjs';
import { User } from '../models/user';

@Service()
export class Auth {
  private http = inject(HttpClient);

  // État réactif avec Signals
  private _currentUser = signal<User | null>(null);
  currentUser = this._currentUser.asReadonly();
  isLoggedIn = computed(() => this._currentUser() !== null);
  isAdmin = computed(() => this._currentUser()?.role?.role_name === 'ADMIN');

  // 1. Récupère le cookie CSRF puis envoie la connexion Breeze
  login(data: { email: string; password: string }) {
    return this.http
      .get(`${environment.apiUrl}/sanctum/csrf-cookie`, { withCredentials: true })
      .pipe(
        switchMap(() =>
          this.http.post(`${environment.apiUrl}/login`, data, {
            withCredentials: true,
          }),
        ),
        switchMap(() => this.fetchUser()),
      );
  }
  register(data: {
    first_name: string;
    last_name: string;
    email: string;
    password: string;
    password_confirmation: string;
  }) {
    return this.http
      .get(`${environment.apiUrl}/sanctum/csrf-cookie`, { withCredentials: true })
      .pipe(
        switchMap(() =>
          this.http.post(`${environment.apiUrl}/register`, data, {
            withCredentials: true,
          }),
        ),
        switchMap(() => this.fetchUser()),
      );
  }

  // 2. Récupère l'utilisateur connecté et met à jour le Signal
  fetchUser() {
    return this.http
      .get<User>(`${environment.apiUrl}/api/user`, { withCredentials: true })
      .pipe(tap((user) => this._currentUser.set(user)));
  }

  // 3. Déconnexion et remise à zéro du Signal
  logout() {
    return this.http
      .post(`${environment.apiUrl}/logout`, {}, { withCredentials: true })
      .pipe(tap(() => this._currentUser.set(null)));
  }
}
