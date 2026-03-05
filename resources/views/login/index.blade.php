<div>
    <h2>ログイン</h2>
    @if (session()->has('success'))
        <p class="text-green-900 text-lg">{{ session()->get('success') }}</p>
    @endif
</div>
