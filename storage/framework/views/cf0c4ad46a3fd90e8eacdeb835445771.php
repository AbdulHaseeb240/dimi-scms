


<?php $__env->startSection('title', 'Roles List'); ?>
<?php $__env->startSection('heading', 'Role List'); ?>
<?php $__env->startSection('css'); ?>
<!-- Data Table css-->
<link href="<?php echo e(asset('assets/vendor/datatable/jquery.dataTables.min.css')); ?>" rel="stylesheet" type="text/css">
<style>
    .form-check-size .form-check-inline .check-size {
        width: 50px;
        height: 25px;
        margin-top: 0;
    }
</style>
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

                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table class="display app-data-table default-data-table" id="example">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 90%;">Name</th>
                                        <th style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e(++$key); ?></td>
                                        <td><?php echo e($val->name); ?></td>
                                        <td><a href="<?php echo e(route('roles.edit', $val->id)); ?>"><i class="fa fa-edit"></i></a></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Default Datatable end -->
        </div>
        <!-- Data Table end -->
    </div>
</main>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<!-- latest jquery-->
<script src="<?php echo e(asset('assets/vendor/datatable/jquery-3.5.1.js')); ?>"></script>
<!-- latest jquery-->
<script src="<?php echo e(asset('assets/vendor/datatable/jquery.dataTables.min.js')); ?>"></script>

<script src="<?php echo e(asset('assets/js/data_table.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\new-jadool\resources\views/roles/list.blade.php ENDPATH**/ ?>