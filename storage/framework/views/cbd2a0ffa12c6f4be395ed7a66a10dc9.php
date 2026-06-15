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

<?php $__env->startSection('title', '新規ユーザ登録'); ?>
<?php $__env->startSection('card-title', '新規ユーザ登録'); ?>

<?php $__env->startSection('card-content'); ?>

    <form action="<?php echo e(route('user.store')); ?>" method="POST" class="my-6 space-y-2">
        <div class="text-sm text-gray-500">
            <p class="text-red-500">
                <i class="fa-solid fa-circle-exclamation "></i>
                <span>登録前に管理者へ連絡をお願いします</span>
            </p>
        </div>


        <?php echo csrf_field(); ?>
        <div>
            <label for="name" class="block text-sm text-gray-600 mb-1">
                ユーザ名
            </label>
            <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" class="w-full input-form">
            <?php if($errors->has('name')): ?>
                <p class="val-error">※ <?php echo e($errors->first('name')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="group" class="block text-sm text-gray-600 mb-1">
                所属部署
            </label>
            <input type="text" id="group" name="group" value="<?php echo e(old('group')); ?>" class="w-full input-form">
            <?php if($errors->has('group')): ?>
                <p class="val-error">※ <?php echo e($errors->first('group')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email" class="block text-sm text-gray-600 mb-1">
                メールアドレス
            </label>
            <input type="text" id="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full input-form">
            <?php if($errors->has('email')): ?>
                <p class="val-error">※ <?php echo e($errors->first('email')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password" class="block text-sm text-gray-600 mb-1">
                パスワード
            </label>
            <input type="password" id="password" name="password" class="w-full input-form">
            <?php if($errors->has('password')): ?>
                <p class="val-error">※ <?php echo e($errors->first('password')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm text-gray-600 mb-1">
                パスワード（確認）
            </label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="w-full input-form">
        </div>

        <button type="submit"
            class="w-full bg-sky-400 text-white font-bold py-2 rounded
                               hover:bg-sky-500 transition-all duration-300 cursor-pointer">
            登録
        </button>
    </form>
    <p class="text-center mt-4">
        <a href="<?php echo e(route('login')); ?>" class="text-gray-600 hover:underline">
            ログインはこちら
        </a>
    </p>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/user/create.blade.php ENDPATH**/ ?>