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

<?php $__env->startSection('title', 'ユーザ確認'); ?>
<?php $__env->startSection('content-title', 'ユーザ操作'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col items-center my-15">
        <div class="text-md block w-1/2 space-y-4">

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">名前</p>
                <span class="text-gray-600 border border-gray-400 rounded px-4 py-1 w-full"><?php echo e($user->name); ?></span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">所属</p>
                <span class="text-gray-600 border border-gray-400 rounded px-4 py-1 w-full"><?php echo e($user->group); ?></span>
            </div>

            <div class="flex flex-col gap-1.5">
                <p class="block text-gray-600">メールアドレス</p>
                <span class="text-gray-600 border border-gray-400 rounded px-4 py-1 w-full"><?php echo e($user->email); ?></span>
            </div>

            <?php if($user->id !== Auth::id() && $user->role !== 'master'): ?>
                <div>
                    <div class="flex">
                        <span class="text-gray-600">仮パスワード：</span>

                        <form action="<?php echo e(route('admin.user.reset', $user->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-sky-600 cursor-pointer hover:underline">
                                <span>発行操作</span>
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </button>
                        </form>

                    </div>
                    <p class="text-sm text-gray-600">※ 利用者よりパスワードの再設定依頼があった場合に使用してください</p>
                </div>
            <?php endif; ?>

            <div class="my-8 space-y-5 border border-gray-400 rounded p-6">

                <h2>権限設定</h2>
                <?php if($user->role === 'master'): ?>
                    <div class="text-gray-600 text-sm mt-1 my-3">
                        <p>このユーザはマスターユーザです</p>
                        <p>※ 登録ユーザの管理者権限に関する処理のみ可能です</p>
                        <p>※ 予約やメンテナンスの管理は行えませんのでご注意ください</p>
                    </div>
                <?php else: ?>
                    <div class="text-gray-600 text-sm mt-1 my-3">
                        <p>※ 管理者権限ではすべての権限を付与します</p>
                        <p>※ 利用者権限では予約権限のみ付与します</p>
                    </div>

                    <div class="flex">
                        <div class="space-x-5">
                            <label for="admin" class="cursor-pointer inline-flex items-center gap-1">
                                <input type="radio" name="role" id="admin" value="admin" disabled
                                    <?php echo e(old('role', $user->role) === 'admin' ? 'checked' : ''); ?> class="cursor-pointer">管理者権限
                            </label>
                            <label for="user" class="cursor-pointer inline-flex items-center gap-1">
                                <input type="radio" name="role" id="user" value="user" disabled
                                    <?php echo e(old('role', $user->role) === 'user' ? 'checked' : ''); ?> class="cursor-pointer">利用者権限
                            </label>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <?php if($user->id !== Auth::id() && $user->role !== 'master'): ?>
                <div class="my-8">
                    <div class="flex">
                        <span class="text-gray-600">アカウントの無効化：</span>

                        <form action="<?php echo e(route('admin.user.destroy', $user->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit"
                                class="text-red-600 cursor-pointer hover:underline js-disable-account-confirm">
                                <span>実行する</span>
                            </button>
                        </form>

                    </div>
                    <p class="text-sm text-gray-600">※ 一度無効化したアカウントは復元できません</p>
                </div>
            <?php endif; ?>

            <div class="flex justify-between gap-3 w-full">
                <?php if($user->id === Auth::id() || $user->role === 'master'): ?>
                    <a href="<?php echo e(route('admin.user.index')); ?>" class="w-full text-sm text-center cancel-btn">
                        戻る
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('admin.user.index')); ?>" class="w-1/2 text-sm text-center cancel-btn">
                        戻る
                    </a>
                    <a href="<?php echo e(route('admin.user.edit', $user->id)); ?>" class="w-1/2 text-sm text-center exe-btn">権限設定へ</a>
                <?php endif; ?>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/user/show.blade.php ENDPATH**/ ?>