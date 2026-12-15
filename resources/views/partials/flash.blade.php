    @if(session('success') || session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swal === 'undefined') return;
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: @json(session('success') ? 'success' : 'error'),
                    title: @json(session('success') ?: session('error')),
                    showConfirmButton: false,
                    timer: 2200,
                    timerProgressBar: true,
                    showCloseButton: false,
                });
            });
        </script>
    @endif
