<?php $__env->startSection('css'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/datatables.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-title'); ?>
<h4>Users</h4>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-items'); ?>
<li class="breadcrumb-item f-w-400">Laravel Example</li>
<li class="breadcrumb-item f-w-400 active">Users</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main_content'); ?>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-2 col-lg-4 box-col-4">
            <div class="card user-management">
                <div class="card-body bg-primary">
                    <div class="blog-card p-0">
                        <div class="blog-card-content">
                            <div class="blog-tags">
                                <div class="tags-icon">
                                    <svg class="stroke-icon">
                                        <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#stroke-task')); ?>"></use>
                                    </svg>
                                </div>
                                <div class="tag-details">
                                    <h2 class="total-num counter"><?php echo e(sprintf("%02d",Spatie\Permission\Models\Role::where('system_reserve',false)->count())); ?></h2>
                                    <p>Total Roles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-lg-8 box-col-8">
            <div class="card">
                <div class="card-header">
                    <h4>Total Users by Role</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="total-num counter">
                                <?php
                                $roles= Spatie\Permission\Models\Role::where('system_reserve',false)->latest()->take(7)->get();
                                ?>
                                <div class="d-flex by-role theme-scrollbar">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div>
                                        <div class="total-user bg-light-primary">
                                            <h5> <?php echo e($role->name); ?> </h5>
                                            <span class="total-num counter"><?php echo e(sprintf("%02d",$role->users->count())); ?></span>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 box-col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="btn-light1-primary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-primary">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#user-plus')); ?>"></use>
                                        </svg>
                                    </div>
                                    <p>User</p>
                                    <a href="<?php echo e(route('admin.user.create')); ?>" class="btn btn-primary"><?php echo e(__('Add User')); ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 tag-card">
                            <div class="btn-light1-secondary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-secondary">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#stroke-form')); ?>"></use>
                                        </svg>
                                    </div>
                                    <p>Role</p>
                                    <a href="<?php echo e(route('admin.role.create')); ?>" class="btn btn-secondary"><?php echo e(__('Add Role')); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive theme-scrollbar">
                    <?php echo $dataTable->table(); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- calendar js-->
<script src="<?php echo e(asset('assets/js/datatable/datatables/jquery.dataTables.min.js')); ?>"></script>
<?php echo $dataTable->scripts(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.simple.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/admin/user/index.blade.php ENDPATH**/ ?>