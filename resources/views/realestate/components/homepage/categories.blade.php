<section class="px-4 py-20 md:px-8 md:py-24">
    <div class="mx-auto max-w-7xl">
        <div class="mb-10 max-w-2xl">
            <div class="mb-4 flex items-center gap-3">
                <span class="h-px w-8 bg-brass"></span>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">The portfolio</p>
            </div>
            <h2 class="font-display text-4xl font-semibold leading-tight tracking-[-0.025em] text-ink md:text-5xl">Browse by Development</h2>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600">Apartments, townhouses and serviced plots across seven distinct Tatu City addresses.</p>
        </div>

        <div class="grid grid-cols-1 gap-x-5 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($developments as $development)
                <a href="{{ route('properties.index', ['development' => $development->name]) }}" class="group flex h-full flex-col">
                    <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-sand">
                        @if($development->cardImageUrl())
                            <img src="{{ $development->cardImageUrl() }}" alt="{{ $development->name }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.025]">
                        @endif
                    </div>
                    <div class="mt-4 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="font-display text-[1.55rem] font-semibold leading-tight text-ink">{{ $development->name }}</h3>
                            <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">{{ $development->developer }}</p>
                        </div>
                        <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-ink/10 text-sm text-slate-500 transition-colors group-hover:border-ink group-hover:bg-ink group-hover:text-bone" aria-hidden="true">→</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $development->tagline }}</p>
                </a>
            @endforeach

            <a href="{{ route('properties.index') }}" class="group flex h-full min-h-[300px] flex-col justify-between rounded-2xl bg-ink p-7 text-bone transition-colors hover:bg-forest">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-brass">Full portfolio</p>
                    <h3 class="mt-4 font-display text-[2rem] font-semibold leading-tight tracking-[-0.02em]">Find the right fit.</h3>
                    <p class="mt-3 text-sm leading-relaxed text-bone/65">Compare all {{ number_format($propertyCount) }} residences and plots across {{ $developments->count() }} developments.</p>
                </div>
                <span class="inline-flex items-center gap-2 text-sm font-semibold">
                    View all properties
                    <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                </span>
            </a>
        </div>
    </div>
</section>
