<?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-title'); ?>
    <h4>Sample Page</h4>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb-items'); ?>
    <li class="breadcrumb-item f-w-400">Pages</li>
    <li class="breadcrumb-item f-w-400 active">Sample Page</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main_content'); ?>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Sample Card</h4>
                        <p class="f-m-light mt-1">Here you can enter a sub-title for your card.</p>
                    </div>
                    <div class="card-body">
                        <p><strong>Web Design Trends: </strong> Stay up-to-date with the latest trends in web design, such
                            as the use of animations, micro-interactions, dark mode, and unique navigation techniques.Keep
                            your website's navigation simple and intuitive, allowing users to find what they need easily
                            without overwhelming them with options.</p>
                        <p><strong>Design Tools: </strong> Information on popular design software like Adobe Photoshop,
                            Sketch, Figma, or Adobe XD, along with tips and tricks for efficient workflow and
                            collaboration.Compress and optimize images to improve website loading speed and overall
                            performance, providing a better user experience.</p>
                        <p><strong>Front-End Development: </strong> A basic understanding of HTML, CSS, and JavaScript can
                            enhance your web design skills, enabling you to create interactive and dynamic elements.Ensure
                            sufficient contrast between text and background colors to enhance readability and accessibility,
                            especially for users with visual impairments.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.simple.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/webiotspc/Documents/lagos-laravel-bootstrap-admin-template-free/lagos-laravel-bootstrap-admin-template-free/resources/views/sample_page.blade.php ENDPATH**/ ?>