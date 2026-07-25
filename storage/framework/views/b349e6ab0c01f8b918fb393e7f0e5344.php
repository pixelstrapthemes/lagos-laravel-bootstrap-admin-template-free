<ol class="dd-list">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $childs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <li class="dd-item dd3-item <?php echo e(isset($cat) && $cat->id == $child->id ? 'active' : ''); ?>" data-id="<?php echo e($child->id); ?>">
            <div class="dd-handle dd3-handle">
                <svg>
                    <use href="<?php echo e(asset('assets/svg/icon-sprite.svg#arrow-four')); ?>"></use>
                </svg>Drag</div>
            <div class="dd3-content"><?php echo e(ucfirst($child->name)); ?>

                <form method="POST" action="<?php echo e(route('admin.category.destroy', $child->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <input name="_method" type="hidden" value="DELETE">

                    <a href="#confirmationModal<?php echo e($child->id); ?>" data-bs-toggle="modal" class="delete-svg">
                        <i data-feather="trash-2" class="remove-icon delete-confirmation"></i>
                    </a>

                    <a href="<?php echo e(route('admin.category.edit', [$child->id])); ?>" class="edit-icon"><i data-feather="edit"></i></a>
                    
                    <!-- Delete Confirmation -->
                    <div class="modal fade" id="confirmationModal<?php echo e($child->id); ?>" tabindex="-1" role="dialog"
                        aria-labelledby="confirmationModalLabel<?php echo e($child->id); ?>" aria-hidden="true">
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
                                    <form action="<?php echo e(route('admin.category.destroy', $child->id)); ?>" method="post">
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
        </li>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($child->childs)): ?>
            <?php echo $__env->make('admin.category.childs', ['childs' => $child->childs], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</ol>
<?php /**PATH /home/webiotspc/Videos/Lagos-bootstrap-free/Lagos-bootstrap-free/resources/views/admin/category/childs.blade.php ENDPATH**/ ?>