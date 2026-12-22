@extends('layouts.app')

@section('title', __('ui.about.title'))
@section('meta_description', __('ui.about.meta'))

@section('content')
    <div class="shell page-shell">
        <section class="page-intro about-intro" data-reveal>
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> {{ __('ui.about.eyebrow') }}</p>
                <h1>{{ __('ui.about.heading_start') }} <em>{{ __('ui.about.heading_end') }}</em></h1>
                <p class="page-lede">{{ __('ui.about.lede') }}</p>
            </div>
            <div class="about-stamp" aria-hidden="true">
                <span>ITM</span>
                <small>{{ __('ui.about.stamp') }}</small>
            </div>
        </section>

        <section class="about-body" data-reveal>
            <div class="about-body__label">{{ __('ui.about.idea') }}</div>
            <div class="about-body__content">
                <h2>{{ __('ui.about.statement') }}</h2>
                <p>{{ __('ui.about.paragraph_one') }}</p>
                <p>{{ __('ui.about.paragraph_two') }}</p>
            </div>
        </section>

        <section class="about-principles" data-reveal>
            <div class="about-principle">
                <span>{{ __('ui.about.clarity_label') }}</span>
                <h3>{{ __('ui.about.clarity_title') }}</h3>
                <p>{{ __('ui.about.clarity_text') }}</p>
            </div>
            <div class="about-principle">
                <span>{{ __('ui.about.connection_label') }}</span>
                <h3>{{ __('ui.about.connection_title') }}</h3>
                <p>{{ __('ui.about.connection_text') }}</p>
            </div>
            <div class="about-principle">
                <span>{{ __('ui.about.craft_label') }}</span>
                <h3>{{ __('ui.about.craft_title') }}</h3>
                <p>{{ __('ui.about.craft_text') }}</p>
            </div>
        </section>

        <section class="about-bottom" data-reveal>
            <p class="eyebrow"><span class="eyebrow-line"></span> {{ __('ui.about.bottom_label') }}</p>
            <a class="button button--primary" href="{{ route('components.index') }}">{{ __('ui.about.browse') }} <span aria-hidden="true">↗</span></a>
        </section>
    </div>
@endsection
