@extends('layouts.app')

@section('title', $component->localizedTitle())
@section('meta_description', $component->localizedSummary())

@section('content')
    <div class="shell page-shell">
        <nav class="breadcrumbs" aria-label="{{ __('ui.detail.catalog') }}">
            <a href="{{ route('home') }}">{{ __('ui.detail.home') }}</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('components.index') }}">{{ __('ui.detail.catalog') }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $component->localizedCategory() }}</span>
        </nav>

        <section class="detail-intro" data-reveal>
            <div class="detail-intro__copy">
                <p class="eyebrow"><span class="eyebrow-line"></span> {{ __('ui.detail.eyebrow') }} / {{ str_pad((string) $component->id, 2, '0', STR_PAD_LEFT) }}</p>
                <p class="detail-category">{{ $component->localizedCategory() }}</p>
                <h1>{{ $component->localizedTitle() }}</h1>
                <p class="detail-summary" lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">{{ $component->localizedSummary() }}</p>
            </div>
            <div class="detail-intro__art">
                @include('components.visual', ['component' => $component, 'number' => str_pad((string) $component->id, 2, '0', STR_PAD_LEFT), 'large' => true])
            </div>
        </section>

        <div class="detail-grid" data-reveal>
            <div class="detail-reading">
                <section class="reading-section" lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
                    <div class="reading-section__heading">
                        <span>01</span>
                        <h2>{{ __('ui.detail.how') }}</h2>
                    </div>
                    <div class="reading-copy">{{ $component->localizedContent() }}</div>
                </section>
            </div>

            <aside class="spec-panel">
                <div class="spec-panel__header">
                    <span>{{ __('ui.detail.profile') }}</span>
                    <span>{{ app()->isLocale('ar') ? 'مواصفة' : 'SPEC' }} / {{ str_pad((string) $component->id, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <h2>{{ __('ui.detail.glance') }}</h2>
                @if(count($component->localizedSpecifications()))
                    <dl class="spec-list">
                        @foreach($component->localizedSpecifications() as $label => $value)
                            <div class="spec-row">
                                <dt>{{ $label }}</dt>
                                <dd dir="auto">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="spec-empty">{{ __('ui.detail.empty_specs') }}</p>
                @endif
                <a class="spec-panel__back" href="{{ route('components.index') }}">← {{ __('ui.detail.back') }}</a>
            </aside>
        </div>

        <div class="detail-endmark" data-reveal>
            <span>{{ __('ui.detail.end') }}</span>
            <a href="{{ route('components.index') }}">{{ __('ui.detail.continue') }} <span aria-hidden="true">↗</span></a>
        </div>
    </div>
@endsection
