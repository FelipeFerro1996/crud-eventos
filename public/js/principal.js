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