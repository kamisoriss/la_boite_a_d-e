import { CanActivateFn, Router } from '@angular/router';
import { inject } from '@angular/core';
import { Auth } from '../service/auth';

export const authGuard: CanActivateFn = (route, state) => {
  const auth = inject(Auth);
  const router = inject(Router);

  // Si l'utilisateur est connecté, on autorise l'accès à la route
  if (auth.isLoggedIn()) {
    return true;
  }

  // Sinon, on le redirige immédiatement vers la page de connexion
  return router.createUrlTree(['/login']);
};
