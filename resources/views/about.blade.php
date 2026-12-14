@extends('layouts.app')

@section('title', 'About the field guide')
@section('meta_description', 'Learn about the purpose, approach, and design principles behind Inside the Machine.')

@section('content')
    <div class="shell page-shell">
        <section class="page-intro about-intro">
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> ABOUT THE PROJECT / 001</p>
                <h1>Curiosity, <em>engineered.</em></h1>
                <p class="page-lede">Inside the Machine is a focused field guide to the components that make a personal computer work.</p>
            </div>
            <div class="about-stamp" aria-hidden="true">
                <span>ITM</span>
                <small>EST. 001</small>
            </div>
        </section>

        <section class="about-body">
            <div class="about-body__label">THE IDEA</div>
            <div class="about-body__content">
                <h2>A computer is a conversation between parts.</h2>
                <p>Processing, memory, storage, power, and cooling are often introduced as separate topics. In a working computer, they are connected layers of one system. This guide makes those relationships easier to understand, one component at a time.</p>
                <p>Each entry combines a practical explanation with a concise technical profile. The aim is not to overwhelm the reader with specifications, but to make the purpose of each part clear before exploring its details.</p>
            </div>
        </section>

        <section class="about-principles">
            <div class="about-principle">
                <span>01 / CLARITY</span>
                <h3>Explain the purpose.</h3>
                <p>Start with what a component does, then introduce the technical details that give it meaning.</p>
            </div>
            <div class="about-principle">
                <span>02 / CONNECTION</span>
                <h3>Show the relationships.</h3>
                <p>Understand each component as part of a connected system, not as an isolated specification sheet.</p>
            </div>
            <div class="about-principle">
                <span>03 / CRAFT</span>
                <h3>Make knowledge readable.</h3>
                <p>Use considered typography, structured information, and a calm interface that works across devices.</p>
            </div>
        </section>

        <section class="about-bottom">
            <p class="eyebrow"><span class="eyebrow-line"></span> BEGIN WITH THE BUILDING BLOCKS</p>
            <a class="button button--primary" href="{{ route('components.index') }}">Browse the component index <span aria-hidden="true">↗</span></a>
        </section>
    </div>
@endsection
