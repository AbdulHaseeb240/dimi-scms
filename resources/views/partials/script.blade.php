<!--customizer-->
<div id="customizer"></div>
<!-- Loader HTML -->
@include('partials.loader')

<!-- latest jquery-->
<script src="{{ asset('assets/js/jquery-3.6.3.min.js') }}"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    const _token ="{{ csrf_token() }}";
</script>
<!-- Simple bar js-->
<script src="{{ asset('assets/vendor/simplebar/simplebar.js') }}"></script>

<!-- phosphor js -->
<script src="{{ asset('assets/vendor/phosphor/phosphor.js') }}"></script>

<!-- Bootstrap js-->
<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>

<!-- App js-->
<script src="{{ asset('assets/js/script.js') }}"></script>

<!-- Customizer js-->
<script>
    const appLocale = "{{ session('app_locale') }}"; // session value pass kar rahe hain
</script>
<script src="{{ asset('assets/js/customizer.js') }}"></script>
<script src="{{ asset('js/custom-script.js') }}"></script>

<!-- Select2 js-->
<script src="{{ asset('assets/vendor/select/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/select.js') }}"></script>

<script src="{{ asset('assets/js/formvalidation.js') }}"></script>

<script src="{{ asset('assets/vendor/datatable/jquery.dataTables.min.js') }}" defer></script>


<!-- sweetalert js-->
<script src="../assets/vendor/sweetalert/sweetalert.js"></script>

@include('partials.messages')


<script>
    $(document).ajaxStart(function () {
        $('#loader').show(); // jab AJAX request start ho
    });

    $(document).ajaxStop(function () {
        $('#loader').hide(); // jab saari AJAX request complete ho jaye
    });


    $(document).ready(function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        if (window.successMessage) {
            Toast.fire({
                icon: 'success',
                title: window.successMessage
            });
        }

        if (window.errorMessage) {
            Toast.fire({
                icon: 'error',
                title: window.errorMessage
            });
        }

        if (window.warningMessage) {
            Toast.fire({
                icon: 'warning',
                title: window.warningMessage
            });
        }
    });
</script>
@yield('script')