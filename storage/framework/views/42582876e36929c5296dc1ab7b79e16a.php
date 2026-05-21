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

<?php $__env->startSection('title', 'ユーザ管理ページ'); ?>
<?php $__env->startSection('content-title', 'ユーザ管理'); ?>
<?php $__env->startSection('content'); ?>
    <div class="flex flex-col justify-center items-center h-full">
        <div class="w-full px-10 lg:w-7/8 lg:px-0 xl:w-4/5 max-w-5xl">

            <?php if(count($users) > 0): ?>
                <div>
                    <header class="flex px-6">
                        <p class="flex-1 py-4">名前</p>
                        <p class="flex-1 py-4">所属</p>
                        <p class="flex-2 py-4">メールアドレス</p>
                        <p class="w-50 py-4 text-center">権限</p>
                        <p class="w-12 py-4 text-center">操作</p>
                    </header>

                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('admin.user.show', $user->id)); ?>">
                            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'flex',
                                'w-full',
                                'px-6',
                                'py-0.5',
                                'rounded',
                                'hover:bg-gray-300',
                                'bg-stone-200' => $row % 2 === 0,
                            ]); ?>">
                                <span class="flex-1 py-1.5 truncate"><?php echo e($user->name); ?></span>
                                <span class="flex-1 py-1.5 truncate"><?php echo e($user->group); ?></span>
                                <span class="flex-2 py-1.5 truncate"><?php echo e($user->email); ?></span>
                                <span class="w-50 py-1.5 text-center">
                                    <?php if($user->role === 'master'): ?>
                                        <span class="text-sm text-gray-800">※ ユーザ権限管理のみ可</span>
                                    <?php else: ?>
                                    <div class="flex gap-3 items-center justify-center">
                                        <div>
                                            <i class="fa-regular fa-square-check"></i>
                                            <span>一般</span>
                                        </div>
                                        <div>
                                            <?php if($user->role === 'admin'): ?>
                                                <i class="fa-regular fa-square-check"></i>
                                            <?php else: ?>
                                                <i class="fa-regular fa-square text-gray-400"></i>
                                            <?php endif; ?>
                                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['text-gray-400' => $user->role === 'user']); ?>">管理者</span>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </span>

                                <span class="w-12 py-1.5 flex justify-center items-center gap-2">
                                    <?php if($user->id !== Auth::id() && $user->role !== 'master'): ?>
                                        <form action="<?php echo e(route('admin.user.edit', $user->id)); ?>">
                                            <button type="submit">
                                                <i class="fa-regular fa-pen-to-square cursor-pointer"></i>
                                            </button>
                                        </form>

                                        <form action="<?php echo e(route('admin.user.destroy', $user->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="js-disable-account-confirm cursor-pointer">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </span>

                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php for($row = count($users); $row < $users->perPage(); $row++): ?>
                        <div class="flex w-full my-1">
                            <span class="py-1.5">&nbsp;</span>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="m-8">
                    <?php echo e($users->links()); ?>

                </div>
            <?php else: ?>
                <p class="text-xl text-gray-600">ユーザ情報はありません</p>
            <?php endif; ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('default.layouts.page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/admin/user/index.blade.php ENDPATH**/ ?>