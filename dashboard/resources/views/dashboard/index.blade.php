@extends('layouts.app')

@section('content')
    <div class="layout">
        <div class="col-main">
            @include('partials.dashboard.toolbar')
            @include('partials.dashboard.stats')
            @include('partials.dashboard.timer')
            @include('partials.dashboard.categories')
            @include('partials.dashboard.timeline')
            @include('partials.dashboard.routine')
            @include('partials.dashboard.pinned')
        </div>

        <aside class="col-side">
            @include('partials.sidebar.clock')
            @include('partials.sidebar.calendar')
            @include('partials.sidebar.checklist')
        </aside>
    </div>
@endsection
