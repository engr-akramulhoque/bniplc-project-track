@props(['submit'])
<div {{ $attributes->merge(['class' => 'row g-3 mb-4']) }}>
    <div class="col-lg-4"><x-section-title><x-slot name="title">{{ $title }}</x-slot><x-slot name="description">{{ $description }}</x-slot></x-section-title></div>
    <div class="col-lg-8">
        <form wire:submit="{{ $submit }}">
            <div class="card p-4"><div class="row g-3">{{ $form }}</div></div>
            @if (isset($actions))<div class="d-flex align-items-center justify-content-end gap-3 p-3">{{ $actions }}</div>@endif
        </form>
    </div>
</div>
