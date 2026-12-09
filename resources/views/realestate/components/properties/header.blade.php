@php
    $activeDev = $dev ?? null;
    $taglines = [
        'Jabali Towers' => 'Studios to penthouses on Thika Road, minutes from Tatu City.',
        'Porini Point' => 'Safari-inspired apartments overlooking the Tatu City wildlife sanctuary.',
        'NEXT Amani' => 'Modern apartments by a global developer, inside Tatu City.',
        '156 Elara' => 'An exclusive collection of 156 townhouses in Tatu City.',
        'Kijani Ridge' => 'Serviced plots with dam views for the home you design yourself.',
        'Silverhill' => 'Georgian-style townhouses by Unity Homes in Tatu City.',
        'Unity Parkside' => '2 & 3 bedroom apartments around a central park, next to the wildlife sanctuary in Tatu City.',
    ];
    $heroImages = [
        'Jabali Towers' => 'https://jabalitowers.com/wp-content/uploads/2025/11/jpeg-optimizer_residenceimg.png',
        'Porini Point' => 'https://www.tatucity.com/wp-content/uploads/2025/11/251110_FINAL_Aerial1_PORINI-POINT-scaled.jpg',
        'NEXT Amani' => 'https://static.tildacdn.one/tild3630-3833-4363-b161-356537633231/33.png',
        '156 Elara' => 'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/d7ec6b3eb3b9073932595d86e0fb032e/-eyJvdyI6IkNBUlRJRVIgQ0FSVEVSIFJFQUxUT1JTIn0%3D/prod-property-core-backend-media-brk/9543386/377b65f0-79b0-428e-954e-2defb7bc0e82.jpeg',
        'Kijani Ridge' => 'https://www.tatucity.com/wp-content/uploads/WhatsApp-Image-2024-10-30-at-22.14.11-3-1600x900.jpeg',
        'Silverhill' => 'https://unityhomes.co.ke/wp-content/uploads/2026/01/Silver-Hill-Clubhouse-Aerial-Shot-1024x576.webp',
        'Unity Parkside' => 'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Central-Park_exterior-view_dusk.webp',
    ];
    $cover = $activeDev ? ($heroImages[$activeDev] ?? null) : null;
    $count = 0;
    $from = null;
    $completion = null;
    if ($activeDev && isset($properties) && $properties->count()) {
        $count = $properties->count();
        $from = $properties->min('price');
        $completion = $properties->first()->completion_date;
        $withImage = $properties->first(fn ($p) => $p->images->count());
        $img = $withImage?->images->first();
        if (! $cover && $img) {
            $cover = str_starts_with($img->image, 'http') ? $img->image : asset('storage/'.$img->image);
        }
    }
@endphp

@if($activeDev)
    <section class="pt-24 px-4 md:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="relative rounded-3xl overflow-hidden h-[300px] md:h-[380px] bg-slate-900">
                @if($cover)
                    <img src="{{ $cover }}" alt="{{ $activeDev }}" class="absolute inset-0 w-full h-full object-cover">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/10"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">
                    <p class="text-xs font-semibold text-white/60 uppercase tracking-[0.2em] mb-2">Tatu City Development</p>
                    <h1 class="font-display text-4xl md:text-5xl font-bold tracking-tight text-white mb-3">{{ $activeDev }}</h1>
                    <p class="text-white/70 max-w-2xl text-sm md:text-base">{{ $taglines[$activeDev] ?? 'Premium homes in Tatu City.' }}</p>
                    <div class="mt-5 flex flex-wrap gap-x-8 gap-y-3 text-white">
                        @if($count)
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-white/50">Available</p>
                                <p class="font-semibold">{{ $count }} {{ \Illuminate\Support\Str::plural('unit', $count) }}</p>
                            </div>
                        @endif
                        @if($from)
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-white/50">From</p>
                                <p class="font-semibold">KES {{ number_format($from / 1000000, 1) }}M</p>
                            </div>
                        @endif
                        @if($completion)
                            <div>
                                <p class="text-[11px] uppercase tracking-wider text-white/50">Completion</p>
                                <p class="font-semibold">{{ $completion }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <section class="pt-28 pb-8 px-4 md:px-8">
        <div class="max-w-7xl mx-auto">
            <p class="text-sm font-semibold text-slate-400 uppercase tracking-widest mb-2">Explore</p>
            <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight mb-4">Browse Properties</h1>
            <p class="text-slate-500 text-lg max-w-xl">Find your perfect home from our curated collection of properties across Nairobi.</p>
        </div>
    </section>
@endif
