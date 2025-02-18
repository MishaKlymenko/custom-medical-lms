import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';

@Component({
  selector: 'app-signup',
  templateUrl: './signup.component.html',
  imports: [
    FormsModule
  ]
})
export class SignupComponent {
  email: string = '';
  password: string = '';

  constructor(private router: Router) {}

  onSignUp() {
    alert('Реєстрація успішна');
    this.router.navigate(['/login']);
  }
}
