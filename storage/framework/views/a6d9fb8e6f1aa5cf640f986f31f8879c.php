<nav>
    <div class="app-logo">
        <a class="logo d-inline-block" href="#">
            <img alt="logo" src="<?php echo e(asset('assets/images/logo/1.png')); ?>">
        </a>
        <span class="bg-light-primary toggle-semi-nav">
            <i class="ti ti-chevrons-right f-s-20"></i>
        </span>
    </div>


    <div class="app-nav" id="app-simple-bar">
        <ul class="main-nav p-0 mt-2">
            <?php $__currentLoopData = $menuItems->whereNull('parent_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php
                            $children = $menuItems->where('parent_id', $parent->id);
                        ?>

                        <?php if($children->count()): ?>
                            
                            <li>
                                <a data-bs-toggle="collapse" href="#menu-<?php echo e($parent->id); ?>" aria-expanded="false">
                                    <i class="<?php echo e($parent->icon ?? 'iconoir-grid'); ?>"></i>
                                    <?php echo e($parent->title); ?>

                                </a>
                                <ul class="collapse" id="menu-<?php echo e($parent->id); ?>">
                                    <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <a href="<?php echo e(route($child->route)); ?>">
                                                <?php echo e($child->title); ?>

                                            </a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </li>
                        <?php else: ?>
                            
                            <li class="no-sub">
                                <a href="<?php echo e($parent->route ? route($parent->route) : '#'); ?>">
                                    <i class="<?php echo e($parent->icon ?? 'iconoir-view-grid'); ?>"></i>
                                    <?php echo e($parent->title); ?>

                                </a>
                            </li>
                        <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
</nav><?php /**PATH C:\wamp64\www\new-jadool\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>