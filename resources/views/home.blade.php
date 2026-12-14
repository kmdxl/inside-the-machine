@extends('layouts.app')

@section('title', 'Understand the anatomy of a computer')
@section('meta_description', 'Explore the essential hardware inside a computer, from processing and memory to power, cooling, and storage.')

@section('content')
    <div class="shell">
        <section class="home-hero">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-line"></span> A FIELD GUIDE TO COMPUTER HARDWARE</p>
                <h1>The anatomy of <span>a computer.</span></h1>
                <p class="hero-lede">Every machine is a system of carefully connected parts. Learn what each component does, how it works, and why it matters.</p>
                <div class="hero-actions">
                    <a class="button button--primary" href="{{ route('components.index') }}">Explore the components <span aria-hidden="true">↗</span></a>
                    <a class="text-link" href="{{ route('about') }}">About this field guide <span aria-hidden="true">→</span></a>
                </div>
                <div class="hero-footnote">
                    <span class="status-dot"></span>
                    <span>BUILT FOR THE CURIOUS</span>
                    <span class="hero-footnote__divider"></span>
                    <span>EST. 001 / PC SYSTEMS</span>
                </div>
            </div>

            <div class="hero-visual" aria-label="Abstract technical illustration of a computer processor and circuit board" role="img">
                <div class="hero-visual__topline">
                    <span>PLATE 001</span>
                    <span>COMPUTER SYSTEM / OVERVIEW</span>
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
                    <div class="hero-chip-label hero-chip-label--top">CENTRAL PROCESSING UNIT <span>CPU / 01</span></div>
                    <div class="hero-chip-label hero-chip-label--bottom">SIGNAL · POWER · DATA</div>
                </div>
                <div class="hero-visual__footer">
                    <span>FIG. 01 — THE CORE</span>
                    <span>31° / SYSTEMS INDEX</span>
                </div>
            </div>
        </section>

        <div class="metrics-strip">
            <div class="metric">
                <span class="metric__value">{{ str_pad((string) $componentCount, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="metric__label">CORE COMPONENTS</span>
            </div>
            <div class="metric">
                <span class="metric__value">01</span>
                <span class="metric__label">CONNECTED SYSTEM</span>
            </div>
            <p class="metrics-note">A clear starting point for understanding the hardware that powers everyday computing.</p>
        </div>

        <section class="section-block">
            <div class="section-heading">
                <div>
                    <p class="eyebrow"><span class="eyebrow-line"></span> THE BUILDING BLOCKS</p>
                    <h2>Start with the <em>parts.</em></h2>
                </div>
                <a class="text-link section-heading__link" href="{{ route('components.index') }}">View all components <span aria-hidden="true">↗</span></a>
            </div>

            @if($featuredComponents->isNotEmpty())
                <div class="component-grid component-grid--featured">
                    @foreach($featuredComponents as $component)
                        @include('components.card', ['component' => $component, 'number' => sprintf('%02d', $loop->iteration)])
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <p>No component entries are available yet.</p>
                    <span>Run the component database seeder to populate the field guide.</span>
                </div>
            @endif
        </section>

        <section class="closing-note">
            <div class="closing-note__index">A BETTER WAY TO SEE THE MACHINE</div>
            <div>
                <h2>Understand the part.<br><em>See the whole.</em></h2>
                <p>Explore how processing, memory, storage, power, and cooling work together to make a computer function.</p>
            </div>
            <a class="round-link" href="{{ route('components.index') }}" aria-label="Browse all components">↗</a>
        </section>
    </div>
@endsection
