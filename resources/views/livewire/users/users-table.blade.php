<div class="w-full flex flex-col h-screen overflow-x-hidden">
    <div class="w-full h-fit mb-4 px-6">
        <h1 class="text-4xl py-6 font-semibold text-black dark:text-gray-700 dark:text-gray-200 hidden lg:block ">Usuarios</h1>
        <x-ui.navigation-bar>
            <x-slot:modal>
                @livewire('users.users-modal')
            </x-slot:modal>
        </x-ui.navigation-bar>
        <div>
            <x-ui.table variant="tokyo-gradient-1" :columns="$columns" :rows="$users" actions="true" pagination="true" />
        </div>
    </div>
</div>
