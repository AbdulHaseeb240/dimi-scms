<!--customizer-->
<div id="customizer"></div>
<!-- Loader HTML -->
@include('partials.loader')

<!-- latest jquery-->
<script src="{{asset('assets/js/jquery-3.6.3.min.js')}}"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
<!-- Simple bar js-->
<script src="{{asset('assets/vendor/simplebar/simplebar.js')}}"></script>

<!-- phosphor js -->
<script src="{{asset('assets/vendor/phosphor/phosphor.js')}}"></script>

<!-- Bootstrap js-->
<script src="{{asset('assets/vendor/bootstrap/bootstrap.bundle.min.js')}}"></script>

<!-- App js-->
<script src="{{asset('assets/js/script.js')}}"></script>

<!-- Customizer js-->
<script src="{{asset('assets/js/customizer.js')}}"></script>
<script src="{{asset('js/custom-script.js')}}"></script>

<<<<<<< HEAD
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@include('partials.messages')

@yield('script')

<script>

    $(document).ajaxStart(function () {
        $('#loader').show(); // jab AJAX request start ho
    });

    $(document).ajaxStop(function () {
        $('#loader').hide(); // jab saari AJAX request complete ho jaye
    });
</script>
=======
<!-- jQuery Include Karein (Select2 ke liye zaroori hai) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS -->

<!-- Select2 JS -->


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@yield('script')
>>>>>>> 0ddf5fb79d6afeda7eec5b2a4415fb3d1f718461
