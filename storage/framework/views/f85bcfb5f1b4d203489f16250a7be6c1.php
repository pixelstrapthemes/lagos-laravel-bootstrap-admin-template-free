<?php $__env->startSection('css'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/vendors/datatables.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-title'); ?>
<h4>Blogs</h4>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-items'); ?>
<li class="breadcrumb-item f-w-400">Laravel Example</li>
<li class="breadcrumb-item f-w-400 active">Blogs</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main_content'); ?>
<?php use \App\Helpers\Helpers; ?>
<?php
$settings = Helpers::getSettingPageContent();
?>
<!-- Container-fluid starts -->
<div class="container-fluid">
    <div class="row">
        <div class="col-xxl-6 box-col-12">
            <div class="card blog-management">
                <div class="card-body bg-primary">
                    <div class="blog-card">
                        <div class="blog-card-content">
                            <h5>Good day, <?php echo e(\Illuminate\Support\Str::title(Auth::user()->first_name ?? '')); ?> <?php echo e(\Illuminate\Support\Str::title(Auth::user()->last_name ?? '')); ?></h5>
                            <p>Welcome to the <?php echo e($settings['general']['site_name']); ?> ! We are glad that you have visited our dashboard.</p>
                            <div class="divider-h-line"></div>
                            <div class="d-flex">
                                <div class="blog-tags">
                                    <div class="tags-icon">
                                        <img src="<?php echo e(asset('assets/images/dashboard/icon/graph.png')); ?>" alt="Ticket-star">
                                    </div>
                                    <div class="tag-details">
                                        <h2 class="total-num counter"><?php echo e(sprintf("%02d",\App\Models\Category::all()->count())); ?></h2>
                                        <p>Total Categories</p>
                                    </div>
                                </div>
                                <div class="blog-tags">
                                    <div class="tags-icon">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#tags')); ?>"></use>
                                        </svg>
                                    </div>
                                    <div class="tag-details">
                                        <h2 class="total-num counter"><?php echo e(sprintf("%02d",\App\Models\Tag::all()->count())); ?></h2>
                                        <p>Total Tags</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="blog-card-image">
                            <img src="<?php echo e(asset('assets/images/blog-management.png')); ?>" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 box-col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="btn-light1-primary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-primary">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#stroke-blog')); ?>"></use>
                                        </svg>
                                    </div>
                                    <p>Blog</p>
                                    <a href="<?php echo e(route('admin.blog.create')); ?>" class="btn btn-primary"><?php echo e(__('Add Blog')); ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4 tag-card">
                            <div class="btn-light1-secondary b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-secondary">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#tags')); ?>"></use>
                                        </svg>
                                    </div>
                                    <p>Tag</p>
                                    <a href="<?php echo e(route('admin.tag.create')); ?>" class="btn btn-secondary"><?php echo e(__('Add Tag')); ?></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="btn-light1-warning b-r-15">
                                <div class="upcoming-box">
                                    <div class="upcoming-icon bg-warning">
                                        <svg class="stroke-icon">
                                            <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#toggle-icon')); ?>"></use>
                                        </svg>
                                    </div>
                                    <p>Category</p>
                                    <a href="<?php echo e(route('admin.category.index')); ?>" class="btn btn-warning"><?php echo e(__('Add Category')); ?></a>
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
</div>
<!-- Container-fluid Ends -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- calendar js -->
<script src="<?php echo e(asset('assets/js/datatable/datatables/jquery.dataTables.min.js')); ?>"></script>
<?php echo $dataTable->scripts(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.simple.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/admin/blog/index.blade.php ENDPATH**/ ?>