<?php $__env->startSection('title', 'パスワード再発行'); ?>
<?php $__env->startSection('card-title', 'パスワード再発行'); ?>

<?php $__env->startSection('card-content'); ?>

    <form action="<?php echo e(route('login.regenerate', ['resource' => 'password-reset'])); ?>" class="text-sm text-gray-600 my-6 space-y-3" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>

        <div>
            <p>① 管理者へパスワード失念の旨を連絡ください</p>
        </div>

        <div>
            <p class="mb-1">② メールアドレスを入力ください</p>
            <input type="text" id="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full input-form">
            <?php if($errors->has('email')): ?>
                <p class="val-error">※ <?php echo e($errors->first('email')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <p class="mb-1">③ 仮パスワードを入力ください</p>
            <input type="password" id="temp_pass" name="temp_pass" class="w-full input-form">
            <?php if($errors->has('temp_pass')): ?>
                <p class="val-error">※ <?php echo e($errors->first('temp_pass')); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <p class="mb-1">④ 新しいパスワードを入力ください</p>
            <div class="flex flex-col gap-2">
                <input type="password" id="password" name="password" class="w-full input-form">

                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full input-form" placeholder="※ 確認入力用">
            </div>
            <?php if($errors->has('password')): ?>
                <p class="val-error">※ <?php echo e($errors->first('password')); ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="w-full exe-btn">
            パスワード再設定
        </button>
    </form>

    <div class="text-center text-gray-600">
        <a href="<?php echo e(route('login')); ?>" class="hover:underline">ログインフォームへ戻る</a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/login/reset.blade.php ENDPATH**/ ?>