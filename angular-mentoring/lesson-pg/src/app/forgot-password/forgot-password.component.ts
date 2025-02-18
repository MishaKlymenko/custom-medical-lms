import { Component } from '@angular/core';
import { FormControl, FormGroup } from '@angular/forms';
import {ReactiveFormsModule} from '@angular/forms';



@Component({
  selector: 'app-forgot-password',
  templateUrl: './forgot-password.component.html',

  imports: [
    ReactiveFormsModule
  ]
})
export class ForgotPasswordComponent {
  email: string = '';

  customForm: FormGroup = new FormGroup({
    email: new FormControl()
  });
  
  onForgotPassword() {
    alert('Посилання для скидання пароля надіслано на вашу електронну пошту');
  }
}
