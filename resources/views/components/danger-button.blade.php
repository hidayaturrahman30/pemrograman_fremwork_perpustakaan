<button {{ $attributes->merge(['type' => 'submit', 'class' => 'simpus-btn simpus-btn-danger']) }}>
    {{ $slot }}
</button>
