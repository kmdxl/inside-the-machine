<div class="component-art component-art--{{ \Illuminate\Support\Str::slug($component->category) }}{{ !empty($large) ? ' component-art--large' : '' }}" @if(!$component->image_path || !is_file(public_path($component->image_path))) aria-hidden="true" @endif>
    <span class="component-art__index" aria-hidden="true">{{ $number ?? '01' }}</span>

    @if($component->image_path && is_file(public_path($component->image_path)))
        <img
            class="component-art__photo"
            src="{{ asset($component->image_path) }}"
            alt="{{ $component->localizedTitle() }}"
            width="1200"
            height="900"
            loading="{{ !empty($large) ? 'eager' : 'lazy' }}"
            decoding="async"
        >
        <span class="component-art__scrim" aria-hidden="true"></span>
    @else
        <svg viewBox="0 0 280 170" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            @switch($component->category)
                @case('Processor')
                    <rect x="91" y="39" width="98" height="92" rx="9" stroke="currentColor" stroke-width="2"/>
                    <rect x="111" y="59" width="58" height="52" rx="4" stroke="currentColor" stroke-width="2"/>
                    <path d="M105 27v12m18-12v12m18-12v12m18-12v12m18-12v12M105 131v12m18-12v12m18-12v12m18-12v12m18-12v12M79 55h12m-12 18h12m-12 18h12m-12 18h12m98-54h12m-12 18h12m-12 18h12m-12 18h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M125 85h30m-15-15v30" stroke="currentColor" stroke-width="1.5" opacity=".65"/>
                    @break
                @case('Graphics')
                    <rect x="38" y="51" width="204" height="68" rx="10" stroke="currentColor" stroke-width="2"/>
                    <circle cx="91" cy="85" r="22" stroke="currentColor" stroke-width="2"/>
                    <circle cx="91" cy="85" r="5" fill="currentColor"/>
                    <circle cx="153" cy="85" r="22" stroke="currentColor" stroke-width="2"/>
                    <circle cx="153" cy="85" r="5" fill="currentColor"/>
                    <path d="M175 85h40m-164 34v9h15v-9m21 0v9h15v-9M207 65h18m-18 12h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    @break
                @case('Memory')
                    <rect x="88" y="26" width="42" height="118" rx="5" stroke="currentColor" stroke-width="2"/>
                    <rect x="150" y="26" width="42" height="118" rx="5" stroke="currentColor" stroke-width="2"/>
                    <path d="M97 43h24m-24 19h24m-24 19h24m-24 19h24m-24 19h24m-24 25v-8m10 8v-8m10 8v-8m23 0v-8m10 8v-8m10 8v-8m10 8v-8m-10-106h24m-24 19h24m-24 19h24m-24 19h24m-24 19h24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    @break
                @case('Mainboard')
                    <rect x="63" y="22" width="154" height="126" rx="9" stroke="currentColor" stroke-width="2"/>
                    <rect x="89" y="44" width="52" height="48" rx="4" stroke="currentColor" stroke-width="2"/>
                    <rect x="158" y="43" width="39" height="18" rx="3" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M158 73h39m-39 9h39m-39 9h24M89 105h108m-108 10h80m-80 10h54" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="75" cy="35" r="3" fill="currentColor"/><circle cx="205" cy="135" r="3" fill="currentColor"/>
                    @break
                @case('Storage')
                    <rect x="67" y="36" width="146" height="43" rx="7" stroke="currentColor" stroke-width="2"/>
                    <rect x="84" y="91" width="112" height="43" rx="7" stroke="currentColor" stroke-width="2"/>
                    <circle cx="91" cy="57.5" r="7" stroke="currentColor" stroke-width="1.5"/>
                    <circle cx="101" cy="112.5" r="7" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M119 55h76m-55 56h43" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    @break
                @case('Power')
                    <rect x="76" y="34" width="128" height="102" rx="9" stroke="currentColor" stroke-width="2"/>
                    <circle cx="139" cy="85" r="34" stroke="currentColor" stroke-width="2"/>
                    <circle cx="139" cy="85" r="6" fill="currentColor"/>
                    <path d="M139 51c12 14 13 23 0 34-13-11-12-20 0-34Zm34 34c-14 12-23 13-34 0 11-13 20-12 34 0Zm-34 34c-12-14-13-23 0-34 13 11 12 20 0 34Zm-34-34c14-12 23-13 34 0-11 13-20 12-34 0Z" stroke="currentColor" stroke-width="1.3" opacity=".7"/>
                    <path d="M91 24v10m96-10v10M91 136v10m96-10v10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    @break
                @case('Cooling')
                    <circle cx="140" cy="85" r="54" stroke="currentColor" stroke-width="2"/>
                    <circle cx="140" cy="85" r="11" stroke="currentColor" stroke-width="2"/>
                    <path d="M140 74c-21-32-3-42 11-32 11 8 7 22-11 32Zm11 11c32-21 42-3 32 11-8 11-22 7-32-11Zm-11 11c21 32 3 42-11 32-11-8-7-22 11-32Zm-11-11c-32 21-42 3-32-11 8-11 22-7 32 11Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    @break
                @case('Chassis')
                    <rect x="91" y="18" width="98" height="134" rx="8" stroke="currentColor" stroke-width="2"/>
                    <path d="M107 35h66v101h-66z" stroke="currentColor" stroke-width="1.5"/>
                    <circle cx="140" cy="63" r="17" stroke="currentColor" stroke-width="2"/>
                    <circle cx="140" cy="63" r="4" fill="currentColor"/>
                    <path d="M119 108h42m-42 10h42m-42 10h25" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="173" cy="29" r="2" fill="currentColor"/>
                    @break
                @default
                    <rect x="88" y="34" width="104" height="102" rx="9" stroke="currentColor" stroke-width="2"/>
                    <path d="M108 54h64v62h-64zM120 85h40m-20-20v40" stroke="currentColor" stroke-width="2"/>
            @endswitch
        </svg>
    @endif
</div>