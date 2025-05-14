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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="{{ asset('assets/vendor/datatable/jquery.dataTables.min.js') }}" defer></script>



<script>
    $(document).ajaxStart(function () {
        $('#loader').show(); // jab AJAX request start ho
    });

    $(document).ajaxStop(function () {
        $('#loader').hide(); // jab saari AJAX request complete ho jaye
    });
</script>

@yield('script')