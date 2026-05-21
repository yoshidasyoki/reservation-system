<?php $__env->startSection('title', 'ログイン'); ?>
<?php $__env->startSection('card-title', 'ログイン'); ?>

<?php $__env->startSection('card-content'); ?>
    <?php if($errors->any()): ?>
        <div
            class="mx-auto my-4 w-full rounded-md border border-red-300 bg-red-50 px-4 py-2 text-center text-sm text-red-700">
            <p class="font-bold">ログインに失敗しました</p>
            <p class="text-sm"></p><?php echo e($errors->first('login')); ?></p>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('login.auth')); ?>" method="POST" class="my-6 space-y-2">
        <?php echo csrf_field(); ?>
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

        <button type="submit"
            class="w-full bg-sky-400 text-white font-bold py-2 roundedhover:bg-sky-500 transition-all duration-300 cursor-pointer">
            ログイン
        </button>
    </form>

    <div class="text-center mt-4 text-gray-600">
        <p>
            <a href="<?php echo e(route('user.create')); ?>" class="hover:underline">
                新規登録はこちら
            </a>
        </p>

        <p>
            <a href="<?php echo e(route('login.reset', ['resource' => 'password-reset'])); ?>" class="hover:underline">
                パスワード忘れはこちら
            </a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/login/index.blade.php ENDPATH**/ ?>