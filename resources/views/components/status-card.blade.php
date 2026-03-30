@if ($status === 'pending')
    <span class="status-card border border-amber-400 bg-amber-100 text-amber-700">
        <i class="fa-solid fa-circle-exclamation text-amber-700"></i>
        <x-status-label status="{{ $status }}"></x-status-label>
    </span>

@elseif ($status === 'approved')
    <span class="status-card border bg-green-100 text-green-700">
        <i class="fa-solid fa-circle-check text-green-700"></i>
        <x-status-label status="{{ $status }}"></x-status-label>
    </span>

@elseif ($status === 'rejected')
    <span class="status-card bg-gray-200 text-gray-600">
        <i class="fa-solid fa-circle-xmark text-gray-600"></i>
        <x-status-label status="{{ $status }}"></x-status-label>
    </span>

@endif
