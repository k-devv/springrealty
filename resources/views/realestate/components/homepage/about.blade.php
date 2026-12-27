@php
    $aboutDevelopment = $developments->firstWhere('slug', 'kijani-ridge') ?? $developments->first();
@endphp

<section class="border-y border-ink/10 bg-white px-4 py-20 md:px-8 md:py-24">
    <div class="mx-auto grid max-w-7xl items-center gap-10 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-6">
            <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-sand">
                @if($aboutDevelopment)
                    <img src="{{ $aboutDevelopment->heroImageUrl() }}" alt="{{ $aboutDevelopment->name }}, Tatu City" loading="lazy" class="h-full w-full object-cover">
                @endif
            </div>
            <div class="mt-3 flex items-center justify-between text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                <span>{{ $aboutDevelopment?->name }}</span>
                <span>Tatu City · Kiambu County</span>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="mb-4 flex items-center gap-3">
                <span class="h-px w-8 bg-brass"></span>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">The bigger picture</p>
            </div>
            <h2 class="font-display text-4xl font-semibold leading-[1.05] tracking-[-0.025em] text-ink md:text-5xl">
                <span class="block">A new city,</span>
                <span class="block">with room to live.</span>
            </h2>
            <p class="mt-6 text-base leading-relaxed text-slate-600">
                Tatu City brings homes, schools, workplaces and open space together in a 5,000-acre master-planned district in Kiambu County, around half an hour from Nairobi's centre.
            </p>
            <p class="mt-4 text-base leading-relaxed text-slate-600">
                Spring Realty works across its residential developments, helping buyers compare seven distinct addresses without the noise.
            </p>

            <div class="mt-8 divide-y divide-ink/10 border-y border-ink/10">
                <div class="grid grid-cols-[2rem_1fr] gap-4 py-4">
                    <span class="pt-0.5 text-[11px] font-semibold tabular-nums text-brass">01</span>
                    <div>
                        <h3 class="font-semibold text-ink">One clear comparison</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500">Apartments, townhouses and serviced plots, reviewed side by side.</p>
                    </div>
                </div>
                <div class="grid grid-cols-[2rem_1fr] gap-4 py-4">
                    <span class="pt-0.5 text-[11px] font-semibold tabular-nums text-brass">02</span>
                    <div>
                        <h3 class="font-semibold text-ink">Current information</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500">Availability, pricing and payment plans kept up to date by the people managing the listings.</p>
                    </div>
                </div>
                <div class="grid grid-cols-[2rem_1fr] gap-4 py-4">
                    <span class="pt-0.5 text-[11px] font-semibold tabular-nums text-brass">03</span>
                    <div>
                        <h3 class="font-semibold text-ink">A single point of contact</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500">From first question to viewing, you deal with one adviser.</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('about') }}" class="group mt-7 inline-flex items-center gap-2 text-sm font-semibold text-ink transition-colors hover:text-forest">
                More about Spring Realty
                <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>
