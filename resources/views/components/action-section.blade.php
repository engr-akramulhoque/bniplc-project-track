<div {{ $attributes->merge(['class' => 'row g-3 mb-4']) }}>
    <div class="col-lg-4"><x-section-title><x-slot name="title">{{ $title }}</x-slot><x-slot name="description">{{ $description }}</x-slot></x-section-title></div>
    <div class="col-lg-8"><div class="card p-4">{{ $content }}</div></div>
</div>
