@extends('components.layout.app')
@section('title', 'Usuarios')
@section('content')
<div class="justify-items-center">
    <div class="w-200">
        <div class="w-full flex flex-col h-screen">
            @livewire('users.users-table')
        </div>
    </div>
</div>

@endsection