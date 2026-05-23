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

<?php $__env->startSection('title', '設定'); ?>
<?php $__env->startSection('content-title', '設定'); ?>
<?php $__env->startSection('content'); ?>
    <div class="flex justify-center">
        <div class="w-3/5 max-w-4xl py-12 text-gray-600 space-y-8">

            
            <div class="border border-gray-400 rounded-lg px-6 py-4">
                <h2 class="text-xl">承認設定</h2>
                <div class="my-4">
                    <p>承認フローを切り替えることができます</p>
                    <p class="text-sm">※ 管理者による予約はすべて自動承認として扱われます</p>
                </div>

                <div class="space-y-2">
                    <div>
                        <p class="flex items-center gap-1 text-lg">
                            <?php if($setting->is_auto_approval == true): ?>
                                <i class="fa-regular fa-square-check"></i>
                            <?php else: ?>
                                <i class="fa-regular fa-square"></i>
                            <?php endif; ?>
                            <span>自動承認</span>
                        </p>
                        <p class="text-sm">※ 予約に空きがある場合は自動で予約が承認されます</p>
                    </div>

                    <div>
                        <p class="flex items-center gap-1 text-lg">
                            <?php if($setting->is_auto_approval == false): ?>
                                <i class="fa-regular fa-square-check"></i>
                            <?php else: ?>
                                <i class="fa-regular fa-square"></i>
                            <?php endif; ?>
                            <span>承認制</span>
                        </p>
                        <p class="text-sm">※ 管理者による承認が必要となります（管理者による予約は自動承認扱い）</p>
                    </div>

                </div>

            </div>

            
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'border',
                'border-gray-400',
                'rounded-lg',
                'px-6',
                'py-4',
                'text-gray-400' => $setting->is_auto_approval == true,
            ]); ?>">
                <h2 class="text-xl">承認条件</h2>
                <div class="my-4">
                    <p>指定の日数を超えた場合のみ承認制に切り替えることができます</p>
                    <p class="text-sm">※ 上記項目を「承認制」に設定する必要があります</p>
                </div>

                <div class="space-y-3">
                    <div>
                        <p class="flex items-center gap-1 text-lg">
                            <?php if($setting->approval_condition === 'all_approval'): ?>
                                <i class="fa-regular fa-square-check"></i>
                            <?php else: ?>
                                <i class="fa-regular fa-square"></i>
                            <?php endif; ?>
                            <span>すべて承認制</span>
                        </p>
                        <p class="text-sm">※ すべての予約は管理者による承認が必要となります</p>
                    </div>

                    <div class="space-y-1">
                        <div>
                            <p class="flex items-center gap-1 text-lg">
                                <?php if($setting->approval_condition === 'semi_approval'): ?>
                                    <i class="fa-regular fa-square-check"></i>
                                <?php else: ?>
                                    <i class="fa-regular fa-square"></i>
                                <?php endif; ?>
                                <span>日数指定</span>
                            </p>
                            <p class="text-sm">※ 指定日数を越える予約の場合のみ承認制とします</p>
                            <p class="text-sm">（指定日数に満たない予約は自動承認されます）</p>
                        </div>

                        <div
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses(['hidden' => $setting->approval_condition !== 'semi_approval']); ?>">
                            <p class="my-2">指定日数：
                                <span class="disabled-form inline-block w-16 text-center mx-2">
                                    <?php echo e($setting->approval_threshold_days); ?>

                                    <?php if(!$setting->approval_threshold_days): ?>
                                        &emsp;
                                    <?php endif; ?>
                                </span>
                                <span>日</span>
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <div class="flex justify-between mt-8">
                <a href="<?php echo e(route('admin.setting.edit')); ?>" class="w-full exe-btn px-4 py-1 text-center">設定変更する</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/setting/index.blade.php ENDPATH**/ ?>