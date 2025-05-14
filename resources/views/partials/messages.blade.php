@if(session('success'))
    <script>
        window.successMessage = @json(session('success'));
    </script>
@endif

@if(session('error'))
    <script>
        window.errorMessage = @json(session('error'));
    </script>
@endif

@if(session('warning'))
    <script>
        window.warningMessage = @json(session('warning'));
    </script>
@endif
