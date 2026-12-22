import { ApplicationConfig, inject, provideAppInitializer, provideBrowserGlobalErrorListeners } from '@angular/core';
import { provideRouter } from '@angular/router';
import { routes } from './app.routes';
import { HttpInterceptorFn, provideHttpClient, withFetch, withInterceptors } from '@angular/common/http';
import { catchError, of } from 'rxjs';
import { Auth } from './service/auth';
export const xsrfInterceptor: HttpInterceptorFn = (req, next) => {
  const token = document.cookie
    .split('; ')
    .find((row) => row.startsWith('XSRF-TOKEN='))
    ?.split('=')[1];

  req = req.clone({
    withCredentials: true,
    ...(token ? { setHeaders: { 'X-XSRF-TOKEN': decodeURIComponent(token) } } : {}),
  });

  return next(req);
};
// @ts-ignore
export const appConfig: ApplicationConfig = {
  providers: [
    provideBrowserGlobalErrorListeners(),
    provideRouter(routes),
    provideHttpClient(withInterceptors([xsrfInterceptor])),
    provideAppInitializer(() => {
      const auth = inject(Auth);
      return auth.fetchUser().pipe(
        catchError(() => of(null)) // Si personne n'est connecté (401), on ignore l'erreur proprement
      );
    }),
  ],
};
