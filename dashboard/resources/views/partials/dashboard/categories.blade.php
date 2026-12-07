<section class="section" id="categories">
    <div class="section-head">
        <h2 class="section-title"><span class="dot"></span>الأقسام</h2>
    </div>

    <div class="cat-grid">
        @foreach ($categories as $category)
            @include('partials.dashboard.category-card', [
                'category' => $category,
                'stat' => $categoryStats->get($category->id, ['total' => 0, 'done' => 0, 'open' => 0]),
            ])
        @endforeach
    </div>
</section>
