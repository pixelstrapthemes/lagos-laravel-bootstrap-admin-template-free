<footer class="landing-footer section-space light-bg" id="footer">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="footer-contain"><img class="img-fluid" src="<?php echo e(asset($content['footer']['logo'])); ?>" alt="">
                    <h2><?php echo e($content['footer']['text']); ?></h2>
                    <ul class="star-rate">
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                        <li><i class="fa fa-star font-warning"></i></li>
                    </ul>
                    <div class="btn-footer">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($content['footer']['left_btn_text'])): ?>
                            <a class="btn btn-lg btn-primary" target="_blank"
                                href="<?php echo e($content['footer']['left_btn_url']); ?>" data-bs-original-title=""
                                title=""><?php echo e($content['footer']['left_btn_text']); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($content['footer']['middle_btn_text'])): ?>
                            <a class="btn btn-lg btn-secondary" target="_blank"
                                href="<?php echo e($content['footer']['middle_btn_url']); ?>" data-bs-original-title=""
                                title=""><?php echo e($content['footer']['middle_btn_text']); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($content['footer']['right_btn_text'])): ?>
                            <a class="btn btn-lg btn-success" target="_blank"
                                href="<?php echo e($content['footer']['right_btn_url']); ?>" data-bs-original-title=""
                                title=""><?php echo e($content['footer']['right_btn_text']); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/frontend/layouts/footer.blade.php ENDPATH**/ ?>