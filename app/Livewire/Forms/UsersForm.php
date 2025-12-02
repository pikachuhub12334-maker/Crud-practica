<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\User;
use Illuminate\Validation\Rules\Password;


class UsersForm extends Form
{
 public $mail;
 public $userName;
 public $password;
 public $confirmPassword;
 public $updatePassword = false;
 public ?User $user;

 public function rules(){
    $basicRules = ['required', 'string', 'max:100'];
    return [
        'mail' => [
            $basicRules,
            'email'
        ],
        'userName' => [
            $basicRules
        ],
        'password' => [
            $this->updatePassword !== true ? 'required' : 'nullable',
            Password::defaults()
        ],
        'confirmPassword' => [
            $this->updatePassword !== true ? 'required' : 'nullable',
            'same:password'
        ],
    ];
 }
 
 public function messages(){
    return [
        'mail.required' => 'El correo es requerido',
        'mail.max' => 'El correo es demasiado largo',
        'mail.email' => 'El correo no es valido',
        'userName.required' => 'El nombre de usuario es requerido',
        'userName.max' => 'El nombre de usuario es demasiado largo',
        'password.required' => 'La contraseña es requerida',
        'password.confirmed' => 'Las contraseñas no coinciden',
        'confirmPassword.required' => 'La confirmación de la contraseña es requerida',
        'confirmPassword.same' => 'Las contraseñas no coinciden',
    ];
 }

 public function setUser(User $user) {
    $this->user = $user;
    $this->mail = $user->email;
    $this->userName = $user->name;
 }

 public function update() {
    if(!empty($this->password) || !empty($this->confirmPassword)) {
        $this->validate();
        $this->user->update([
            'email' => $this->mail,
            'name' => $this->userName,
            'password' => bcrypt($this->password),
        ]);
        return;
    }
    $this->updatePassword = true;
    $this->validate();
    $this->user->update([
        'email' => $this->mail,
        'name' => $this->userName,
    ]);
 }

 public function save() {
   $this->validate();

    User::create([
        'email' => $this->mail,
        'name' => $this->userName,
        'password' => bcrypt($this->password),
    ]);
 }

}
