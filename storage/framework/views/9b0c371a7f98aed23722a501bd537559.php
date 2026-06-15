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
<?php $__env->startSection('content-title', 'メンテナンス（チェックリスト）'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex justify-center">
        <div class="my-12 space-y-6 w-5/6 xl:w-3/4 max-w-5xl">

            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'border-2',
                'rounded-lg',
                'p-8',
                'flex',
                'justify-between',
                'items-center',
                'border-gray-300' => $nozzleReplace['status'] === 'ok',
                'border-amber-400' => $nozzleReplace['status'] === 'near',
                'border-red-400' => $nozzleReplace['status'] === 'over',
                'bg-amber-50' => $nozzleReplace['status'] === 'near',
                'bg-red-50' => $nozzleReplace['status'] === 'over',
            ]); ?>">
                <div>
                    <?php if($nozzleReplace['status'] === 'over'): ?>
                        <div class="text-red-500 mb-1">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>交換時期を超過しています</span>
                        </div>
                    <?php elseif($nozzleReplace['status'] === 'near'): ?>
                        <div class="text-amber-500 mb-1">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>交換時期が近づいています</span>
                        </div>
                    <?php endif; ?>

                    <h2 class="text-lg">
                        ノズル累計使用時間
                    </h2>

                    <p class="text-gray-500 text-sm">
                        ※ 前回交換時からの使用時間
                    </p>
                </div>

                <div class="text-xl">
                    <?php echo e($nozzleReplace['hours']); ?> / 1000 時間
                </div>

                <form action="<?php echo e(route('admin.maintenance.checklist.store', ['resource' => 'nozzle-replace'])); ?>"
                    class="js-recode-confirm" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="exe-btn px-8">交換実施</button>
                </form>
            </div>

            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'p-8',
                'border-2',
                'rounded-lg',
                'border-gray-300' => $regularCheck['status'] === 'ok',
                'border-amber-400' => $regularCheck['status'] === 'near',
                'border-red-400' => $regularCheck['status'] === 'over',
                'bg-amber-50' => $regularCheck['status'] === 'near',
                'bg-red-50' => $regularCheck['status'] === 'over',
            ]); ?>">
                <?php if($regularCheck['status'] === 'over'): ?>
                    <div class="text-red-500 mb-1">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>点検時期を過ぎています</span>
                    </div>
                <?php elseif($regularCheck['status'] === 'near'): ?>
                    <div class="text-amber-500 mb-1">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>点検時期が近づいています</span>
                    </div>
                <?php endif; ?>

                <div class="flex items-center mb-4">
                    <h2 class="text-lg">1ヶ月定期点検</h2>

                    <span class="text-gray-600">
                        <?php if($regularCheck['isInitUse'] && is_null($regularCheck['checkDate'])): ?>
                            （まだ一度も使用されていません）
                        <?php elseif($regularCheck['isInitUse']): ?>
                            （初回使用日は、<?php echo e($regularCheck['checkDate']->format('Y年m月d日')); ?>）
                        <?php else: ?>
                            （前回実施日は、<?php echo e($regularCheck['checkDate']->format('Y年m月d日')); ?>）
                        <?php endif; ?>
                    </span>
                </div>

                <div class="text-gray-700 space-y-2 mb-4">
                    <p>点検項目</p>
                    <p>・送りねじ部と支柱のグリス塗り</p>
                    <p>・センサーの水平垂直校正</p>
                </div>

                <div class="text-right">
                    <form action="<?php echo e(route('admin.maintenance.checklist.store', ['resource' => 'regular-check'])); ?>" method="POST"
                        class="js-recode-confirm">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="exe-btn px-8">点検実施</button>
                    </form>
                </div>
            </div>

            <div class="flex justify-between items-center border-2 border-gray-300 rounded p-8">
                <p>その他の点検・交換記録の登録はこちら</p>
                <a href="<?php echo e(route('admin.maintenance.create')); ?>" class="exe-btn px-8">点検・交換記録</a>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/maintenance/checklist.blade.php ENDPATH**/ ?>