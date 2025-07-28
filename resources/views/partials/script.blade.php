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
    const _token = "{{ csrf_token() }}";
</script>

<!-- Bootstrap js-->
<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>

<!--Prism JS-->
<script src="{{ asset('assets/vendor/prism/prism.min.js') }}"></script>

<!-- Simple bar js-->
<script src="{{ asset('assets/vendor/simplebar/simplebar.js') }}"></script>

<!-- phosphor js -->
<script src="{{ asset('assets/vendor/phosphor/phosphor.js') }}"></script>


<!-- App js-->
<script src="{{ asset('assets/js/script.js') }}"></script>

<!-- Customizer js-->
<script>
    const appLocale = "{{ session('app_locale') }}"; // session value pass kar rahe hain
</script>
<script src="{{ asset('assets/js/customizer.js') }}"></script>
<!-- Select2 js-->
<script src="{{ asset('assets/vendor/select/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/select.js') }}"></script>

<script src="{{ asset('assets/js/formvalidation.js') }}"></script>

<script src="{{ asset('assets/vendor/datatable/jquery.dataTables.min.js') }}" defer></script>

<!-- sweetalert js-->
<script src="{{ asset('assets/vendor/sweetalert/sweetalert.js') }}"></script>

<!-- custom js-->
<script src="{{ asset('js/custom-script.js') }}"></script>

@include('partials.messages')
<script>
    window.AppRoutes = {
        clients: "{{ route('clients') }}",
        clientDepartments: "{{ route('client.departments') }}",
        hierLevels: "{{ route('hier.levels') }}",
        orgHierDetail: "{{ route('org.hier.detail') }}",
        searchHierarchy: "{{ route('search.hierarchy') }}",
    };
</script>
@yield('script')
