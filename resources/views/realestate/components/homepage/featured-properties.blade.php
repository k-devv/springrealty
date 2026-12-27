<section class="px-4 py-20 md:px-8 md:py-24">
    <div class="mx-auto max-w-7xl">
        <div class="mb-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
                <div class="mb-4 flex items-center gap-3">
                    <span class="h-px w-8 bg-brass"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Featured residences</p>
                </div>
                <h2 class="font-display text-4xl font-semibold leading-tight tracking-[-0.025em] text-ink md:text-5xl">A closer look at the portfolio.</h2>
            </div>
            <a href="{{ route('properties.index') }}" class="group inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-slate-600 transition-colors hover:text-ink">
                View all {{ number_format($propertyCount) }} properties
                <span class="transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
            </a>
        </div>

        @if($properties->isNotEmpty())
            <div class="grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($properties as $property)
                    @php
                        $image = $property->displayImageUrl();
                        $specs = [];
                        if (($property->bedrooms ?? 0) > 0) {
                            $specs[] = $property->bedrooms.' '.\Illuminate\Support\Str::plural('bed', $property->bedrooms);
                        }
                        if ($property->bathrooms) {
                            $bathrooms = (float) $property->bathrooms;
                            $bathLabel = fmod($bathrooms, 1.0) === 0.0
                                ? (string) (int) $bathrooms
                                : rtrim(rtrim(number_format($bathrooms, 1, '.', ''), '0'), '.');
                            $specs[] = $bathLabel.' '.\Illuminate\Support\Str::plural('bath', (int) ceil($bathrooms));
                        }
                        if ($property->size_sqm) {
                            $specs[] = number_format((float) $property->size_sqm).' sqm';
                        }
                        $statusLabel = config('properties.statuses.'.$property->status, ucfirst(str_replace('_', ' ', $property->status)));
                    @endphp

                    <a href="{{ route('properties.show', $property->slug) }}" class="group flex h-full flex-col">
                        <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-sand">
                            @if($image)
                                <img src="{{ $image }}" alt="{{ $property->title }}" loading="lazy" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.025]">
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col pt-4">
                            <div class="flex items-center justify-between gap-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                                <span>{{ $property->development?->developer }}</span>
                                <span>{{ $statusLabel }}</span>
                            </div>

                            <h3 class="mt-2 min-h-[3.35rem] font-display text-[1.55rem] font-semibold leading-[1.08] tracking-[-0.015em] text-ink transition-colors group-hover:text-forest">{{ $property->title }}</h3>
                            <p class="mt-2 text-sm text-slate-500">{{ $property->city ?: 'Tatu City' }}</p>

                            <div class="mt-auto flex items-end justify-between gap-4 border-t border-ink/10 pt-4">
                                <p class="text-[1.05rem] font-semibold text-ink">KES {{ number_format((float) $property->price) }}</p>
                                @if($specs)
                                    <p class="text-right text-xs text-slate-500">{{ implode(' · ', $specs) }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-ink/10 bg-white p-12 text-center">
                <p class="text-slate-500">Residences are being prepared for the portfolio.</p>
                <a href="{{ route('properties.index') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-ink">Browse properties <span aria-hidden="true">→</span></a>
            </div>
        @endif
    </div>
</section>
