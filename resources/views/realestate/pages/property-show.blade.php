@extends('realestate.layout.app')

@section('seoTitle', $property->title . ' | ' . $property->developer . ' — Spring Realty')
@section('seoDescription', $property->title . ' in Tatu City, Nairobi. ' . ($property->bedrooms ? $property->bedrooms . ' beds, ' : '') . ($property->bathrooms ? $property->bathrooms . ' baths, ' : '') . ($property->size_sqm ? $property->size_sqm . ' sqm. ' : '') . 'From KES ' . number_format($property->price) . '. Developer: ' . $property->developer . '. Payment plan available.')
@section('seoImage', $property->images->first() ? (str_starts_with($property->images->first()->image, 'http') ? $property->images->first()->image : asset('storage/' . $property->images->first()->image)) : 'https://springreallty.com/images/og-default.jpg')
@section('seoUrl', url()->current())
@section('seoType', 'article')

@php
    // Fallback images for developments (same as property-card.blade.php)
    $developmentImages = [
        'Jabali Towers' => [
            'https://jabalitowers.com/wp-content/uploads/2025/11/jpeg-optimizer_residenceimg.png',
            'https://jabalitowers.com/wp-content/uploads/2026/03/elevations-scaled.jpg',
        ],
        'NEXT Amani' => [
            'https://static.tildacdn.one/tild3630-3833-4363-b161-356537633231/33.png',
            'https://static.tildacdn.one/tild3036-3033-4465-b239-356638616531/_2025-11-20_12454037.png',
        ],
        'Porini Point' => [
            'https://www.tatucity.com/wp-content/uploads/2025/11/251110_FINAL_Aerial1_PORINI-POINT-scaled.jpg',
            'https://jabalitowers.com/wp-content/uploads/2025/12/251110_TATU-CreatShot03-PORINI-POINT.jpg',
        ],
        '156 Elara' => [
            'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/d7ec6b3eb3b9073932595d86e0fb032e/-eyJvdyI6IkNBUlRJRVIgQ0FSVEVSIFJFQUxUT1JTIn0%3D/prod-property-core-backend-media-brk/9543386/377b65f0-79b0-428e-954e-2defb7bc0e82.jpeg',
            'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/ff74fb59a510953c5610f081af041e77/-/prod-property-core-backend-media-brk/9543389/4c345090-e59a-46ac-8f5a-509c68c53dc3.jpeg',
            'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/51bb650110f0af1a33d8665a2e79de64/-/prod-property-core-backend-media-brk/9543392/fdaa248d-6d28-4e11-b553-188b0f24bc3c.jpeg',
            'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/0fc67d1a2383b4f5bc43b8f383ac409a/-/prod-property-core-backend-media-brk/9543395/c45a8836-42a9-4905-8af6-38d63b415ce9.jpeg',
            'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/a359d48d94178d74d5c4169f342f0f3f/-/prod-property-core-backend-media-brk/9543398/0b143b06-0f35-4369-ac7c-1c123793578e.jpeg',
            'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/3dc9df31a530a72579b8ad6670248c36/-/prod-property-core-backend-media-brk/9543401/22eca43e-0127-4b1b-8365-52d8da00857b.jpeg',
        ],
        'Kijani Ridge' => [
            'https://www.tatucity.com/wp-content/uploads/WhatsApp-Image-2024-10-30-at-22.14.11-3-1600x900.jpeg',
            'https://www.tatucity.com/wp-content/uploads/Kijani-Ridge-R223-Twilight-Shot-1600x900.jpeg',
        ],
        'Silverhill' => [
            'https://unityhomes.co.ke/wp-content/uploads/2026/06/Silver-Hill_exterior_neighbourhood-view_web_header.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2026/01/Silver-Hill-Clubhouse-Aerial-Shot-1024x576.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2026/06/Silver-Hill_Front-view_i_web_header.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2026/06/Silver-Hill_Staircase-1024x1024.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2026/01/Silver-Hill-Aerial-view-render-scaled.webp',
        ],
        'Unity Parkside' => [
            'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Central-Park_exterior-view_dusk.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Exterior-1-scaled.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_swimming-pool_exterior-view-scaled.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_development-view-scaled.webp',
            'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Interior_primary-suite_v2-1-scaled.webp',
        ],
    ];
    
    $dev = $property->property_type ?? 'Jabali Towers';
    $fallbackImages = $developmentImages[$dev] ?? $developmentImages['Jabali Towers'];
    
    // Check if property has images in database
    $hasDbImages = $property->images->count() > 0;
    
    // Get the display image - use same logic as property card to ensure consistency
    if ($hasDbImages) {
        $displayImages = $property->images;
    } else {
        // Use fallback image based on property ID (same as card)
        $fallbackImage = $fallbackImages[$property->id % count($fallbackImages)];
    }
@endphp

