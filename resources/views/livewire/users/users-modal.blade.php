<x-ui.modal variant="pink" showModal={{$showModal}} actionModal={{$actionModal}}>
    <x-slot:body>
        <div class="md:flex py-1">
            <div class="md:w-full px-2">
                <x-ui.input-group-lv class="names" variant="pink" icon="lucide-user" label="Nombre de usuario"
                    name="userName" type="text" placeholder="Nombre de usuario" />
            </div>
            <div class="md:w-full px-2">
                <x-ui.input-group-lv class="names" variant="pink" icon="lucide-user" label="Correo"
                    name="mail" type="text" placeholder="Correo" />
            </div>
        </div>

        <div class="md:flex py-1">
            <div class="relative md:w-full px-2">
                <x-ui.input-password-lv class="password" variant="pink" label="Contraseña" name="password" />
                <!-- Floating "toast" -->
                <div id="password-requirements"
                    class="hidden absolute bottom-full left-0 mt-2 w-72 rounded-lg bg-white dark:bg-gray-800 shadow-lg p-3 text-sm text-gray-600 border border-gray-200 dark:border-gray-700 z-50">
                    <p class="mb-1 font-medium">La contraseña debe cumplir con:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li id="min-length" class="text-red-500">Mínimo 8 caracteres</li>
                        <li id="uppercase" class="text-red-500">Al menos una letra mayúscula</li>
                        <li id="number" class="text-red-500">Al menos un número</li>
                        <li id="special-char" class="text-red-500">Al menos un carácter especial</li>
                    </ul>
                </div>
            </div>
            <div class="relative md:w-full px-2">
                <x-ui.input-password-lv class="password" variant="pink" label="Confirmar contraseña"
                    name="confirmPassword" />
                <!-- Floating "toast" -->
                <div id="password-requirementsConfirmed"
                    class="hidden absolute bottom-full left-0 mt-2 w-72 rounded-lg bg-white dark:bg-gray-800 shadow-lg p-3 text-sm text-gray-600 border border-gray-200 dark:border-gray-700 z-50">
                    <p class="mb-1 font-medium">La contraseña debe cumplir con:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li id="min-lengthConfirmed" class="text-red-500 hidden">Mínimo 8 caracteres</li>
                        <li id="uppercaseConfirmed" class="text-red-500 hidden">Al menos una letra mayúscula</li>
                        <li id="numberConfirmed" class="text-red-500 hidden">Al menos un número</li>
                        <li id="special-charConfirmed" class="text-red-500 hidden">Al menos un carácter especial</li>
                        <li id="coincides" class="text-red-500">Las contraseñas deben ser iguales</li>
                    </ul>
                </div>
            </div>
        </div>
    </x-slot:body>
</x-ui.modal>