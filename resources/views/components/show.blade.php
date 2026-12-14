@extends('layouts.app')

@section('title', $component->title)
@section('meta_description', \Illuminate\Support\Str::before($component->summary, '|'))

@section('content')
    <div class="shell page-shell">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Overview</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('components.index') }}">Components</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $component->category }}</span>
        </nav>

        @php($summaryParts = explode('|', $component->summary, 2))

        <section class="detail-intro">
            <div class="detail-intro__copy">
                <p class="eyebrow"><span class="eyebrow-line"></span> COMPONENT FILE / {{ str_pad((string) $component->id, 2, '0', STR_PAD_LEFT) }}</p>
                <p class="detail-category">{{ $component->category }}</p>
                <h1>{{ $component->title }}</h1>
                <p class="detail-summary">{{ trim($summaryParts[0]) }}</p>
                @if(isset($summaryParts[1]))
                    <p class="detail-summary detail-summary--ar" lang="ar" dir="rtl">{{ trim($summaryParts[1]) }}</p>
                @endif
            </div>
            <div class="detail-intro__art">
                @include('components.visual', ['component' => $component, 'number' => str_pad((string) $component->id, 2, '0', STR_PAD_LEFT), 'large' => true])
            </div>
        </section>

        <div class="detail-grid">
            <div class="detail-reading">
                <section class="reading-section">
                    <div class="reading-section__heading">
                        <span>01</span>
                        <h2>How it works</h2>
                    </div>
                    <div class="reading-copy" lang="en" dir="ltr">{{ $englishContent }}</div>
                </section>

                @if($arabicContent !== '')
                    <section class="reading-section reading-section--arabic" lang="ar" dir="rtl">
                        <div class="reading-section__heading">
                            <span>02</span>
                            <h2>الشرح بالعربية</h2>
                        </div>
                        <div class="reading-copy">{{ $arabicContent }}</div>
                    </section>
                @endif
            </div>

            <aside class="spec-panel">
                <div class="spec-panel__header">
                    <span>TECHNICAL PROFILE</span>
                    <span>SPEC / {{ str_pad((string) $component->id, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <h2>At a glance</h2>
                @if(is_array($component->specifications) && count($component->specifications))
                    <dl class="spec-list">
                        @foreach($component->specifications as $label => $value)
                            <div class="spec-row">
                                <dt>{{ $label }}</dt>
                                <dd>{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="spec-empty">Technical specifications have not been added yet.</p>
                @endif
                <a class="spec-panel__back" href="{{ route('components.index') }}">← Back to component index</a>
            </aside>
        </div>

        <div class="detail-endmark">
            <span>END OF COMPONENT FILE</span>
            <a href="{{ route('components.index') }}">Continue exploring <span aria-hidden="true">↗</span></a>
        </div>
    </div>
@endsection
