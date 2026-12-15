<article class="component-card" data-reveal>
    <a class="component-card__link" href="{{ route('components.show', $component->id) }}">
        @include('components.visual', ['component' => $component, 'number' => $number ?? '01'])

        <div class="component-card__body">
            <div class="component-card__meta">
                <span>{{ $component->localizedCategory() }}</span>
                <span>{{ __('ui.card.number') }} {{ $number ?? '01' }}</span>
            </div>
            <h3>{{ $component->localizedTitle() }}</h3>
            <p class="component-card__summary" lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">{{ $component->localizedSummary() }}</p>
            <span class="component-card__read">{{ __('ui.card.explore') }} <span aria-hidden="true">↗</span></span>
        </div>
    </a>
</article>
