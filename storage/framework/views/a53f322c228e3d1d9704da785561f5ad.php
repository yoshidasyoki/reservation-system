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

<?php $__env->startSection('title', 'ユーザ権限設定'); ?>
<?php $__env->startSection('content-title', 'ユーザ操作'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col items-center my-15">
        <div class="text-md block w-1/2 space-y-4">

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">名前</p>
                <span
                    class="cursor-not-allowed text-gray-600 border border-gray-400 rounded px-4 py-1 w-full"><?php echo e($user->name); ?></span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">所属</p>
                <span
                    class="cursor-not-allowed text-gray-600 border border-gray-400 rounded px-4 py-1 w-full"><?php echo e($user->group); ?></span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">メールアドレス</p>
                <span
                    class="cursor-not-allowed text-gray-600 border border-gray-400 rounded px-4 py-1 w-full"><?php echo e($user->email); ?></span>
            </div>

            <form action="<?php echo e(route('admin.user.update', ['user' => $user->id])); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <div class="my-8 space-y-5 border border-gray-300 rounded bg-white p-6">
                    <div>
                        <h2>権限設定</h2>

                        <div class="text-gray-600 text-sm mt-1 my-3">
                            <p class="text-gray-600 text-sm">※ 管理者権限ではすべての権限を付与します</p>
                            <p class="text-gray-600 text-sm">※ 利用者権限では予約権限のみ付与します</p>
                        </div>

                        <div class="flex">
                            <div class="space-x-5">
                                <label for="admin" class="cursor-pointer inline-flex items-center gap-1">
                                    <input type="radio" name="role" id="admin" value="admin"
                                        <?php echo e(old('role', $user->role) === 'admin' ? 'checked' : ''); ?>

                                        class="cursor-pointer">管理者権限
                                </label>
                                <label for="user" class="cursor-pointer inline-flex items-center gap-1">
                                    <input type="radio" name="role" id="user" value="user"
                                        <?php echo e(old('role', $user->role) === 'user' ? 'checked' : ''); ?>

                                        class="cursor-pointer">利用者権限
                                </label>
                            </div>
                        </div>

                        <?php if($errors->has('role')): ?>
                            <p class="flex-col text-sm text-red-500">※ <?php echo e($errors->first('role')); ?></p>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="flex justify-between gap-3 w-full">
                    <a href="<?php echo e(route('admin.user.index')); ?>" class="w-1/2 text-sm text-center cancel-btn">
                        キャンセル
                    </a>
                    <button type="submit" class="w-1/2 text-sm exe-btn">更新</button>
                </div>

            </form>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/user/edit.blade.php ENDPATH**/ ?>