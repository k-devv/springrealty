@extends('admin.layout.admin')

@section('title', 'Developments')
@section('page-title', 'Developments')

@section('content')
    @php
        $statuses = config('properties.statuses');
        $unitTypes = config('properties.unit_types');
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="adm-eyebrow">Portfolio structure</span>
            <h1 class="adm-page-title">Developments</h1>
            <p class="adm-page-subtitle">Choose a development to manage every property inside it. Changes flow automatically into navigation, filters, cards and listing pages.</p>
        </div>
        <a href="{{ route('admin.developments.create') }}" class="adm-btn adm-btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Development
        </a>
    </div>

    @if($developments->count() > 0)
        <div class="adm-workspace">
            <aside class="adm-choice-panel" aria-label="Choose a development">
                <div class="adm-choice-head">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em]" style="color: var(--adm-faint)">Browse by development</p>
                </div>
                <div class="adm-choice-search">
                    <input id="development-filter" type="search" class="adm-input" placeholder="Find a development…" autocomplete="off" aria-label="Filter developments">
                </div>
                <div class="adm-choice-list">
                    @foreach($developments as $development)
                        <a href="{{ route('admin.developments.index', ['development' => $development->id]) }}"
                           class="adm-dev-pick {{ $activeDevelopment && $activeDevelopment->id === $development->id ? 'is-active' : '' }}"
                           data-development-option
                           data-development-search="{{ strtolower($development->name.' '.($development->developer ?? '')) }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m4.5-6H16.5m-1.5 3H16.5m-1.5 3H16.5M9 21v-3.75a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5V21"/></svg>
                            <span class="adm-dev-pick-name">{{ $development->name }}</span>
                            <span class="adm-dev-pick-count">{{ $development->properties_count }}</span>
                        </a>
                    @endforeach
                    <p id="development-filter-empty" class="adm-choice-empty hidden">No developments match that search.</p>
                </div>
            </aside>

            @if($activeDevelopment)
                <section class="min-w-0">
                    <div class="adm-section-head">
                        <div class="min-w-0">
                            <span class="adm-eyebrow">{{ $activeDevelopment->developer ?: 'Development' }}</span>
                            <h2 class="adm-section-title">{{ $activeDevelopment->name }}</h2>
                            <p class="adm-section-subtitle">{{ $activeDevelopment->nav_description ?: ($activeDevelopment->tagline ?: 'Manage the properties inside this development.') }}</p>
                            <div class="adm-workspace-meta">
                                <span class="adm-badge {{ $activeDevelopment->is_active ? 'adm-badge-success' : 'adm-badge-neutral' }}">{{ $activeDevelopment->is_active ? 'Live' : 'Hidden' }}</span>
                                <span class="adm-badge adm-badge-neutral">{{ $activeDevelopment->properties_count }} {{ \Illuminate\Support\Str::plural('property', $activeDevelopment->properties_count) }}</span>
                                <a href="{{ route('properties.index', ['development' => $activeDevelopment->name]) }}" target="_blank" rel="noopener" class="ml-1 text-xs font-medium hover:underline" style="color: var(--adm-accent-strong)">View public listings ↗</a>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.developments.edit', $activeDevelopment) }}" class="adm-btn adm-btn-secondary">Edit development</a>
                            <a href="{{ route('admin.properties.create', ['development' => $activeDevelopment->id]) }}" class="adm-btn adm-btn-primary">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                New Property
                            </a>
                        </div>
                    </div>

                    @if($properties && $properties->count() > 0)
                        <div class="adm-list-stack">
                            @foreach($properties as $property)
                                @php
                                    $thumb = $property->displayImageUrl();
                                    $statusClass = match($property->status) {
                                        'for_sale' => 'adm-badge-success',
                                        'for_rent' => 'adm-badge-info',
                                        'sold' => 'adm-badge-neutral',
                                        default => 'adm-badge-neutral',
                                    };
                                @endphp
                                <article class="adm-listing-card">
                                    <a href="{{ route('admin.properties.edit', $property) }}" class="adm-listing-media" aria-label="Open {{ $property->title }}">
                                        @if($thumb)
                                            <img src="{{ $thumb }}" alt="{{ $property->title }}">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center">
                                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color: var(--adm-faint)"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m4.5-6H16.5m-1.5 3H16.5m-1.5 3H16.5M9 21v-3.75a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5V21"/></svg>
                                            </span>
                                        @endif
                                    </a>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-start justify-between gap-3">
                                            <div class="min-w-0 flex-1">
                                                <div class="adm-listing-topline">
                                                    <span class="adm-badge {{ $statusClass }}">{{ $statuses[$property->status] ?? ucfirst(str_replace('_', ' ', $property->status)) }}</span>
                                                    @if($property->featured)
                                                        <span class="adm-badge adm-badge-accent">Featured</span>
                                                    @endif
                                                </div>
                                                <a href="{{ route('admin.properties.edit', $property) }}" class="adm-listing-title">{{ $property->title }}</a>
                                            </div>
                                            <div class="adm-listing-actions">
                                                <a href="{{ route('admin.properties.edit', $property) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Open</a>
                                                <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" onsubmit="return confirm('Delete this property and its images? This cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                                </form>
                                            </div>
                                        </div>

                                        <p class="adm-listing-summary">{{ \Illuminate\Support\Str::limit($property->description ?: 'No description has been written yet.', 160) }}</p>

                                        <div class="adm-listing-meta">
                                            <span>{{ $property->unit_type ? ($unitTypes[$property->unit_type] ?? ucfirst(str_replace('-', ' ', $property->unit_type))) : 'Unit not specified' }}</span>
                                            @if($property->bedrooms !== null && $property->bedrooms > 0)
                                                <span>{{ $property->bedrooms }} {{ \Illuminate\Support\Str::plural('bed', $property->bedrooms) }}</span>
                                            @endif
                                            @if($property->bathrooms)
                                                <span>{{ $property->bathrooms }} {{ \Illuminate\Support\Str::plural('bath', (int) ceil((float) $property->bathrooms)) }}</span>
                                            @endif
                                            @if($property->size_sqm)
                                                <span>{{ number_format((float) $property->size_sqm) }} sqm</span>
                                            @endif
                                            <span class="adm-listing-price">KES {{ number_format((float) $property->price) }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        @if($properties->hasPages())
                            <div class="adm-card mt-5 overflow-hidden">
                                {{ $properties->onEachSide(1)->links('admin.components.pagination') }}
                            </div>
                        @endif
                    @else
                        <div class="adm-card">
                            <div class="adm-empty">
                                <span class="adm-empty-icon">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m4.5-6H16.5m-1.5 3H16.5m-1.5 3H16.5M9 21v-3.75a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5V21"/></svg>
                                </span>
                                <h3 class="adm-card-title">No properties in {{ $activeDevelopment->name }} yet</h3>
                                <p class="adm-card-note mb-5 max-w-md">Create the first listing here and it will be assigned to this development automatically.</p>
                                <a href="{{ route('admin.properties.create', ['development' => $activeDevelopment->id]) }}" class="adm-btn adm-btn-primary">Add the first property</a>
                            </div>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    @else
        <div class="adm-card">
            <div class="adm-empty">
                <span class="adm-empty-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5M4.5 21V8.25L12 3l7.5 5.25V21"/></svg>
                </span>
                <h2 class="adm-card-title">No developments yet</h2>
                <p class="adm-card-note mb-5 max-w-md">Create the first development, then properties can be assigned to it.</p>
                <a href="{{ route('admin.developments.create') }}" class="adm-btn adm-btn-primary">Add a development</a>
            </div>
        </div>
    @endif
@endsection
