import { Component } from '@angular/core';
import {FormBuilder, FormGroup ,Validators, ReactiveFormsModule} from '@angular/forms';
import { Router } from '@angular/router';

import { MatInputModule } from '@angular/material/input';
import { MatCardModule } from '@angular/material/card';
import {MatButtonModule} from '@angular/material/button';

@Component({
  selector: 'app-login',
  templateUrl: './login.component.html',
  styleUrl: './login.component.scss',
  imports: [
    ReactiveFormsModule,
    MatInputModule,
    MatCardModule,
    MatButtonModule
  ]
})
export class LoginComponent {
  logIn: FormGroup;

  ngOnInit(): void {

  }
  constructor(private router: Router, private fb: FormBuilder) {
    this.logIn = fb.group({
      email: ["", [Validators.required, Validators.email]],
      password: ["", [Validators.required, Validators.minLength(8)]]
    })
  }

  onLogin() {
    if (this.logIn.valid) {
      const { email, password } = this.logIn.value;
      if (email === 'mklyme97@gmail.com' && password === 'password') {
        this.router.navigate(['/home']);
      } else {
        alert('Неправильний логін або пароль');
      }
    } else {
      alert('Невалідні дані');
    }
  }
}
