<article class="component-card">
    <a class="component-card__link" href="{{ route('components.show', $component->id) }}">
        @include('components.visual', ['component' => $component, 'number' => $number ?? '01'])

        <div class="component-card__body">
            <div class="component-card__meta">
                <span>{{ $component->category }}</span>
                <span>NO. {{ $number ?? '01' }}</span>
            </div>
            <h3>{{ $component->title }}</h3>
            @php($summaryParts = explode('|', $component->summary, 2))
            <p class="component-card__summary">{{ trim($summaryParts[0]) }}</p>
            @if(isset($summaryParts[1]))
                <p class="component-card__summary component-card__summary--ar" lang="ar" dir="rtl">{{ trim($summaryParts[1]) }}</p>
            @endif
            <span class="component-card__read">Explore component <span aria-hidden="true">↗</span></span>
        </div>
    </a>
</article>
