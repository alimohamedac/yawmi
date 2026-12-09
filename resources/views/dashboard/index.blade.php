@extends('layouts.app')

@section('title', ($isToday ? 'النهارده' : ar_short_day($day)).' — يومي')

@section('content')
    <div class="layout">
        <div class="col-main">
            @include('partials.dashboard.toolbar')
            @include('partials.dashboard.stats')
            @if ($isToday)
                @include('partials.dashboard.timer')
            @endif
            @include('partials.dashboard.routine')
            @include('partials.dashboard.timeline')
            @include('partials.dashboard.pinned')
            @include('partials.dashboard.categories')
        </div>

        <aside class="col-side">
            @include('partials.sidebar.clock')
            @include('partials.sidebar.calendar')
            @include('partials.sidebar.checklist')
        </aside>
    </div>
@endsection
