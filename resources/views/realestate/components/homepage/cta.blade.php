@php
    $ctaDevelopment = $developments->firstWhere('slug', 'kijani-ridge') ?? $developments->first();
@endphp

<section class="px-4 py-16 md:px-8 md:py-24">
    <div class="mx-auto max-w-7xl">
        <div class="grid overflow-hidden rounded-2xl bg-ink lg:grid-cols-12">
            <div class="px-8 py-12 md:px-14 md:py-16 lg:col-span-7 xl:col-span-6">
                <div class="flex items-center gap-3">
                    <span class="h-px w-8 bg-brass"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-brass">Start a conversation</p>
                </div>

                <h2 class="mt-6 font-display text-4xl font-semibold leading-[1.05] tracking-[-0.025em] text-bone md:text-5xl">
                    <span class="block">Find your place</span>
                    <span class="block">in <span class="font-normal italic">Tatu City.</span></span>
                </h2>
                <p class="mt-5 max-w-lg text-[1.05rem] leading-relaxed text-bone/65">
                    Tell us what you are looking for and we will help you compare the right apartments, townhouses or serviced plots — clearly and without pressure.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-lg bg-bone px-6 py-3.5 text-sm font-semibold text-ink transition-colors hover:bg-white">
                        Speak to an adviser
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('properties.index') }}" class="inline-flex items-center rounded-lg border border-bone/20 px-6 py-3.5 text-sm font-semibold text-bone transition-colors hover:border-bone/50 hover:bg-white/5">
                        Browse residences
                    </a>
                </div>

                <p class="mt-7 text-sm text-bone/50">
                    Prefer to talk?
                    <a href="tel:+254757896465" class="font-semibold text-bone/80 underline decoration-brass/60 underline-offset-4 transition-colors hover:text-bone">Call +254 757 896 465</a>
                </p>
            </div>

            <div class="relative min-h-[280px] sm:min-h-[340px] lg:col-span-5 lg:min-h-full xl:col-span-6">
                @if($ctaDevelopment)
                    <img src="{{ $ctaDevelopment->heroImageUrl() }}" alt="{{ $ctaDevelopment->name }}, Tatu City" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                    <div class="pointer-events-none absolute inset-0 hidden lg:block" style="background: linear-gradient(90deg, #17211B 0%, rgba(23, 33, 27, 0.55) 22%, rgba(23, 33, 27, 0) 58%);"></div>
                    <div class="pointer-events-none absolute inset-0 lg:hidden" style="background: linear-gradient(180deg, #17211B 0%, rgba(23, 33, 27, 0) 55%);"></div>
                @endif
            </div>
        </div>
    </div>
</section>
