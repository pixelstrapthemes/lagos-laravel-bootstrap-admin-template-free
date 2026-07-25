<div class="form theme-form">
    <div class="mb-3">
        <label class="form-label" for="">Tag Name<span class="text-danger">*</span></label>
        <input class="form-control" type="text" value="<?php echo e(isset($tag->name) ? $tag->name : old('name')); ?>" placeholder="Enter Tag Name" name="name">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <span class="text-danger">
            <strong><?php echo e($message); ?></strong>
        </span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label" for="">Description</label>
        <textarea class="form-control theme-scrollbar" name="description" placeholder="Enter Description"><?php echo e(isset($tag->description) ? $tag->description : old('description')); ?></textarea>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <span class="text-danger">
            <strong><?php echo e($message); ?></strong>
        </span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label" for="">Status<span class="text-danger">*</span></label>
        <div class="d-flex flex-column-reverse">
            <select class="form-select status-placeholder" name="status">
                <option value="" selected disabled hidden></option>
                <option value="1" <?php if(isset($tag->status)): ?> <?php if('1' == $tag->status): ?> selected <?php endif; ?>
                    <?php endif; ?> <?php if(old('status') == '1'): ?> selected <?php endif; ?>><?php echo e(__('Active')); ?>

                </option>
                <option value="0" <?php if(isset($tag->status)): ?> <?php if('0' == $tag->status): ?> selected <?php endif; ?>
                    <?php endif; ?> <?php if(old('status') == '0'): ?> selected <?php endif; ?>><?php echo e(__('Deactive')); ?>

                </option>
            </select>
        </div>
    </div>

    <div class="mt-3 text-end">
        <button type="submit" class="btn btn-primary spinner-btn"><?php echo e(__('Save')); ?></button>
    </div>
</div><?php /**PATH /home/webiotspc/Videos/Lagos-bootstrap-free/Lagos-bootstrap-free/resources/views/admin/tag/fields.blade.php ENDPATH**/ ?>