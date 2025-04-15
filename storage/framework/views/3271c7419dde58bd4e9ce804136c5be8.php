

<?php $__env->startSection('title', 'Role Form'); ?>
<?php $__env->startSection('heading', 'Role Create'); ?>
<?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
<main>
    <div class="container-fluid">
        <!-- Breadcrumb start -->
        <?php echo $__env->make('partials.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Breadcrumb end -->

        <!-- Data Table start -->
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form id="form" method="POST" action="<?php echo e(route('roles.update', $role->id)); ?>" class="needs-validation">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label" for="role_name">Role Name:</label>
                                    <input type="text" class="form-control" readonly value="<?php echo e($role->name); ?>">
                                </div>
                            </div>

                            <div class="accordion app-accordion accordion-secondary mt-3" id="permissionAccordion">
                                <?php $__currentLoopData = $permission; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="accordion-item mb-2">

                                    <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-2">
                                        <div class="form-check m-0">
                                            <input type="checkbox"
                                                class="form-check-input parent-checkbox"
                                                value="<?php echo e($parent->id); ?>"
                                                data-parent="<?php echo e($parent->id); ?>"
                                                name="permission[]"
                                                <?php echo e(in_array($parent->id, $rolePermissions) ? 'checked' : ''); ?>>
                                            <label class="form-check-label fw-semibold"><?php echo e($parent->ur_name); ?></label>
                                        </div>

                                        <?php if($parent->children->count()): ?>
                                        <button class="btn btn-sm btn-light" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse<?php echo e($parent->id); ?>"
                                            aria-expanded="false"
                                            aria-controls="collapse<?php echo e($parent->id); ?>">
                                            <i class="fa-solid fa-angle-down fa-fw"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>

                                    <?php if($parent->children->count()): ?>
                                    <div id="collapse<?php echo e($parent->id); ?>" class="accordion-collapse collapse" data-bs-parent="#permissionAccordion">
                                        <div class="accordion-body">
                                            <?php $__currentLoopData = $parent->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="form-check ms-3">
                                                <input class="form-check-input child-checkbox"
                                                    type="checkbox"
                                                    name="permission[]"
                                                    value="<?php echo e($child->id); ?>"
                                                    data-parent="<?php echo e($parent->id); ?>"
                                                    <?php echo e(in_array($child->id, $rolePermissions) ? 'checked' : ''); ?>>
                                                <label class="form-check-label"><?php echo e($child->ur_name); ?></label>
                                            </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <div class="card-footer text-center mt-3">
                                <button class="btn btn-primary" type="submit">Submit form</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php $__env->stopSection(); ?>



<?php $__env->startSection('script'); ?>
<script src="<?php echo e(asset('assets/js/formvalidation.js')); ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const parentCheckboxes = document.querySelectorAll('.parent-checkbox');

        parentCheckboxes.forEach(parent => {
            parent.addEventListener('change', function() {
                const parentId = this.getAttribute('data-parent');
                const children = document.querySelectorAll('.child-checkbox[data-parent="' + parentId + '"]');
                children.forEach(child => {
                    child.checked = this.checked;
                });
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\new-jadool\resources\views/roles/edit.blade.php ENDPATH**/ ?>