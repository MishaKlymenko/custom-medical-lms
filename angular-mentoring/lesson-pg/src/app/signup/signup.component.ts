import { Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, Validators, AbstractControl, ReactiveFormsModule } from '@angular/forms';
import { Router } from '@angular/router';

import { MatInputModule } from '@angular/material/input';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatSelectModule } from '@angular/material/select';
import { MatCheckboxModule } from '@angular/material/checkbox';
import { MatRadioModule } from '@angular/material/radio';
import { MatButtonModule } from '@angular/material/button';
import { MatCardModule } from '@angular/material/card';

@Component({
  selector: 'app-signup',
  templateUrl: './signup.component.html',
  styleUrls: ['./signup.component.scss'],
  imports: [
    ReactiveFormsModule,
    MatInputModule,
    MatFormFieldModule,
    MatSelectModule,
    MatCheckboxModule,
    MatRadioModule,
    MatButtonModule,
    MatCardModule
  ]
})
export class SignupComponent implements OnInit {
  registrationForm!: FormGroup;

  constructor(private fb: FormBuilder, private router: Router) {}

  ngOnInit() {
    this.registrationForm = this.fb.group(
      {
        firstName: ['', Validators.required],
        lastName: ['', Validators.required],
        email: ['', [Validators.required, Validators.email]],
        password: [
          '',
          [
            Validators.required,
            Validators.minLength(8),
            Validators.pattern(/^(?=.*[A-Z])(?=.*\d).+$/),
          ],
        ],
        confirmPassword: ['', Validators.required],
        age: ['', [Validators.min(18), Validators.max(99)]],
        country: [''],
        gender: [''],
        terms: [false, Validators.requiredTrue],
        avatar: [''],
        comment: [''],
      },
      { validators: this.passwordMatchValidator }
    );

    // Завантаження збережених даних з localStorage
    const savedData = localStorage.getItem('registrationFormData');
    if (savedData) {
      this.registrationForm.patchValue(JSON.parse(savedData));
    }
  }

  get f() {
    return this.registrationForm.controls;
  }

  passwordMatchValidator(control: AbstractControl) {
    const password = control.get('password');
    const confirmPassword = control.get('confirmPassword');
    return password && confirmPassword && password.value === confirmPassword.value
      ? null
      : { mismatch: true };
  }

   onSubmit() {
    if (this.registrationForm.valid) {
      // Зберігаємо дані в localStorage
      localStorage.setItem(
        'registrationFormData',
        JSON.stringify(this.registrationForm.value)
      );

      console.log(this.registrationForm.value);
      alert('Реєстрація успішна!');
      this.router.navigate(['/login']);
    }
  }

  onClear() {
    this.registrationForm.reset();
    localStorage.removeItem('registrationFormData');
  }
}
