@php
    $brandImages = [
        'jabali-towers' => ['file' => 'brand/jabali-towers.png', 'alt' => 'Jabali Towers', 'class' => 'h-10 sm:h-11', 'width' => 1420, 'height' => 520],
        'porini-point' => ['file' => 'brand/porini-point.svg', 'alt' => 'Porini Point', 'class' => 'h-12 sm:h-14', 'width' => 311, 'height' => 332],
        'silverhill' => ['file' => 'brand/unity-homes.png', 'alt' => 'Silverhill by Unity Homes', 'class' => 'h-8 sm:h-9', 'width' => 2400, 'height' => 600],
    ];

    $brandWords = [
        'next-amani' => ['lead' => 'NEXT', 'accent' => 'AMANI', 'color' => 'text-emerald-700'],
        '156-elara' => ['lead' => '156', 'accent' => 'ELARA', 'color' => 'text-amber-700'],
        'kijani-ridge' => ['lead' => 'Kijani', 'accent' => 'Ridge', 'color' => 'text-teal-600'],
        'unity-parkside' => ['lead' => 'Unity', 'accent' => 'Parkside', 'color' => 'text-rose-500'],
    ];
@endphp

<section class="border-b border-ink/10 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-10 md:px-8 md:py-12">
        <p class="text-center text-[10px] font-semibold uppercase tracking-[0.24em] text-slate-400">Developments We Represent</p>

        <div class="mt-7 flex flex-wrap items-center justify-center gap-x-8 gap-y-6 lg:gap-x-10">
            @foreach($developments as $development)
                @php
                    $image = $brandImages[$development->slug] ?? null;
                    $words = $brandWords[$development->slug] ?? null;
                @endphp

                <a href="{{ route('properties.index', ['development' => $development->name]) }}" class="group flex h-14 min-w-[136px] items-center justify-center px-1" aria-label="{{ $development->name }}">
                    @if($image)
                        <img src="{{ asset($image['file']) }}" alt="{{ $image['alt'] }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}" class="{{ $image['class'] }} w-auto max-w-full object-contain transition-opacity duration-300 group-hover:opacity-65">
                    @elseif($words)
                        <span class="whitespace-nowrap font-display text-lg font-bold tracking-tight text-slate-800 sm:text-xl">{{ $words['lead'] }} <span class="{{ $words['color'] }}">{{ $words['accent'] }}</span></span>
                    @else
                        <span class="whitespace-nowrap font-display text-lg font-semibold tracking-tight text-slate-800 sm:text-xl">{{ $development->name }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
