@extends('layouts.app')

@section('title', __('ui.home.title'))
@section('meta_description', __('ui.home.meta'))

@section('content')
    <div class="shell">
        <section class="home-hero">
            <div class="hero-copy" data-reveal>
                <p class="eyebrow"><span class="eyebrow-line"></span> {{ __('ui.home.eyebrow') }}</p>
                <h1>{{ __('ui.home.heading_start') }} <span>{{ __('ui.home.heading_end') }}</span></h1>
                <p class="hero-lede">{{ __('ui.home.lede') }}</p>
                <div class="hero-actions">
                    <a class="button button--primary" href="{{ route('components.index') }}">{{ __('ui.home.explore') }} <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="{{ route('about') }}">{{ __('ui.home.about_link') }} <span aria-hidden="true">→</span></a>
                </div>
                <div class="hero-footnote">
                    <span class="status-dot"></span>
                    <span>{{ __('ui.home.curious') }}</span>
                    <span class="hero-footnote__divider"></span>
                    <span>{{ __('ui.home.systems') }}</span>
                </div>
            </div>

            <div class="hero-visual" data-reveal aria-label="{{ __('ui.home.overview') }}" role="img">
                @if(is_file(public_path('images/components/hero.jpg')))
                <img class="hero-visual__photo" src="{{ asset('images/components/hero.jpg') }}" alt="" width="1600" height="1000" loading="eager" fetchpriority="high" decoding="async">
            @endif
            <div class="hero-visual__topline">
                    <span>{{ __('ui.home.plate') }}</span>
                    <span>{{ __('ui.home.overview') }}</span>
                </div>
                <div class="hero-circuit">
                    <span class="circuit-ring circuit-ring--outer"></span>
                    <span class="circuit-ring circuit-ring--inner"></span>
                    <svg viewBox="0 0 420 330" fill="none" aria-hidden="true">
                        <g stroke="currentColor" stroke-width="1.2" opacity=".55">
                            <path d="M210 165H42V82h75M210 165h169V70h-70M210 165H70v96h87M210 165h135v93h-63"/>
                            <path d="M117 82v-32h42m-89 211v18h54m185-209h-34V39h-45m78 219h38v-24"/>
                            <path d="M42 82h-18m355-12h18M157 279h-18m142-21h18"/>
                        </g>
                        <g stroke="currentColor" stroke-width="1.5">
                            <rect x="151" y="106" width="118" height="118" rx="8"/>
                            <rect x="169" y="124" width="82" height="82" rx="4" opacity=".75"/>
                            <path d="M178 165h64m-32-32v64" opacity=".55"/>
                            <path d="M163 91v15m22-15v15m22-15v15m22-15v15m22-15v15m-88 118v15m22-15v15m22-15v15m22-15v15m22-15v15M136 124h15m-15 22h15m-15 22h15m-15 22h15m118-66h15m-15 22h15m-15 22h15m-15 22h15"/>
                        </g>
                        <g fill="currentColor">
                            <circle cx="42" cy="82" r="3"/><circle cx="379" cy="70" r="3"/><circle cx="70" cy="261" r="3"/><circle cx="345" cy="258" r="3"/>
                            <circle cx="117" cy="50" r="2.5"/><circle cx="291" cy="39" r="2.5"/><circle cx="139" cy="279" r="2.5"/><circle cx="363" cy="234" r="2.5"/>
                        </g>
                    </svg>
                    <div class="hero-chip-label hero-chip-label--top">{{ __('ui.home.cpu') }} <span>CPU / 01</span></div>
                    <div class="hero-chip-label hero-chip-label--bottom">{{ __('ui.home.signal') }}</div>
                </div>
                <div class="hero-visual__footer">
                    <span>{{ __('ui.home.figure') }}</span>
                    <span>{{ __('ui.home.index') }}</span>
                </div>
            </div>
        </section>

        <div class="metrics-strip" data-reveal>
            <div class="metric">
                <span class="metric__value">{{ str_pad((string) $componentCount, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="metric__label">{{ __('ui.home.metric_components') }}</span>
            </div>
            <div class="metric">
                <span class="metric__value">01</span>
                <span class="metric__label">{{ __('ui.home.metric_connected') }}</span>
            </div>
            <p class="metrics-note">{{ __('ui.home.metric_note') }}</p>
        </div>

        <section class="section-block" data-reveal>
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> {{ __('ui.home.building') }}</p>
                    <h2>{{ __('ui.home.heading_parts') }} <em>{{ __('ui.home.heading_emphasis') }}</em></h2>
                </div>
                <a class="text-link section-heading__link" href="{{ route('components.index') }}">{{ __('ui.home.view_all') }} <span aria-hidden="true">↗</span></a>
            </div>

            @if($featuredComponents->isNotEmpty())
                <div class="component-grid component-grid--featured">
                    @foreach($featuredComponents as $component)
                        @include('components.card', ['component' => $component, 'number' => sprintf('%02d', $loop->iteration)])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <p>{{ __('ui.home.empty_title') }}</p>
                    <span>{{ __('ui.home.empty_description') }}</span>
                </div>
            @endif
        </section>

        <section class="closing-note" data-reveal>
            <div class="closing-note__index">{{ __('ui.home.closing_index') }}</div>
            <div>
                <h2>{{ __('ui.home.closing_start') }}<br><em>{{ __('ui.home.closing_end') }}</em></h2>
                <p>{{ __('ui.home.closing_text') }}</p>
            </div>
            <a class="round-link" href="{{ route('components.index') }}" aria-label="{{ __('ui.home.browse_aria') }}">↗</a>
        </section>
    </div>
@endsection
