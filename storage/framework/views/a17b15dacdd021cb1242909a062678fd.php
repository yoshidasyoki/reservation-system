<?php $__env->startSection('sidebar'); ?>
    <?php if (isset($component)) { $__componentOriginalaf708798f3f5a60aca65a81b448c7862 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalaf708798f3f5a60aca65a81b448c7862 = $attributes; } ?>
<?php $component = App\View\Components\Sidebars\UserSidebar::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebars.user-sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Sidebars\UserSidebar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalaf708798f3f5a60aca65a81b448c7862)): ?>
<?php $attributes = $__attributesOriginalaf708798f3f5a60aca65a81b448c7862; ?>
<?php unset($__attributesOriginalaf708798f3f5a60aca65a81b448c7862); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalaf708798f3f5a60aca65a81b448c7862)): ?>
<?php $component = $__componentOriginalaf708798f3f5a60aca65a81b448c7862; ?>
<?php unset($__componentOriginalaf708798f3f5a60aca65a81b448c7862); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('title', 'アカウント情報'); ?>
<?php $__env->startSection('content-title', 'アカウント情報'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex justify-center my-24">

        <div class="space-y-10 w-7/10 xl:w-3/5 max-w-3xl">

            <div class="flex justify-between border text-lg border-gray-600 rounded-md px-12 py-4">
                <div>
                    <div class="flex w-full space-x-6">
                        <p>ユーザ名：</p>
                        <p class="truncate"><?php echo e($user->name); ?></p>
                    </div>
                    <div class="flex w-full space-x-6">
                        <p>所属部署：</p>
                        <p class="truncate"><?php echo e($user->group); ?></p>
                    </div>
                </div>

                <div>
                    <form action="<?php echo e(route('user.edit', $user->id)); ?>">
                        <button class="cursor-pointer" type="submit" name="resource" value="personal-info">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex justify-between border text-lg border-gray-600 rounded-md px-12 py-4">
                <div class="flex w-full space-x-6">
                    <p>メールアドレス：</p>
                    <p class="truncate"><?php echo e($user->email); ?></p>
                </div>

                <div>
                    <form action="<?php echo e(route('user.edit', $user->id)); ?>">
                        <button class="cursor-pointer" type="submit" name="resource" value="email">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex justify-between border text-lg border-gray-600 rounded-md px-12 py-4">
                <div class="flex w-full space-x-6">
                    <p>パスワード：</p>
                    <p>・・・・・・・・・・</p>
                </div>

                <div>
                    <form action="<?php echo e(route('user.edit', $user->id)); ?>">
                        <button class="cursor-pointer" type="submit" name="resource" value="password">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/user/show.blade.php ENDPATH**/ ?>