@if (session()->has('success'))
    <div class="success-msg">
        <i class="fa-solid fa-check text-green-600 pr-6"></i>
        <p class="text-green-900 text-lg">{{ session()->get('success') }}</p>
    </div>
@endif

@if (session()->has('failure'))
    <div class="error-msg">
        <i class="fa-solid fa-circle-exclamation text-red-600 text-lg pr-6"></i>
        <p class="text-red-600 text-lg">{{ session()->get('failure') }}</p>
    </div>
@endif
