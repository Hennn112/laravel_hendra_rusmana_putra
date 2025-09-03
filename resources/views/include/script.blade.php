<script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
<script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
<script src="{{ asset('assets/js/app.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if ($message = session('success'))
        Swal.fire({
            icon: 'success',
            toast: true,
            position: 'top-end',
            title: 'Success',
            text: '{{ $message }}',
            timer: 3000,
            showConfirmButton: false,
        });
    @elseif ($message = session('error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: 'Error',
            text: '{{ $message }}',
            confirmButtonText: 'OK'
        });
    @endif
</script>

<script>
    function confirmDelete(url) {
        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: 'Menghapus data berikut!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: "#d33",
            confirmButtonText: "Hapus"
        }).then((result) => {
            if (result.isConfirmed) {
                deleteForm(url);
            }
        });
    }

    function deleteForm(url) {
        const form = document.createElement('form');
        form.setAttribute('method', 'POST');
        form.setAttribute('action', url);
        form.style.display = 'hidden';

        const csrf = document.createElement('input');
        csrf.setAttribute('type', 'hidden');
        csrf.setAttribute('name', '_token');
        csrf.setAttribute('value', '{{ csrf_token() }}')

        const method = document.createElement('input');
        method.setAttribute('type', 'hidden');
        method.setAttribute('name', '_method');
        method.setAttribute('value', 'DELETE');

        form.appendChild(csrf);
        form.appendChild(method);
        document.body.appendChild(form);

        form.submit();
    }
</script>

@stack('scripts')
