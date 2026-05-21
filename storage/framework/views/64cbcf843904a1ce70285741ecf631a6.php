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

<?php $__env->startSection('title', 'アカウント情報の編集'); ?>
<?php $__env->startSection('content-title', 'ユーザ名・所属部署の編集'); ?>

<?php $__env->startSection('content'); ?>
    <div class="px-25 py-15 text-lg space-y-10">

        <div class="flex justify-center">
            <form action="<?php echo e(route('user.update', ['user' => $user->id, 'resource' => 'personal-info'])); ?>" method="POST"
                class="min-w-lg">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>

                <div class="space-y-6 mb-10">
                    <?php if($errors->any()): ?>
                        <div class="w-full rounded-md border border-red-300 bg-red-50 px-4 py-2 text-center text-red-700">
                            <p>更新に失敗しました</p>
                            <p class="text-sm">入力内容をご確認ください</p>
                        </div>
                    <?php endif; ?>

                    <div>
                        <label for="name" class="block text-gray-500 mb-2">ユーザ名：</label>
                        <input type="text" id="name" name="name" value="<?php echo e(old('name', $user->name)); ?>"
                            class="w-full input-form">
                        <?php if($errors->has('name')): ?>
                            <p class="text-sm text-red-500">
                                ※ <?php echo e($errors->first('name')); ?>

                            </p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="group" class="block text-gray-500 mb-2">所属部署：</label>
                        <input type="text" id="group" name="group" value="<?php echo e(old('group', $user->group)); ?>"
                            class="w-full input-form">
                        <?php if($errors->has('group')): ?>
                            <p class="text-sm text-red-500">
                                ※ <?php echo e($errors->first('group')); ?>

                            </p>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="flex justify-between gap-3">
                    <a href="<?php echo e(route('user.show', $user->id)); ?>" class="w-1/2 text-sm text-center cancel-btn">キャンセル</a>
                    <button type="submit" class="w-1/2 text-sm exe-btn">
                        更新
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/user/edit/personal-info.blade.php ENDPATH**/ ?>