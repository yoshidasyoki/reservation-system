<?php if($status === 'pending'): ?>
    <span class="status-card border border-amber-400 bg-amber-100 text-amber-700">
        <i class="fa-solid fa-circle-exclamation text-amber-700"></i>
        <span><?php echo e($label); ?></span>
    </span>

<?php elseif($status === 'approved'): ?>
    <span class="status-card border bg-green-100 text-green-700">
        <i class="fa-solid fa-circle-check text-green-700"></i>
        <span><?php echo e($label); ?></span>
    </span>

<?php elseif($status === 'rejected'): ?>
    <span class="status-card bg-gray-200 text-gray-600">
        <i class="fa-solid fa-circle-xmark text-gray-600"></i>
        <span><?php echo e($label); ?></span>
    </span>

<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/components/status-card.blade.php ENDPATH**/ ?>