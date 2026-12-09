@php
    $brands = [
        ['name' => 'Jabali Towers', 'route' => 'Jabali Towers'],
        ['name' => 'Porini Point', 'route' => 'Porini Point'],
        ['name' => 'Unity Parkside', 'route' => 'Unity Parkside'],
        ['name' => 'NEXT Amani', 'route' => 'NEXT Amani'],
        ['name' => '156 Elara', 'route' => '156 Elara'],
        ['name' => 'Kijani Ridge', 'route' => 'Kijani Ridge'],
        ['name' => 'Silverhill', 'route' => 'Silverhill'],
    ];
@endphp

<section class="py-12 bg-white border-b border-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-center text-xs uppercase tracking-[0.2em] text-stone-400 mb-8 font-medium">Developments We Represent</p>
        <div class="grid grid-cols-3 md:grid-cols-7 items-center gap-8 md:gap-6">
            <a href="{{ route('properties.index', ['development' => 'Jabali Towers']) }}" class="flex justify-center items-center h-16 group">
                <img src="https://jabalitowers.com/wp-content/uploads/2025/10/jabali_logo_white.png" alt="Jabali Towers" class="max-h-12 w-auto object-contain" style="filter: brightness(0) invert(0.2);">
            </a>
            <a href="{{ route('properties.index', ['development' => 'Porini Point']) }}" class="flex justify-center items-center h-16 group">
                <img src="https://porinipoint.com/wp-content/themes/porini-point/img/logo-porini-point-g.svg" alt="Porini Point" class="max-h-14 w-auto object-contain">
            </a>
            <a href="{{ route('properties.index', ['development' => 'Unity Parkside']) }}" class="flex flex-col justify-center items-center h-16 group leading-none">
                <span class="text-lg font-bold tracking-tight text-stone-800" style="font-family: 'Playfair Display', serif;">UNITY <span class="text-rose-600">PARKSIDE</span></span>
                <span class="mt-1 text-[9px] uppercase tracking-[0.18em] text-stone-400">2 &amp; 3 Bed Apartments</span>
            </a>
            <a href="{{ route('properties.index', ['development' => 'NEXT Amani']) }}" class="flex justify-center items-center h-16 group">
                <span class="text-xl font-bold tracking-tight text-stone-800" style="font-family: 'Playfair Display', serif;">NEXT <span class="text-emerald-700">AMANI</span></span>
            </a>
            <a href="{{ route('properties.index', ['development' => '156 Elara']) }}" class="flex justify-center items-center h-16 group">
                <span class="text-xl font-bold tracking-tight text-stone-800" style="font-family: 'Playfair Display', serif;">156 <span class="text-amber-700">ELARA</span></span>
            </a>
            <a href="{{ route('properties.index', ['development' => 'Kijani Ridge']) }}" class="flex justify-center items-center h-16 group">
                <span class="text-xl font-bold tracking-tight text-stone-800" style="font-family: 'Playfair Display', serif;">Kijani <span class="text-teal-600">Ridge</span></span>
            </a>
            <a href="{{ route('properties.index', ['development' => 'Silverhill']) }}" class="flex justify-center items-center h-16 group">
                <img src="https://unityhomes.co.ke/wp-content/uploads/2024/10/logo2018standard-transparency-v6.png" alt="Silverhill by Unity Homes" class="max-h-12 w-auto object-contain">
            </a>
        </div>

        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-x-3 gap-y-1 text-center">
            <span class="text-[10px] uppercase tracking-[0.18em] text-amber-600 font-semibold">Award-winning masterplan</span>
            <span class="hidden sm:inline text-stone-300">·</span>
            <span class="text-xs text-stone-500">Tatu City — winner, World Architecture Festival 2026, Future Projects: Masterplanning</span>
        </div>
    </div>
</section>
