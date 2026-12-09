<footer class="bg-white border-t border-slate-100 mt-16">
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-sm">SR</span>
                    </div>
                    <span class="text-lg font-bold">Spring Realty</span>
                </div>
                <p class="text-slate-500 max-w-sm leading-relaxed">Your specialist in Tatu City properties. From luxury apartments at Jabali Towers to safari-inspired living at Porini Point — we help you find the perfect home in Nairobi's most exciting new city.</p>
                <div class="flex items-center gap-3 mt-5">
                    <a href="https://wa.me/254757896465?text=Hi%20Spring%20Realty!%20I%27m%20interested%20in%20Tatu%20City%20properties." target="_blank" rel="noopener noreferrer" class="w-9 h-9 bg-[#25D366] rounded-full flex items-center justify-center text-white hover:bg-[#1da851] transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                    <a href="tel:+254757896465" class="w-9 h-9 bg-slate-100 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-900 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 mb-4">Developments</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('properties.index', ['development' => 'Jabali Towers']) }}" class="text-slate-500 hover:text-slate-900 transition-colors text-sm">Jabali Towers</a></li>
                    <li><a href="{{ route('properties.index', ['development' => 'Porini Point']) }}" class="text-slate-500 hover:text-slate-900 transition-colors text-sm">Porini Point</a></li>
                    <li><a href="{{ route('properties.index', ['development' => 'NEXT Amani']) }}" class="text-slate-500 hover:text-slate-900 transition-colors text-sm">NEXT Amani</a></li>
                    <li><a href="{{ route('properties.index', ['development' => '156 Elara']) }}" class="text-slate-500 hover:text-slate-900 transition-colors text-sm">156 Elara</a></li>
                    <li><a href="{{ route('properties.index', ['development' => 'Kijani Ridge']) }}" class="text-slate-500 hover:text-slate-900 transition-colors text-sm">Kijani Ridge</a></li>
                    <li><a href="{{ route('properties.index', ['development' => 'Silverhill']) }}" class="text-slate-500 hover:text-slate-900 transition-colors text-sm">Silverhill</a></li>
                    <li><a href="{{ route('properties.index', ['development' => 'Unity Parkside']) }}" class="text-slate-500 hover:text-slate-900 transition-colors text-sm">Unity Parkside</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 mb-4">Contact</h4>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 text-slate-500 text-sm">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        +254 757 896 465
                    </li>
                    <li class="flex items-center gap-2 text-slate-500 text-sm">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        info@springreallty.com
                    </li>
                    <li class="flex items-start gap-2 text-slate-500 text-sm">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Tatu City, Nairobi
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 rounded-2xl border border-slate-100 bg-slate-50/60 px-5 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-3 text-center sm:text-left">
                <svg class="w-5 h-5 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                <p class="text-sm text-slate-600">
                    <span class="font-semibold text-slate-900">Tatu City</span> — winner, World Architecture Festival 2026, Future Projects: Masterplanning
                </p>
            </div>
            <span class="text-[11px] uppercase tracking-[0.16em] text-slate-400 shrink-0">Award-winning masterplan</span>
        </div>

        <div class="border-t border-slate-100 mt-8 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-slate-400 text-sm">&copy; {{ date('Y') }} Spring Realty. All rights reserved.</p>
            <p class="text-slate-400 text-xs">Developed by 0703626374 | Specialists in Tatu City, Nairobi</p>
        </div>
    </div>
</footer>
