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

<?php $__env->startSection('title', '予約履歴'); ?>
<?php $__env->startSection('content-title', '予約履歴'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex flex-col justify-center items-center h-full">
        <?php if(count($reservations) > 0): ?>
            <div class="text-center w-9/10 xl:4/5 max-w-5xl">
                <header class="flex justify-center items-center text-left">
                    <p class="flex-1 px-2 py-4 text-center">承認ステータス</p>
                    <p class="flex-1 px-2 py-4">
                        <?php if (isset($component)) { $__componentOriginal23cb3b554c509ac666aae1bc2e910c11 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23cb3b554c509ac666aae1bc2e910c11 = $attributes; } ?>
<?php $component = App\View\Components\Sort::resolve(['sort' => 'start','label' => '利用開始日時','routeName' => 'reservation.index'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sort'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Sort::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23cb3b554c509ac666aae1bc2e910c11)): ?>
<?php $attributes = $__attributesOriginal23cb3b554c509ac666aae1bc2e910c11; ?>
<?php unset($__attributesOriginal23cb3b554c509ac666aae1bc2e910c11); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23cb3b554c509ac666aae1bc2e910c11)): ?>
<?php $component = $__componentOriginal23cb3b554c509ac666aae1bc2e910c11; ?>
<?php unset($__componentOriginal23cb3b554c509ac666aae1bc2e910c11); ?>
<?php endif; ?>
                    </p>
                    <p class="flex-1 px-2 py-4">
                        <?php if (isset($component)) { $__componentOriginal23cb3b554c509ac666aae1bc2e910c11 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23cb3b554c509ac666aae1bc2e910c11 = $attributes; } ?>
<?php $component = App\View\Components\Sort::resolve(['sort' => 'end','label' => '利用終了日時','routeName' => 'reservation.index'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sort'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Sort::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23cb3b554c509ac666aae1bc2e910c11)): ?>
<?php $attributes = $__attributesOriginal23cb3b554c509ac666aae1bc2e910c11; ?>
<?php unset($__attributesOriginal23cb3b554c509ac666aae1bc2e910c11); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23cb3b554c509ac666aae1bc2e910c11)): ?>
<?php $component = $__componentOriginal23cb3b554c509ac666aae1bc2e910c11; ?>
<?php unset($__componentOriginal23cb3b554c509ac666aae1bc2e910c11); ?>
<?php endif; ?>
                    </p>
                    <p class="flex-1 xl:flex-2 px-2 py-4 text-left">タイトル</p>
                    <p class="w-16 text-center">削除</p>
                </header>

                <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('reservation.edit', $reservation->id)); ?>">
                        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'flex',
                            'w-full',
                            'my-1',
                            'rounded',
                            'text-left',
                            'cursor-pointer',
                            'hover:bg-gray-300',
                        ]); ?>">

                            <span class="flex-1 px-2 py-1 flex justify-center items-center text-center">
                                <?php if (isset($component)) { $__componentOriginal019797a6e9134ff39a32403f8081daa4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal019797a6e9134ff39a32403f8081daa4 = $attributes; } ?>
<?php $component = App\View\Components\StatusCard::resolve(['status' => ''.e($reservation->status).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\StatusCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal019797a6e9134ff39a32403f8081daa4)): ?>
<?php $attributes = $__attributesOriginal019797a6e9134ff39a32403f8081daa4; ?>
<?php unset($__attributesOriginal019797a6e9134ff39a32403f8081daa4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal019797a6e9134ff39a32403f8081daa4)): ?>
<?php $component = $__componentOriginal019797a6e9134ff39a32403f8081daa4; ?>
<?php unset($__componentOriginal019797a6e9134ff39a32403f8081daa4); ?>
<?php endif; ?>
                            </span>
                            <span class="flex-1 px-2 py-1.5 truncate"><?php echo e($reservation->start->format('Y-m-d H:i')); ?></span>
                            <span class="flex-1 px-2 py-1.5 truncate"><?php echo e($reservation->end->format('Y-m-d H:i')); ?></span>
                            <span class="flex-1 xl:flex-2 py-1.5 truncate text-left"><?php echo e($reservation->title); ?></span>
                            <span class="w-16 flex justify-center items-center">
                                <form action="<?php echo e(route('reservation.destroy', $reservation->id)); ?>" method="POST" class="js-cancel-confirm">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </i>
                            </span>

                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php for($row = count($reservations); $row < $reservations->perPage(); $row++): ?>
                    <div class="flex w-full my-1">
                        <span class="py-1.5">&nbsp;</span>
                    </div>
                <?php endfor; ?>
            </div>

            <div class="m-8">
                <?php echo e($reservations->links()); ?>

            </div>
        <?php else: ?>
            <p class="text-xl text-gray-600">現在予約はありません</p>
        <?php endif; ?>

    </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/reservation/index.blade.php ENDPATH**/ ?>