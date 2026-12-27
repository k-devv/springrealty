<section class="border-y border-ink/10 bg-white/45">
    <div class="mx-auto max-w-7xl px-4 py-7 md:px-8">
        <p class="text-center text-[10px] font-semibold uppercase tracking-[0.24em] text-slate-400">Developments represented</p>
        <div class="mt-5 grid grid-cols-2 gap-x-4 gap-y-4 sm:grid-cols-4 lg:grid-cols-7">
            @foreach($developments as $index => $development)
                <a href="{{ route('properties.index', ['development' => $development->name]) }}" class="group flex items-baseline justify-center gap-2 text-center">
                    <span class="text-[10px] tabular-nums text-slate-400">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="font-display text-[1.05rem] font-medium text-slate-600 transition-colors group-hover:text-ink">{{ $development->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
