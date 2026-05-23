<?php $__env->startSection('sidebar'); ?>
    <?php if (isset($component)) { $__componentOriginal43db47624ff7dc27c2a158eeb84930e1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43db47624ff7dc27c2a158eeb84930e1 = $attributes; } ?>
<?php $component = App\View\Components\Sidebars\AdminSidebar::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebars.admin-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Sidebars\AdminSidebar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43db47624ff7dc27c2a158eeb84930e1)): ?>
<?php $attributes = $__attributesOriginal43db47624ff7dc27c2a158eeb84930e1; ?>
<?php unset($__attributesOriginal43db47624ff7dc27c2a158eeb84930e1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43db47624ff7dc27c2a158eeb84930e1)): ?>
<?php $component = $__componentOriginal43db47624ff7dc27c2a158eeb84930e1; ?>
<?php unset($__componentOriginal43db47624ff7dc27c2a158eeb84930e1); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', '予約管理ページ'); ?>
<?php $__env->startSection('content-title', '予約管理ページ'); ?>
<?php $__env->startSection('content'); ?>
    <div class="flex flex-col items-center my-10">
        <div class="text-md block w-1/2 max-w-3xl space-y-4">

            <?php if($errors->has('status')): ?>
                <div class="text-red-500 border border-red-700 mb-8 text-center p-2 bg-red-100 rounded">
                    ※ <?php echo e($errors->first('status')); ?>

                </div>
            <?php endif; ?>

            <div>
                <span class="text-gray-600 mr-2">承認ステータス：</span>
                <?php if (isset($component)) { $__componentOriginal019797a6e9134ff39a32403f8081daa4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal019797a6e9134ff39a32403f8081daa4 = $attributes; } ?>
<?php $component = App\View\Components\StatusCard::resolve(['status' => ''.e($reservation->status).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\StatusCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal019797a6e9134ff39a32403f8081daa4)): ?>
<?php $attributes = $__attributesOriginal019797a6e9134ff39a32403f8081daa4; ?>
<?php unset($__attributesOriginal019797a6e9134ff39a32403f8081daa4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal019797a6e9134ff39a32403f8081daa4)): ?>
<?php $component = $__componentOriginal019797a6e9134ff39a32403f8081daa4; ?>
<?php unset($__componentOriginal019797a6e9134ff39a32403f8081daa4); ?>
<?php endif; ?>
            </div>

            <div>
                <p class="text-gray-600 mb-1">タイトル</p>
                <p class="w-full disabled-form"><?php echo e($reservation->title); ?></p>
            </div>

            <div>
                <p class="block text-gray-600 mb-1">予約日時</p>
                <div class="flex items-center mb-4">
                    <span class="inline-block disabled-form mr-1">
                        <?php echo e(substr($reservation->start, 0, 10)); ?>

                    </span>
                    <span class="inline-block disabled-form w-16 text-center mr-2">
                        <?php echo e(substr($reservation->start, 11, 2)); ?>

                    </span>
                    <span>時　から</span>
                </div>

                <div class="flex items-center mb-1">
                    <span class="inline-block disabled-form mr-1">
                        <?php echo e(substr($reservation->end, 0, 10)); ?>

                    </span>
                    <span class="inline-block disabled-form w-16 text-center mr-2">
                        <?php echo e(substr($reservation->end, 11, 2)); ?>

                    </span>
                    <span>時　まで</span>
                </div>
            </div>

            <div>
                <p class="block text-gray-600 mb-2">稼働時間</p>
                <div class="flex items-center">
                    <span class="inline-block disabled-form w-16 text-center">
                        <?php echo e(intdiv($reservation->run_time, 60)); ?>

                    </span>
                    <span class="px-2">時間</span>
                    <span class="inline-block disabled-form w-16 text-center">
                        <?php echo e($reservation->run_time % 60); ?>

                    </span>
                    <span class="px-2">分</span>
                </div>
            </div>

            <div>
                <p class="text-gray-600 mb-1">備考欄</p>
                <textarea disabled class="disabled-form text-sm w-full h-20"><?php echo e($reservation->comment); ?></textarea>
            </div>

            <form action="<?php echo e(route('admin.reservation.update', $reservation->id)); ?>" method="POST">
                <div class="flex justify-between gap-3 mt-8">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input type="hidden" name="start" value="<?php echo e($reservation->start); ?>">
                    <input type="hidden" name="end" value="<?php echo e($reservation->end); ?>">
                    <button type="submit" name="status" value="rejected"
                        class="w-1/2 text-sm text-center cancel-btn js-reject-confirm">拒否</button>
                    <button type="submit" name="status" value="approved" class="w-1/2 text-sm exe-btn">承認</button>
                </div>
            </form>
        </div>
    </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/reservation/edit.blade.php ENDPATH**/ ?>