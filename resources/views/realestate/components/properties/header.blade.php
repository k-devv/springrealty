@php
    $activeDev = $activeDevelopment ?? null;
    $cover = $activeDev?->heroImageUrl();
    $count = 0;
    $from = null;
    $completion = null;
    if ($activeDev && isset($properties) && $properties->count()) {
        $count = $properties->count();
        $from = $properties->min('price');
        $completion = $properties->first()->completion_date;
        if (! $cover) {
            $cover = $properties->first()?->displayImageUrl();
        }
    }
@endphp

@if($activeDev)
    <section class="pt-24 px-4 md:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="relative rounded-3xl overflow-hidden h-[300px] md:h-[380px] bg-slate-900">
                @if($cover)
                    <img src="{{ $cover }}" alt="{{ $activeDev->name }}" class="absolute inset-0 w-full h-full object-cover">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/10"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">
                    <p class="text-xs font-semibold text-white/60 uppercase tracking-[0.2em] mb-2">Tatu City Development</p>
                    <h1 class="font-display text-4xl md:text-5xl font-bold tracking-tight text-white mb-3">{{ $activeDev->name }}</h1>
                    <p class="text-white/70 max-w-2xl text-sm md:text-base">{{ $activeDev->hero_description ?: 'Premium homes in Tatu City.' }}</p>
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
