 <div class="row m-1">
     <div class="col-12">
         <?php if($errors->any()): ?>
         <div class="alert alert-danger dark alert-dismissible fade show" role="alert" id="flashmessage">
             <ul class="mb-0">
                 <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                 <li><?php echo e($error); ?></li>
                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             </ul>
             <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
         </div>
         <?php endif; ?>

         <div id="flashMessageContainer"></div>
     </div>
     <div class="col-12">
         <h4 class="main-title"><?php echo $__env->yieldContent('heading'); ?></h4>
         <ul class="app-line-breadcrumbs mb-3">
             <li class="">
                 <a class="f-s-14 f-w-500" href="#">
                     <span>
                         <i class="ph-duotone  ph-newspaper f-s-16"></i> Other Pages
                     </span>
                 </a>
             </li>
             <li class="active">
                 <a class="f-s-14 f-w-500" href="#"><?php echo $__env->yieldContent('heading'); ?></a>
             </li>
         </ul>
     </div>
 </div><?php /**PATH C:\wamp64\www\new-jadool\resources\views/partials/breadcrumb.blade.php ENDPATH**/ ?>