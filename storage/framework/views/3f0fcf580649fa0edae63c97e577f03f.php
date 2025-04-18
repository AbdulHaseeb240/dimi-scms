<!--font-awesome-css-->
<link href="<?php echo e(asset('/assets/vendor/fontawesome/css/all.css')); ?>" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">

<!-- iconoir icon css  -->
<link href="<?php echo e(asset('assets/vendor/ionio-icon/css/iconoir.css')); ?>" rel=" stylesheet">

<!-- tabler icons-->
<link href="<?php echo e(asset('assets/vendor/tabler-icons/tabler-icons.css')); ?>" rel=" stylesheet" type="text/css">

<!--animation-css-->
<link href="<?php echo e(asset('assets/vendor/animation/animate.min.css')); ?>" rel=" stylesheet">

<!--flag Icon css-->
<link href="<?php echo e(asset('assets/vendor/flag-icons-master/flag-icon.css')); ?>" rel=" stylesheet" type="text/css">

<!-- Bootstrap css-->
<link href="<?php echo e(asset('assets/vendor/bootstrap/bootstrap.min.css')); ?>" rel=" stylesheet" type="text/css">

<!-- simplebar css-->
<link href="<?php echo e(asset('assets/vendor/simplebar/simplebar.css')); ?>" rel=" stylesheet" type="text/css">

<!-- App css-->
<link href="<?php echo e(asset('assets/css/style.css')); ?>" rel=" stylesheet" type="text/css">

<!-- Responsive css-->
<link href="<?php echo e(asset('assets/css/responsive.css')); ?>" rel=" stylesheet" type="text/css">
<style>
    #loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.7);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .loader-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        color: #333;
        direction: rtl;
        /* For Arabic-style alignment */
    }

    .spinner {
        border: 6px solid #f3f3f3;
        border-top: 6px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>
<?php echo $__env->yieldContent('css'); ?><?php /**PATH C:\wamp64\www\new-jadool\resources\views/partials/css.blade.php ENDPATH**/ ?>