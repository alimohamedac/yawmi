@php
    if ($stat['total'] === 0) {
        $subtitle = 'مفيش تاسكات الشهر ده';
        $accent = 'muted';
    } elseif ($stat['open'] === 0) {
        $subtitle = 'خلصت كل حاجة هنا';
        $accent = 'green';
    } else {
        $subtitle = ar_tasks_label($stat['open']);
        $accent = $category->accent;
    }
    $href = $category->slug === 'home' ? route('dashboard') : route('categories.show', $category->slug);
@endphp

<a class="card cat-card" id="cat-{{ $category->slug }}" href="{{ $href }}">
    <div class="cat-head accent-bar-{{ $accent }}">
        <x-scene :scene="$category->scene" />
        <span class="cat-chip"><x-icon :name="$category->icon" :size="18" /></span>
    </div>

    <div class="cat-body">
        <h3 class="cat-title">{{ $category->title }}</h3>
        <p class="cat-sub text-{{ $accent }}">{{ $subtitle }}</p>
        <p class="cat-desc">{{ $category->description }}</p>
    </div>
</a>
