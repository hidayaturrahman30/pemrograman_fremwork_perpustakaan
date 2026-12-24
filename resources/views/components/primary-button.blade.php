<button {{ $attributes->merge(['type' => 'submit', 'class' => 'simpus-btn simpus-btn-primary']) }}>
    {{ $slot }}
</button>
