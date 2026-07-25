<?php $__env->startSection('css'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/datatables.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-title'); ?>
<h4>Roles</h4>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-items'); ?>
<li class="breadcrumb-item f-w-400">Laravel Example</li>
<li class="breadcrumb-item f-w-400 active">Roles</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main_content'); ?>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-6 box-col-6">
            <div class="card role-management">
                <div class="card-body bg-primary">
                    <div class="blog-card">
                        <div class="blog-card-content">
                            <div class="role-details">
                                <div class="role-profile">
                                    <?php
                                    $image = Auth::user()->getFirstMedia('image');
                                    ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($image)): ?>
                                    <img src="<?php echo e($image->getUrl()); ?>" alt="Ticket-star">
                                    <?php else: ?>
                                    <img src="<?php echo e(asset('assets/images/avtar/3.jpg')); ?>" alt="Ticket-star">
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="role-profile-details">
                                    <h3>Welcome back <?php echo e(\Illuminate\Support\Str::title(Auth::user()->first_name ?? '')); ?> <?php echo e(\Illuminate\Support\Str::title(Auth::user()->last_name ?? '')); ?>!</h3>
                                </div>
                            </div>
                            <div class="divider-h-line"></div>
                            <div class="blog-tags">
                                <div class="tags-icon">
                                    <svg class="stroke-icon">
                                        <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#multi-user')); ?>"></use>
                                    </svg>
                                </div>
                                <div class="tag-details">
                                    <h2 class="total-num counter"><?php echo e(sprintf("%02d",\App\Models\User::where('system_reserve',false)->count())); ?></h2>
                                    <p>Total Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="blog-card-image">
                            <img src="<?php echo e(asset('assets/images/user-management.png')); ?>" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 box-col-6">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="btn-light1-primary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-primary">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#stroke-form')); ?>"></use>
                                        </svg>
                                    </div>
                                    <p>Role</p>
                                    <a href="<?php echo e(route('admin.role.create')); ?>" class="btn btn-primary"><?php echo e(__('Add Role')); ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 tag-card">
                            <div class="btn-light1-secondary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-secondary">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#user-plus')); ?>"></use>
                                        </svg>
                                    </div>
                                    <p>User</p>
                                    <a href="<?php echo e(route('admin.user.create')); ?>" class="btn btn-secondary"><?php echo e(__('Add User')); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Zero Configuration  Starts-->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body row">
                <div class="table-responsive theme-scrollbar">
                    <?php echo $dataTable->table(); ?>

                </div>
            </div>
        </div>
        <!-- Zero Configuration  Ends-->
    </div>
</div>
<!-- Container-fluid Ends-->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- calendar js-->
<script src="<?php echo e(asset('assets/js/datatable/datatables/jquery.dataTables.min.js')); ?>"></script>
<?php echo $dataTable->scripts(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.simple.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/admin/role/index.blade.php ENDPATH**/ ?>