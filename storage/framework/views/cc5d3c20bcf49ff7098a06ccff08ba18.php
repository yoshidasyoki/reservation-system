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

<?php $__env->startSection('title', 'メンテナンスページ'); ?>
<?php $__env->startSection('content-title', 'メンテナンス（履歴）'); ?>
<?php $__env->startSection('content'); ?>
    <div class="flex flex-col justify-center items-center h-full">

        <?php if(count($maintenanceRecodes) > 0): ?>
            <div class="w-7/8 lg:px-0 xl:w-4/5  max-w-5xl">
                <header class="flex text-left">
                    <p class="w-32 py-4 text-center">実施日</p>
                    <p class="flex-2 py-4 text-left">タイトル</p>
                    <p class="flex-2 py-4">分類</p>
                    <p class="flex-2 py-4">実施者</p>
                    <p class="flex-1 py-4 text-center">操作</p>
                </header>

                <?php $__currentLoopData = $maintenanceRecodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row => $maintenanceRecode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('admin.maintenance.show', $maintenanceRecode->id)); ?>">
                        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'flex',
                            'w-full',
                            'py-0.5',
                            'text-left',
                            'rounded',
                            'hover:bg-gray-300',
                            'bg-stone-200' => $row % 2 === 0,
                        ]); ?>">
                            <span
                                class="w-32 py-1.5 text-center truncate"><?php echo e($maintenanceRecode->maintenance_date->format('Y-m-d')); ?></span>
                            <span class="flex-2 py-1.5 truncate text-left"><?php echo e($maintenanceRecode->title); ?></span>
                            <span class="flex-2 py-1.5 truncate"><?php echo e($maintenanceRecode->maintenanceCategory->name); ?></span>
                            <span class="flex-2 py-1.5 text-left truncate"><?php echo e($maintenanceRecode->user->name); ?></span>
                            <span class="flex-1 py-1.5 truncate flex justify-center items-center gap-3">

                                <form action="<?php echo e(route('admin.maintenance.edit', $maintenanceRecode->id)); ?>">
                                    <button type="submit">
                                        <i class="fa-regular fa-pen-to-square cursor-pointer"></i>
                                    </button>
                                </form>

                                <form action="<?php echo e(route('admin.maintenance.destroy', $maintenanceRecode->id)); ?>"
                                    method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="js-cancel-confirm">
                                        <i class="fa-regular fa-trash-can cursor-pointer"></i>
                                    </button>
                                </form>
                            </span>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php for($row = count($maintenanceRecodes); $row < $maintenanceRecodes->perPage(); $row++): ?>
                    <div class="flex w-full my-1">
                        <span class="w-full py-1.5">&nbsp;</span>
                    </div>
                <?php endfor; ?>
            </div>

            <div class="m-8">
                <?php echo e($maintenanceRecodes->links()); ?>

            </div>
        <?php else: ?>
            <p class="text-xl text-gray-600">メンテナンス履歴はありません</p>
        <?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/maintenance/index.blade.php ENDPATH**/ ?>