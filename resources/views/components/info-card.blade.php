@props(['count', 'title', 'color', 'backgroundColor', 'image'])

<div class="card p-4 rounded-lg shadow-lg bg-{{ $backgroundColor }}-500 text-white">
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <img src="{{ asset($image) }}" alt="{{ $title }}" class="w-12 h-12 mr-2">
        </div>
        <div>
            <div class="text-2xl font-bold">{{ $count }}</div>
            <div class="text-lg">{{ $title }}</div>
        </div>
    </div>
</div>

