import { Component, inject, signal } from '@angular/core';
import {
  AbstractControl,
  FormBuilder, FormsModule, ReactiveFormsModule,
  ValidationErrors,
  ValidatorFn,
  Validators,
} from '@angular/forms';
import { Auth } from '../service/auth';
import { Router, RouterLink } from '@angular/router';
import { HttpErrorResponse } from '@angular/common/http';
export const passwordMatchValidator: ValidatorFn = (
  control: AbstractControl,
): ValidationErrors | null => {
  const password = control.get('password')?.value;
  const confirm = control.get('password_confirmation')?.value;

  // Si les deux champs sont remplis et différents, on renvoie une erreur
  return password && confirm && password !== confirm ? { passwordMismatch: true } : null;
};
@Component({
  imports: [FormsModule, ReactiveFormsModule, RouterLink],
  selector: 'app-register',
  styleUrl: './register.css',
  templateUrl: './register.html',
})
export class Register {
  private fb = inject(FormBuilder);
  private auth = inject(Auth);
  private router = inject(Router);
  errorMessage = signal<string>('');
  registerForm = this.fb.nonNullable.group(
    {
      first_name: ['', [Validators.required, Validators.maxLength(100)]],
      last_name: ['', [Validators.maxLength(100)]],
      email: ['', [Validators.required, Validators.email]],
      password: ['', [Validators.required, Validators.minLength(8)]],
      password_confirmation: ['', [Validators.required, Validators.minLength(8)]],
    },
    {
      validators: [passwordMatchValidator],
    },
  );
  onSubmit(): void {
    if (this.registerForm.invalid) return;
    this.auth.register(this.registerForm.getRawValue()).subscribe({
      next: () => {
        void this.router.navigate(['/accueil']);
      },
      error: (err: HttpErrorResponse) => {
        this.errorMessage.set(err.error?.message || 'Un des champ est incorrects.');
      },
    });
  }
}