@section('content')
    <style>
        @media (min-width: 768px) {
            #gallery { height: 480px; }
            #gallery > div { height: 100%; min-height: 0; }
            #gallery > div img { height: 100%; width: 100%; object-fit: cover; }
        }
    </style>
    {{-- Image gallery --}}
    <section class="pt-24 pb-6 px-4 md:px-8">
        <div class="max-w-7xl mx-auto">
            @if($hasDbImages)
                {{-- Property has images in database - show them --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 rounded-3xl overflow-hidden md:h-[480px]" id="gallery">
                    <div class="md:col-span-2 relative aspect-[16/10] md:aspect-auto md:h-full overflow-hidden cursor-pointer group" onclick="openLightbox(0)">
                        <img src="{{ str_starts_with($property->images->first()->image, 'http') ? $property->images->first()->image : asset('storage/' . $property->images->first()->image) }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors"></div>
                        @if($property->images->count() > 1)
                            <span class="absolute bottom-4 left-4 bg-black/60 backdrop-blur text-white text-xs font-semibold px-3 py-1.5 rounded-full">
                                1 / {{ $property->images->count() }} photos
                            </span>
                        @endif
                    </div>
                    <div class="hidden md:grid grid-rows-2 gap-3 h-full min-h-0">
                        @foreach($property->images->slice(1, 2) as $i => $img)
                            <div class="relative overflow-hidden min-h-0 cursor-pointer group" onclick="openLightbox({{ $i + 1 }})">
                                <img src="{{ str_starts_with($img->image, 'http') ? $img->image : asset('storage/' . $img->image) }}" alt="{{ $property->title }} photo {{ $i + 2 }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors"></div>
                                @if($i === 1 && $property->images->count() > 3)
                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                        <span class="text-white text-lg font-bold">+{{ $property->images->count() - 3 }} more</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                {{-- No images in database - show fallback development image --}}
                <div class="rounded-3xl overflow-hidden">
                    <div class="relative aspect-[16/10] md:h-[480px] overflow-hidden">
                        <img src="{{ $fallbackImage }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if($property->video_url)
        <section class="pt-2 pb-6 px-4 md:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="rounded-3xl overflow-hidden bg-black">
                    <video controls playsinline preload="metadata" class="w-full max-h-[560px] object-contain bg-black"
                           @if($property->images->count()) poster="{{ str_starts_with($property->images->first()->image, 'http') ? $property->images->first()->image : asset('storage/'.$property->images->first()->image) }}" @endif>
                        <source src="{{ str_starts_with($property->video_url, 'http') ? $property->video_url : asset('storage/'.$property->video_url) }}" type="video/mp4">
                    </video>
                </div>
                <p class="text-xs text-slate-400 mt-2">Walkthrough — {{ $property->title }}</p>
            </div>
        </section>
    @endif

    {{-- Property details --}}
    <section class="py-6 px-4 md:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main content --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Title & meta --}}
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="bg-slate-900 text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase">{{ $property->developer }}</span>
                        @if($property->is_featured_development)
                            <span class="bg-emerald-500 text-white text-xs font-bold px-3 py-1.5 rounded-full">Featured</span>
                        @endif
                    </div>
                    <h1 class="font-display text-3xl md:text-4xl font-bold tracking-tight mb-2">{{ $property->title }}</h1>
                    <p class="text-slate-500 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $property->address }}, {{ $property->city }}
                    </p>
                </div>

                {{-- Quick stats --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @if($property->bedrooms !== null && $property->bedrooms > 0)
                        <div class="bg-white rounded-2xl p-4 text-center border border-slate-100">
                            <p class="text-2xl font-bold text-slate-900">{{ $property->bedrooms }}</p>
                            <p class="text-xs text-slate-400 mt-1">Bedrooms</p>
                        </div>
                    @endif
                    @if($property->bathrooms)
                        <div class="bg-white rounded-2xl p-4 text-center border border-slate-100">
                            <p class="text-2xl font-bold text-slate-900">{{ $property->bathrooms }}</p>
                            <p class="text-xs text-slate-400 mt-1">Bathrooms</p>
                        </div>
                    @endif
                    @if($property->size_sqm)
                        <div class="bg-white rounded-2xl p-4 text-center border border-slate-100">
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($property->size_sqm) }}</p>
                            <p class="text-xs text-slate-400 mt-1">Sq. Meters</p>
                        </div>
                    @endif
                    @if($property->completion_date)
                        <div class="bg-white rounded-2xl p-4 text-center border border-slate-100">
                            <p class="text-2xl font-bold text-slate-900">{{ $property->completion_date }}</p>
                            <p class="text-xs text-slate-400 mt-1">Completion</p>
                        </div>
                    @endif
                </div>

                {{-- Description --}}
                @if($property->description)
                    <div class="bg-white rounded-2xl p-6 border border-slate-100">
                        <h2 class="font-display text-xl font-bold mb-3">About This Property</h2>
                        <p class="text-slate-600 leading-relaxed">{{ $property->description }}</p>
                    </div>
                @endif

                {{-- Key features --}}
                @if($property->key_features && count($property->key_features) > 0)
                    <div class="bg-white rounded-2xl p-6 border border-slate-100">
                        <h2 class="font-display text-xl font-bold mb-3">Key Features</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            @foreach($property->key_features as $feature)
                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                    {{ $feature }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Price card --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-100 sticky top-24">
                    <p class="text-sm text-slate-400 mb-1">Starting from</p>
                    <p class="text-3xl font-bold text-slate-900 mb-4">KES {{ number_format($property->price) }}</p>

                    @if($property->payment_plan)
                        <div class="bg-emerald-50 rounded-xl p-4 mb-4">
                            <p class="text-xs font-semibold text-emerald-700 uppercase mb-1">Payment Plan</p>
                            <p class="text-sm text-emerald-800">{{ $property->payment_plan }}</p>
                        </div>
                    @endif

                    <a href="https://wa.me/254757896465?text=Hi%20Spring%20Realty!%20I%27m%20interested%20in%20{{ urlencode($property->title) }}%20(KES%20{{ $property->price }})." target="_blank" rel="noopener noreferrer" class="block w-full bg-[#25D366] text-white text-center py-3 rounded-xl font-semibold hover:bg-[#1da851] transition-colors mb-3">
                        Chat on WhatsApp
                    </a>
                    <a href="tel:+254757896465" class="block w-full bg-slate-900 text-white text-center py-3 rounded-xl font-semibold hover:bg-slate-800 transition-colors">
                        Call Now
                    </a>

                    @if($property->brochure_url)
                        <a href="{{ $property->brochure_url }}" target="_blank" rel="noopener noreferrer" class="block w-full text-center py-3 rounded-xl font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors mt-3">
                            Download Brochure
                        </a>
                    @endif
                </div>

                {{-- External listing link --}}
                @if($property->external_url)
                    <div class="bg-white rounded-2xl p-6 border border-slate-100">
                        <p class="text-sm text-slate-400 mb-2">View full listing with floor plans</p>
                        <a href="{{ $property->external_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-slate-900 font-semibold hover:underline">
                            View on {{ $property->external_source ?? 'Listing Site' }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Related properties --}}
    @if($relatedProperties->count() > 0)
        <section class="py-12 px-4 md:px-8">
            <div class="max-w-7xl mx-auto">
                <h2 class="font-display text-2xl font-bold mb-6">More from {{ $property->property_type }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedProperties as $related)
                        @include('realestate.components.property-card', ['property' => $related])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Lightbox --}}
    @if($property->images->count() > 0)
        <div id="lightbox" class="hidden fixed inset-0 bg-black/90 z-[100] flex items-center justify-center" onclick="closeLightbox()">
            <button class="absolute top-6 right-6 text-white/70 hover:text-white" onclick="closeLightbox()">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <button class="absolute left-4 text-white/70 hover:text-white" onclick="event.stopPropagation(); navigateLightbox(-1)">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
            </button>
            <img id="lightbox-img" src="" alt="" class="max-h-[85vh] max-w-[90vw] object-contain rounded-lg" onclick="event.stopPropagation()">
            <button class="absolute right-4 text-white/70 hover:text-white" onclick="event.stopPropagation(); navigateLightbox(1)">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
            </button>
            <p id="lightbox-caption" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/60 text-sm"></p>
        </div>
    @endif
