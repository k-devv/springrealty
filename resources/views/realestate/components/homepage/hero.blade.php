@php
    $heroColumns = [
        ['offset' => false, 'items' => collect(['porini-point', 'jabali-towers'])->map(fn ($slug) => $developments->firstWhere('slug', $slug))->filter()->values()],
        ['offset' => true, 'items' => collect(['unity-parkside', 'silverhill'])->map(fn ($slug) => $developments->firstWhere('slug', $slug))->filter()->values()],
    ];
@endphp

<section class="overflow-hidden px-4 pb-16 pt-28 md:px-8 md:pb-24 md:pt-32">
    <div class="mx-auto max-w-7xl">
        <div class="grid items-start gap-12 lg:grid-cols-12 xl:gap-16">
            <div class="lg:col-span-5 lg:pt-5">
                <div class="mb-6 flex items-center gap-3">
                    <span class="h-px w-8 bg-brass"></span>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-500">Spring Realty · Tatu City</p>
                </div>

                <h1 class="font-display text-[3.35rem] font-semibold leading-[0.97] tracking-[-0.035em] text-ink sm:text-6xl xl:text-[4.25rem]">
                    A considered<br>
                    address in<br>
                    <span class="font-normal italic text-forest">Tatu City.</span>
                </h1>

                <p class="mt-7 max-w-md text-[1.05rem] leading-relaxed text-slate-600">
                    Seven developments — from studio apartments to Georgian townhouses and serviced plots — brought together with clear, personal guidance.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-ink px-6 py-3.5 text-sm font-semibold text-bone transition-colors hover:bg-forest">
                        Explore the portfolio
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center rounded-lg border border-ink/15 px-6 py-3.5 text-sm font-semibold text-ink transition-colors hover:border-ink/40 hover:bg-white/50">
                        Speak to an adviser
                    </a>
                </div>

                <dl class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-ink/10 pt-6 sm:gap-5">
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.14em] text-slate-400">Developments</dt>
                        <dd class="mt-1 font-display text-[1.4rem] font-semibold text-ink sm:text-[1.75rem]">{{ $developments->count() }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.14em] text-slate-400">Homes &amp; plots</dt>
                        <dd class="mt-1 font-display text-[1.4rem] font-semibold text-ink sm:text-[1.75rem]">{{ number_format($propertyCount) }}</dd>
                    </div>
                    @if($entryPrice !== null)
                        <div>
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-slate-400">Entry guide</dt>
                            <dd class="mt-1 whitespace-nowrap font-display text-[1.4rem] font-semibold text-ink sm:text-[1.75rem]">KES {{ number_format((float) $entryPrice / 1000000, 1) }}M</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="lg:col-span-7">
                <div class="grid grid-cols-2 gap-4 sm:gap-5">
                    @foreach($heroColumns as $column)
                        <div class="space-y-5 {{ $column['offset'] ? 'pt-10 lg:pt-16' : '' }}">
                            @foreach($column['items'] as $development)
                                <a href="{{ route('properties.index', ['development' => $development->name]) }}" class="group block">
                                    <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-sand">
                                        <img src="{{ $development->heroImageUrl() }}" alt="{{ $development->name }}" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.025]">
                                    </div>
                                    <div class="mt-3 flex items-center justify-between gap-2">
                                        <span class="font-display text-[1.05rem] font-semibold leading-tight text-ink sm:text-[1.22rem]">{{ $development->name }}</span>
                                        <span class="shrink-0 text-[10px] font-semibold uppercase tracking-[0.15em] text-slate-400 transition-colors group-hover:text-forest"><span class="hidden sm:inline">View </span><span aria-hidden="true">→</span></span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
