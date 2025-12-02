<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;


class UsersTable extends Component
{

    #[On('deleteRow')]
    public function delete(int $id){
        try {
            if(Auth::id() == $id) {
                $this->dispatch('alert', 'Error', 'No puedes eliminar este usuario', 'error');
                return;
            }
            $user = User::findOrFail($id);
            $user->delete();
            $this->dispatch('alert', 'Exito', 'El usuario fue eliminado correctamente', 'success');
        } catch(\Throwable $th) {
            $this->dispatch('alert', 'Error', 'Error al elminar el usuario', 'error');
        }
    }

    protected function getUsers() {
    return User::select('id','name','email')->get();
    }

    #[On('updateRows')]
    public function render()
    {
        $users = $this->getUsers();

        $columns = [
            'name' => 'Nombre',
            'email' => 'Correo'
        ];

        return view('livewire.users.users-table', compact('users', 'columns'));
    }
}