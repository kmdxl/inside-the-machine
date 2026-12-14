@extends('layouts.app')

@section('title', 'Explore the components')
@section('meta_description', 'Browse the essential components of a personal computer and learn how each part contributes to the system.')

@section('content')
    <div class="shell page-shell">
        <section class="page-intro page-intro--catalog">
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> THE COMPONENT INDEX / 001–008</p>
                <h1>Know what is <em>inside.</em></h1>
                <p class="page-lede">A component-by-component guide to the hardware that turns individual parts into a working computer.</p>
            </div>
            <div class="page-intro__aside">
                <span class="page-intro__count">{{ str_pad((string) $components->count(), 2, '0', STR_PAD_LEFT) }}</span>
                <span>REFERENCE ENTRIES</span>
            </div>
        </section>

        <div class="catalog-toolbar">
            <span>ALL COMPONENTS</span>
            <span>ORDERED BY SYSTEM LAYER <i></i></span>
        </div>

        @if($components->isNotEmpty())
            <div class="component-grid">
                @foreach($components as $component)
                    @include('components.card', ['component' => $component, 'number' => sprintf('%02d', $loop->iteration)])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <p>The component index is empty.</p>
                <span>Run the component database seeder to add the initial reference entries.</span>
            </div>
        @endif

        <div class="catalog-footnote">
            <span>END OF INDEX</span>
            <span>MORE KNOWLEDGE / LESS GUESSWORK</span>
        </div>
    </div>
@endsection
