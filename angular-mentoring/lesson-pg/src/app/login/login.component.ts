import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';


@Component({
  selector: 'app-login',
  templateUrl: './login.component.html',
  imports: [
    FormsModule
  ]
})
export class LoginComponent {
  email: string = '';
  password: string = '';

  constructor(private router: Router) {}

  onLogin() {
    if (this.email === 'mklyme97@gmail.com' && this.password === 'password') {
      this.router.navigate(['/home']);
    } else {
      alert('Неправильний логін або пароль');
    }
  }
}