@endsection

@section('head')
@php
    $primaryImage = $property->images->first()
        ? (str_starts_with($property->images->first()->image, 'http') ? $property->images->first()->image : asset('storage/' . $property->images->first()->image))
        : 'https://springreallty.com/images/og-default.jpg';

    $jsonLd = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $property->title,
            'description' => $property->description ?? $property->title . ' in Tatu City, Nairobi',
            'image' => $primaryImage,
            'brand' => ['@type' => 'Brand', 'name' => $property->developer],
            'offers' => [
                '@type' => 'Offer',
                'price' => $property->price,
                'priceCurrency' => 'KES',
                'availability' => 'https://schema.org/InStock',
                'url' => url()->current(),
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Tatu City',
                'addressRegion' => 'Nairobi',
                'addressCountry' => 'KE',
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://springreallty.com/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Properties', 'item' => 'https://springreallty.com/properties'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $property->title, 'item' => url()->current()],
            ],
        ],
    ];
@endphp
@endsection

@section('scripts')
@if($property->images->count() > 0)
<script>
    const images = {!! json_encode($property->images->map(fn($img) => str_starts_with($img->image, 'http') ? $img->image : asset('storage/' . $img->image))) !!};
    let currentIndex = 0;

    function openLightbox(index) {
        currentIndex = index;
        updateLightbox();
        document.getElementById('lightbox').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function navigateLightbox(dir) {
        currentIndex = (currentIndex + dir + images.length) % images.length;
        updateLightbox();
    }

    function updateLightbox() {
        document.getElementById('lightbox-img').src = images[currentIndex];
        document.getElementById('lightbox-caption').textContent = (currentIndex + 1) + ' / ' + images.length;
    }

    document.addEventListener('keydown', (e) => {
        if (document.getElementById('lightbox').classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') navigateLightbox(-1);
        if (e.key === 'ArrowRight') navigateLightbox(1);
    });
</script>
@endif
@endsection
