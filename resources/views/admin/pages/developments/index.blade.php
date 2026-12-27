@extends('admin.layout.admin')

@section('title', 'Developments')
@section('page-title', 'Developments')

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="adm-eyebrow">Portfolio structure</span>
            <h1 class="adm-page-title">Developments</h1>
            <p class="adm-page-subtitle">The developments behind your listings. Their names, stories and imagery flow into navigation, filters and every property page automatically.</p>
        </div>
        <a href="{{ route('admin.developments.create') }}" class="adm-btn adm-btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Development
        </a>
    </div>

    @if($developments->count() > 0)
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($developments as $development)
                <article class="adm-card overflow-hidden">
                    <div class="adm-media-preview !aspect-[16/9]">
                        @if($development->cardImageUrl())
                            <img src="{{ $development->cardImageUrl() }}" alt="{{ $development->name }}" loading="lazy">
                        @else
                            <div class="adm-empty !py-0">
                                <span class="adm-placeholder !h-12 !w-12 !rounded-2xl">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5M4.5 21V8.25L12 3l7.5 5.25V21"/></svg>
                                </span>
                            </div>
                        @endif
                        <div class="absolute left-3 top-3 flex items-center gap-1.5">
                            <span class="adm-badge {{ $development->is_active ? 'adm-badge-success' : 'adm-badge-neutral' }}">{{ $development->is_active ? 'Live' : 'Hidden' }}</span>
                            @if($development->properties_count > 0)
                                <span class="adm-badge adm-badge-neutral">{{ $development->properties_count }} {{ \Illuminate\Support\Str::plural('property', $development->properties_count) }}</span>
                            @endif
                        </div>
                        <span class="adm-badge adm-badge-accent absolute right-3 top-3">#{{ $development->position }}</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 class="truncate text-[17px] font-semibold" style="color: var(--adm-ink)">{{ $development->name }}</h2>
                                <p class="mt-1 text-xs" style="color: var(--adm-faint)">{{ $development->developer ?: 'Developer not set' }}</p>
                            </div>
                            <a href="{{ route('admin.developments.edit', $development) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                        </div>
                        <p class="mt-3 min-h-[2.6rem] text-xs leading-relaxed line-clamp-2" style="color: var(--adm-muted)">{{ $development->tagline ?: 'No card tagline yet.' }}</p>
                        <div class="adm-divider my-4"></div>
                        <div class="flex items-center justify-between gap-3">
                            <a href="{{ route('properties.index', ['development' => $development->name]) }}" target="_blank" rel="noopener" class="text-xs font-medium no-underline hover:underline" style="color: var(--adm-accent-strong)">View public listings ↗</a>
                            <a href="{{ route('admin.properties.index', ['development' => $development->id]) }}" class="text-xs font-medium no-underline hover:underline" style="color: var(--adm-muted)">Filter properties</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="adm-card mt-6 overflow-hidden">
            {{ $developments->onEachSide(1)->links('admin.components.pagination') }}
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
