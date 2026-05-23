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

<?php $__env->startSection('title', '管理者トップページ'); ?>
<?php $__env->startSection('content-title', '管理者トップページ'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex justify-center">
        <div class="w-4/5 xl:w-2/3 mt-12 max-w-5xl">
            <h2 class="text-2xl">お知らせ</h2>

            <div class="my-8">
                <h3 class="text-lg">予約管理</h3>
                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'my-4',
                    'border',
                    'rounded',
                    'px-8',
                    'py-4',
                    'border-gray-400' => count($pendingReservations) == 0,
                    'border-amber-500' => count($pendingReservations) > 0,
                ]); ?>">
                    <?php if(count($pendingReservations) > 0): ?>
                    <p>
                        <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                        <span class="text-amber-600">予約の承認を実施してください</span>
                    </p>

                        <?php $__currentLoopData = $pendingReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pendingReservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('admin.reservation.edit', $pendingReservation->id)); ?>"
                                class="py-0.5 flex gap-4 w-full">
                                <span class="text-gray-500 whitespace-nowrap">
                                    <?php echo e($pendingReservation->updated_at->format('Y/m/d H:i')); ?>

                                </span>
                                <p class="truncate hover:underline"><?php echo e($pendingReservation->user->name); ?>さんより承認依頼が入りました</p>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php elseif(count($pendingReservations) === 0): ?>
                        <p class="text-gray-500">タスクは現在ありません</p>
                    <?php endif; ?>
                </div>
            </div>

            <?php
                $isOver = false;
                if ($nozzleReplace['status'] === 'over' || $regularCheck['status'] === 'over') {
                    $isOver = true;
                }
            ?>

            <div class="my-8">
                <h3 class="text-lg">メンテナンス管理</h3>
                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'my-4',
                    'border',
                    'rounded',
                    'px-6',
                    'py-4',
                    'border-gray-400',
                    'border-red-500' => $isOver,
                    'bg-red-50' => $isOver,
                ]); ?>">

                    <div class="flex text-gray-600 gap-1">
                        <p>定期点検　：</p>
                        <?php if($regularCheck['status'] === 'near'): ?>
                            <a href="<?php echo e(route('admin.maintenance.checklist')); ?>">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span class="text-amber-600 hover:underline">定期点検の実施を推奨します</span>
                            </a>
                        <?php elseif($regularCheck['status'] === 'over'): ?>
                            <a href="<?php echo e(route('admin.maintenance.checklist')); ?>">
                                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                                <span class="text-red-500 hover:underline">定期点検を実施してください</span>
                            </a>
                        <?php elseif($regularCheck['status'] === 'ok'): ?>
                            <p class="text-gray-600">現在お知らせはありません</p>
                        <?php endif; ?>
                    </div>

                    <div class="flex text-gray-600 gap-1">
                        <p>ノズル交換：</p>
                        <?php if($nozzleReplace['status'] === 'near'): ?>
                            <a href="<?php echo e(route('admin.maintenance.checklist')); ?>">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span class="text-amber-600 hover:underline">ノズルの交換を推奨します</span>
                            </a>
                        <?php elseif($nozzleReplace['status'] === 'over'): ?>
                            <a href="<?php echo e(route('admin.maintenance.checklist')); ?>">
                                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                                <span class="text-red-500 hover:underline">ノズルの交換を実施してください</span>
                            </a>
                        <?php elseif($nozzleReplace['status'] === 'ok'): ?>
                            <p class="text-gray-600">現在お知らせはありません</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/home/index.blade.php ENDPATH**/ ?>