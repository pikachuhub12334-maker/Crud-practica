<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Livewire\Attributes\On;
use App\Livewire\Forms\UsersForm;
use Illuminate\Database\QueryException;


class UsersModal extends Component
{

    public $actionModal='save';
    public $showModal='hidden';
    public UsersForm $form;

    public function closeModal() {
        $this->form->reset();
        $this->reset(['actionModal', 'showModal']);
        $this->resetErrorBag();
    }

    #[On('updateRow')]
    public function openEditModal(int $rowId) {
        $user = User::findOrFail($rowId);
        $this->showModal = 'flex';
        $this->actionModal = 'update';
        $this->form->setUser($user);
    }

    public function update(){
        try{
            $this->form->update();
            $this->dispatch('alert', 'Modificado', 'El usuario fue modificado correctamente', 'success');
            $this->dispatch('updateRows');
            $this->closeModal();
        }catch(QueryException $qe){
            $this->dispatch('alert', 'Error', 'Hubo un problema al modificar el usuario', 'error');
             ActivityLogger::log('Error al actualziar un usuario', [$qe], 'error');
        }
    }
   
    public function save(){
        try{
            $this->form->save();
            $this->dispatch('alert', 'Agregado', 'El usuario fue creado correctamente', 'success');
            $this->dispatch('updateRows');
            $this->closeModal();
        }catch(QueryException $qe){
            $this->dispatch('alert', 'Error', 'Hubo un problema al guardar el usuario', 'error');
             ActivityLogger::log('Error al actualziar un usuario', [$qe], 'error');
        }
    }
    public function render()
    {
        return view('livewire.users.users-modal');
    }
}
