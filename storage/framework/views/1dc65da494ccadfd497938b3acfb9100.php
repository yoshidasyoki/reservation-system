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

<?php $__env->startSection('title', '予約フォーム'); ?>
<?php $__env->startSection('content-title', '予約フォーム'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col items-center my-10">
        <form action="<?php echo e(route('reservation.store')); ?>" class="text-md block w-1/2 max-w-3xl space-y-4" method="POST">
            <?php echo csrf_field(); ?>

            <div>
                <label for="title" class="block mb-1">タイトル</label>
                <input type="text" id="title" name="title" value="<?php echo e(old('title')); ?>" class="w-full input-form">
                <?php if($errors->has('title')): ?>
                    <p class="val-error">※ <?php echo e($errors->first('title')); ?></p>
                <?php endif; ?>
            </div>

            <div>
                <p class="block mb-1">予約日時</p>

                <input type="date" id="start_day" name="start_day" class="input-form"
                    value="<?php echo e(old('start_day', today()->format('Y-m-d'))); ?>">

                <select name="start_hour" id="start_hour" class="input-form w-16">
                    <?php for($i = 0; $i < 24; $i++): ?>
                        <option value="<?php echo e($i); ?>" <?php if($i === (int) old('start_hour', '08')): ?> selected <?php endif; ?>>
                            <?php echo e(sprintf('%02d', $i)); ?>

                        </option>
                    <?php endfor; ?>
                </select>
                <span>時</span>

                <span class="px-4">から</span>

                <?php if($errors->has('start')): ?>
                    <p class="val-error">※ <?php echo e($errors->first('start')); ?></p>
                <?php endif; ?>
            </div>

            <div>

                <input type="date" id="end_day" name="end_day" class="input-form"
                    value="<?php echo e(old('end_day', today()->format('Y-m-d'))); ?>">

                <select name="end_hour" id="end_hour" class="input-form w-16">
                    <?php for($i = 0; $i < 24; $i++): ?>
                        <option value="<?php echo e($i); ?>" <?php if($i === (int) old('end_hour', '17')): ?> selected <?php endif; ?>>
                            <?php echo e(sprintf('%02d', $i)); ?>

                        </option>
                    <?php endfor; ?>
                </select>
                <span>時</span>

                <span class="px-4">まで</span>

                <?php if($errors->has('end')): ?>
                    <p class="val-error">※ <?php echo e($errors->first('end')); ?></p>
                <?php endif; ?>
            </div>

            <?php if(Auth::user()->role === 'admin'): ?>
                <div class="my-6">
                    <p>メンテナンス予約</p>
                    <p class="text-sm">
                        ※ メンテナンスの予約を行う場合は以下の項目にチェックしてください
                    </p>

                    <div class="pt-2">
                        <input type="checkbox" name="is_maintenance" id="is_maintenance" value="1" <?php if(old('is_maintenance')): echo 'checked'; endif; ?>>
                        <label for="is_maintenance" class="cursor-pointer">メンテナンスを実施</label>
                    </div>

                    <?php if($errors->has('is_maintenance')): ?>
                        <p class="val-error">※ <?php echo e($errors->first('is_maintenance')); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div id="js-runtime-toggle">
                <p class="block">稼働時間</p>
                <p class="text-sm mb-2">
                    ※ 3Dモデルの推定造形時間を入力してください<br>
                    ※ 1時間に満たない場合は「0時間●分」という形で入力ください
                </p>

                <input type="number" name="run_time_hour" min="0" value="<?php echo e(old('run_time_hour')); ?>"
                    class="text-center input-form w-16 spin_erase">
                <span class="px-2">時間</span>
                <input type="number" name="run_time_minute" min="0" max="59"
                    value="<?php echo e(old('run_time_minute')); ?>" class="text-center input-form w-16 spin_erase">
                <span class="px-2">分</span>

                <?php if($errors->has('run_time_hour')): ?>
                    <p class="val-error">※ <?php echo e($errors->first('run_time_hour')); ?></p>
                <?php elseif($errors->has('run_time_minute')): ?>
                    <p class="val-error">※ <?php echo e($errors->first('run_time_minute')); ?></p>
                <?php endif; ?>

            </div>

            <div>
                <label for="comment" class="block mb-1">備考欄</label>
                <textarea name="comment" id="comment" class="input-form text-sm w-full h-20"><?php echo e(old('comment')); ?></textarea>
            </div>

            <div class="flex justify-between gap-3 mt-8">
                <a href="<?php echo e(route('home')); ?>" class="w-1/2 text-sm text-center cancel-btn">
                    キャンセル
                </a>
                <button type="submit" class="w-1/2 text-sm exe-btn">予約</button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/reservation/create.blade.php ENDPATH**/ ?>