<header>
    <nav class="navbar navbar-b navbar-dark navbar-trans navbar-expand-xl fixed-top nav-padding" id="sidebar-menu"><a
            class="navbar-brand p-0" href="#"><img class="img-fluid"
                src="<?php echo e(asset($content['header']['logo'])); ?>" alt=""></a>
        <div class="navbar-collapse justify-content-center collapse hidenav" id="navbarDefault">
            <ul class="navbar-nav navbar_nav_modify" id="scroll-spy">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($content['header']['menus'])): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $content['header']['menus'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="#<?php echo e(strtolower($menu)); ?>"><?php echo e($menu); ?></a>
                </li>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p>not found</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($content['header']['links']['text1'] != null && $content['header']['links']['url1'] != null): ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo e($content['header']['links']['url1']); ?>"
                        target="_blank"><?php echo e($content['header']['links']['text1']); ?></a></li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($content['header']['links']['text2'] != null && $content['header']['links']['url2'] != null): ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo e($content['header']['links']['url2']); ?>"
                        target="_blank"><?php echo e($content['header']['links']['text2']); ?></a></li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($content['header']['btn_url'] != null && $content['header']['btn_text'] != null): ?>
        <div class="buy-btn ms-auto"><a class="nav-link js-scroll" href="<?php echo e($content['header']['btn_url']); ?>"
                target="_blank"><span><?php echo e($content['header']['btn_text']); ?></span><i class="fa fa-shopping-cart"></i></a></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::check()): ?>
        <div class="buy-btn">
            <a class="nav-link js-scroll" href="<?php echo e(route('admin.default_dashboard')); ?>"
                target="_blank"><span>Dashboard</span><i class="fa fa-home"></i></a>
        </div>
        <?php else: ?>
        <div class="buy-btn">
            <a class="nav-link js-scroll" href="<?php echo e(route('login')); ?>" target="_blank"><span>Login</span><i class="fa fa-sign-in"></i></a>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <button class="navbar-toggler navabr_btn-set custom_nav ms-2" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarDefault" aria-controls="navbarDefault" aria-expanded="false"
            aria-label="Toggle navigation"><span></span><span></span><span></span></button>
    </nav>
</header><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/frontend/layouts/header.blade.php ENDPATH**/ ?>