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

<?php $__env->startSection('title', 'パスワード再発行'); ?>
<?php $__env->startSection('content-title', 'パスワード再発行'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col items-center my-15">
        <div class="block w-1/2 space-y-4">

            <div class="my-6 flex items-center text-lg">
                <span class="text-gray-600 pr-2">対象ユーザ：</span>
                <span class="border border-gray-400 rounded flex-1 px-2 py-1"><?php echo e($user->name); ?></span>
            </div>

            <div class="text-gray-600">

                <div class="mt-2">
                    <p>再設定用の仮パスワードを発行しました。</p>
                    <p>仮パスワードは、</p>
                </div>

                <div class="my-3">
                    <div class="input-form flex justify-between items-center text-lg text-gray-800">
                        <p id="js-clipboard-target"><?php echo e($tempPass); ?></p>
                        <i id="js-clipboard-btn" class="fa-regular fa-copy cursor-pointer"></i>
                    </div>

                    <div id="js-coppied-message" class="text-green-600 hidden">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>グリップボードにコピーしました</span>
                    </div>
                </div>

                <p>です。</p>
            </div>

            <div class="border border-gray-400 rounded-lg p-4 mb-10">
                <h2 class="text-gray-600">※ 注意事項</h2>
                <ul class="text-gray-600 list-disc list-inside py-2">
                    <li>仮パスワード発行後はTeams等で利用者にお伝えください。</li>
                    <li>発行後は速やかに再設定していただくよう依頼してください。</li>
                </ul>
            </div>

            <div class="flex justify-between gap-3 w-full">
                <a href="<?php echo e(route('admin.user.edit', $user->id)); ?>" class="w-1/2 text-sm text-center cancel-btn">
                    戻る
                </a>

                <form action="<?php echo e(route('admin.user.reset', $user->id)); ?>" method="POST" class="w-1/2">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-sm text-center exe-btn">
                        再度発行する
                    </button>
                </form>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/user/reset.blade.php ENDPATH**/ ?>