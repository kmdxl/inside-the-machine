@extends('layouts.app')

@section('title', __('ui.catalog.title'))
@section('meta_description', __('ui.catalog.meta'))

@section('content')
    <div class="shell page-shell">
        <section class="page-intro page-intro--catalog" data-reveal>
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> {{ __('ui.catalog.eyebrow') }}</p>
                <h1>{{ __('ui.catalog.heading_start') }} <em>{{ __('ui.catalog.heading_end') }}</em></h1>
                <p class="page-lede">{{ __('ui.catalog.lede') }}</p>
            </div>
            <div class="page-intro__aside">
                <span class="page-intro__count">{{ str_pad((string) $components->count(), 2, '0', STR_PAD_LEFT) }}</span>
                <span>{{ __('ui.catalog.reference_entries') }}</span>
            </div>
        </section>

        <div class="catalog-toolbar" data-reveal>
            <span>{{ __('ui.catalog.all') }}</span>
            <span>{{ __('ui.catalog.order') }} <i></i></span>
        </div>

        @if($components->isNotEmpty())
            <div class="component-grid">
                @foreach($components as $component)
                    @include('components.card', ['component' => $component, 'number' => sprintf('%02d', $loop->iteration)])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <p>{{ __('ui.catalog.empty_title') }}</p>
                <span>{{ __('ui.catalog.empty_description') }}</span>
            </div>
        @endif

        <div class="catalog-footnote" data-reveal>
            <span>{{ __('ui.catalog.end') }}</span>
            <span>{{ __('ui.catalog.footnote') }}</span>
        </div>
    </div>
@endsection
