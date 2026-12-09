@php
    $logos = [
        ['name' => 'Jabali Towers', 'type' => 'img', 'src' => 'https://jabalitowers.com/wp-content/uploads/2025/10/jabali_logo_white.png', 'filter' => 'brightness(0) invert(0.35)'],
        ['name' => 'Porini Point', 'type' => 'img', 'src' => 'https://porinipoint.com/wp-content/themes/porini-point/img/logo-porini-point-g.svg', 'filter' => 'grayscale(1) opacity(0.65)'],
        ['name' => 'Unity Parkside', 'type' => 'text', 'label' => 'UNITY PARKSIDE'],
        ['name' => 'NEXT Amani', 'type' => 'text', 'label' => 'NEXT AMANI'],
        ['name' => '156 Elara', 'type' => 'text', 'label' => '156 ELARA'],
        ['name' => 'Kijani Ridge', 'type' => 'text', 'label' => 'KIJANI RIDGE'],
        ['name' => 'Silverhill', 'type' => 'img', 'src' => 'https://unityhomes.co.ke/wp-content/uploads/2024/10/logo2018standard-transparency-v6.png', 'filter' => 'grayscale(1) opacity(0.65)'],
    ];
@endphp

<section class="py-10 bg-white border-b border-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-center text-[10px] uppercase tracking-[0.24em] text-stone-400 mb-7">Developments We Represent</p>

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 items-center gap-y-7 gap-x-4">
            @foreach($logos as $logo)
                <a href="{{ route('properties.index', ['development' => $logo['name']]) }}"
                   class="flex items-center justify-center h-10 group">
                    @if($logo['type'] === 'img')
                        <img src="{{ $logo['src'] }}" alt="{{ $logo['name'] }}"
                             class="max-h-8 w-auto object-contain opacity-60 group-hover:opacity-100 transition-opacity"
                             style="filter: {{ $logo['filter'] }};">
                    @else
                        <span class="text-[13px] font-semibold uppercase tracking-[0.14em] text-stone-500 group-hover:text-stone-800 transition-colors whitespace-nowrap">
                            {{ $logo['label'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="mt-9 flex justify-center">
            <div class="inline-flex items-center gap-2.5 rounded-full border border-stone-200 bg-stone-50/80 px-4 py-1.5">
                <span class="size-1.5 rounded-full bg-amber-500"></span>
                <span class="text-[10px] uppercase tracking-[0.16em] text-stone-500">
                    Tatu City — World Architecture Festival 2026 winner, Masterplanning
                </span>
            </div>
        </div>
    </div>
</section>
