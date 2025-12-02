import Swal from 'sweetalert2';

/* Event listener para los eventos de Livewire */
document.addEventListener('livewire:init', () => {
    //Alerta con livewire
    Livewire.on('alert', (mensaje) => {
        Swal.fire({
            title: mensaje[0],
            text: mensaje[1],
            icon: mensaje[2],
            theme: 'light',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
    })

    Livewire.on('confirmDelete', (data) => {
        const { modelId, eventToEmit } = data;
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás revertir esto!",
            icon: 'warning',
            theme: 'light',
            showCancelButton: true,
            confirmButtonColor: '#e72085',
            cancelButtonColor: '#e72085',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch(eventToEmit, { id: modelId });
            }
        });
    });
})