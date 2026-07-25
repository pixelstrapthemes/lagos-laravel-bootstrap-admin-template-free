<div class="cf nestable-lists">
    <div class="dd" id="nestable3">
        <ol class="dd-list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($categories)): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <li class="dd-item dd3-item <?php echo e(isset($cat) && $cat->id == $category->id ? 'active' : ''); ?>"
                        data-id="<?php echo e($category->id); ?>">
                        <div class="dd-handle dd3-handle">
                            <svg>
                                <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#arrow-four')); ?>"></use>
                            </svg>
                            Drag</div>
                        <div class="dd3-content"><?php echo e(ucfirst($category->name)); ?>

                            <form method="POST" action="<?php echo e(route('admin.category.destroy', $category->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <a href="#confirmationModal<?php echo e($category->id); ?>" data-bs-toggle="modal"
                                    class="delete-svg">
                                    <i data-feather="trash-2" class="remove-icon delete-confirmation"></i>
                                </a>

                                <a href="<?php echo e(route('admin.category.edit', [$category->id])); ?>" class="edit-icon"><i
                                        data-feather="edit"></i></a>

                                <!-- Delete Confirmation -->
                                <div class="modal fade" id="confirmationModal<?php echo e($category->id); ?>" tabindex="-1" role="dialog"
                                    aria-labelledby="confirmationModalLabel<?php echo e($category->id); ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Confirm delete</h4>
                                                <button class="btn-close py-0" type="button" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h4 class="mb-3"> Are you sure want to delete?</h4>
                                                <p>This item will be permanently deleted. You can't undo this action.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form action="<?php echo e(route('admin.category.destroy', $category->id)); ?>" method="post">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('delete'); ?>
                                                    <button class="btn btn-primary" data-bs-dismiss="modal"
                                                        type="button"><?php echo e(__('Close')); ?></button>
                                                    <button class="btn btn-danger delete spinner-btn"
                                                        type="submit"><?php echo e(__('Delete')); ?></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$category?->childs?->isEmpty()): ?>
                            <?php echo $__env->make('admin.category.childs', ['childs' => $category->childs], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="no-data-detail text-center">
                        <img class="img-lg" src="<?php echo e(asset('assets/svg/no-data-holder.svg')); ?>" alt="no-data">
                        <div class="data-not-found">
                            <span>No Category Found</span>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ol>
    </div>
</div>
<?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/admin/category/list.blade.php ENDPATH**/ ?>