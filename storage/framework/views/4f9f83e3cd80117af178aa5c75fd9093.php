<!--customizer-->
<div id="customizer"></div>
<!-- Loader HTML -->
<?php echo $__env->make('partials.loader', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- latest jquery-->
<script src="<?php echo e(asset('assets/js/jquery-3.6.3.min.js')); ?>"></script>

<!-- Simple bar js-->
<script src="<?php echo e(asset('assets/vendor/simplebar/simplebar.js')); ?>"></script>

<!-- phosphor js -->
<script src="<?php echo e(asset('assets/vendor/phosphor/phosphor.js')); ?>"></script>

<!-- Bootstrap js-->
<script src="<?php echo e(asset('assets/vendor/bootstrap/bootstrap.bundle.min.js')); ?>"></script>

<!-- App js-->
<script src="<?php echo e(asset('assets/js/script.js')); ?>"></script>

<!-- Customizer js-->
<script src="<?php echo e(asset('assets/js/customizer.js')); ?>"></script>
<script>
    $(document).ajaxStart(function() {
        $('#loader').show(); // jab AJAX request start ho
    });

    $(document).ajaxStop(function() {
        $('#loader').hide(); // jab saari AJAX request complete ho jaye
    });
</script>
<?php echo $__env->yieldContent('script'); ?><?php /**PATH C:\wamp64\www\new-jadool\resources\views/partials/script.blade.php ENDPATH**/ ?>