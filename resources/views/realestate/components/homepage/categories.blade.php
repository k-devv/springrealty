<section class="py-16 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-sm font-semibold text-slate-400 uppercase tracking-widest mb-2">Tatu City Developments</p>
            <h2 class="font-display text-4xl md:text-5xl font-bold tracking-tight">Browse by Development</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($developments as $dev)
                <a href="{{ route('properties.index', ['development' => $dev->name]) }}" class="group relative bg-white rounded-3xl overflow-hidden border border-slate-100 hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-500 h-72">
                    <img src="{{ $dev->cardImageUrl() }}" alt="{{ $dev->name }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <h3 class="text-xl font-bold text-white mb-1">{{ $dev->name }}</h3>
                        <p class="text-white/60 text-sm leading-relaxed">{{ $dev->tagline }}</p>
                        <div class="mt-3 flex items-center gap-2 text-white text-sm font-semibold">
                            View Units
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
