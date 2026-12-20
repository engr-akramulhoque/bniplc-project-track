<div {{ $attributes->merge(['class' => '']) }}>
    <h3 class="h6 fw-bold text-dark mb-2">{{ $title }}</h3>
    <p class="small text-secondary mb-0">{{ $description }}</p>
    {{ $aside ?? '' }}
</div>
