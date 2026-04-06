document.querySelectorAll('.form-confirm').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const title = form.dataset.title || 'Tem certeza?';
        const text = form.dataset.text || '';
        const confirmText = form.dataset.confirm || 'Confirmar';

        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: confirmText,
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll('.btn-registrations');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const url = this.getAttribute('data-url');

            axios.get(url)
                .then(response => {
                    document.getElementById('modal-content').innerHTML = response.data;
                })
                .catch(error => {
                    console.error(error);
                    document.getElementById('modal-content').innerHTML = 
                        '<p class="text-danger">Erro ao carregar</p>';
                });
        });
    });

});