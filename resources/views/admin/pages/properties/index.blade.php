@extends('admin.layout.admin')

@section('title', 'Properties')
@section('page-title', 'Properties')

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="adm-eyebrow">Portfolio</span>
            <h1 class="adm-page-title">Properties</h1>
            <p class="adm-page-subtitle">Every active listing in one place. Create a property, update its story, and manage its images without leaving this workspace.</p>
        </div>
        <a href="{{ route('admin.properties.create') }}" class="adm-btn adm-btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Property
        </a>
    </div>

    <div class="adm-card-flat mb-5 p-4">
        <form method="GET" action="{{ route('admin.properties.index') }}" data-auto-filter class="flex flex-col gap-3 lg:flex-row lg:items-end">
            <div class="min-w-[13rem] flex-1">
                <label for="filter-search" class="adm-label">Search</label>
                <input id="filter-search" type="search" name="search" value="{{ request('search') }}" data-auto-search class="adm-input" placeholder="Title, description, address or developer">
            </div>
            <div class="lg:w-48">
                <label for="filter-development" class="adm-label">Development</label>
                <select id="filter-development" name="development" onchange="this.form.submit()" class="adm-select">
                    <option value="">All developments</option>
                    @foreach($developments as $development)
                        <option value="{{ $development->id }}" {{ (string) request('development') === (string) $development->id ? 'selected' : '' }}>{{ $development->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:w-40">
                <label for="filter-unit" class="adm-label">Unit type</label>
                <select id="filter-unit" name="unit_type" onchange="this.form.submit()" class="adm-select">
                    <option value="">All unit types</option>
                    @foreach($unitTypes as $value => $label)
                        <option value="{{ $value }}" {{ request('unit_type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:w-36">
                <label for="filter-status" class="adm-label">Status</label>
                <select id="filter-status" name="status" onchange="this.form.submit()" class="adm-select">
                    <option value="">Any status</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if(request()->filled('search') || request()->filled('development') || request()->filled('unit_type') || request()->filled('status'))
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.properties.index') }}" class="adm-btn adm-btn-ghost">Clear</a>
                </div>
            @endif
            <noscript>
                <p class="text-xs" style="color: var(--adm-faint)">Enable JavaScript to apply filters automatically.</p>
            </noscript>
        </form>
    </div>

    <div class="adm-card overflow-hidden">
        @if($properties->count() > 0)
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th class="hidden lg:table-cell">Development</th>
                            <th>Type &amp; status</th>
                            <th>Price</th>
                            <th class="hidden xl:table-cell">Updated</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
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
                            <tr>
                                <td>
                                    <div class="flex min-w-[17rem] items-center gap-3">
                                        @if($thumb)
                                            <img src="{{ $thumb }}" alt="" class="adm-thumb">
                                        @else
                                            <span class="adm-placeholder">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5M4.5 21V8.25L12 3l7.5 5.25V21"/></svg>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.properties.edit', $property) }}" class="adm-table-title block no-underline hover:underline" style="color: var(--adm-ink)">{{ $property->title }}</a>
                                            <p class="adm-table-meta">{{ $property->address ?: $property->development?->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden lg:table-cell">
                                    <span class="block text-sm font-medium" style="color: var(--adm-ink)">{{ $property->development?->name ?? '—' }}</span>
                                    <span class="adm-table-meta block">{{ $property->development?->developer }}</span>
                                </td>
                                <td>
                                    <div class="flex flex-col items-start gap-1.5">
                                        <span class="adm-badge {{ $statusClass }}">{{ $statuses[$property->status] ?? ucfirst(str_replace('_', ' ', $property->status)) }}</span>
                                        <span class="text-xs">{{ $property->unit_type ? ($unitTypes[$property->unit_type] ?? ucfirst(str_replace('-', ' ', $property->unit_type))) : '—' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="whitespace-nowrap text-sm font-semibold" style="color: var(--adm-ink)">KES {{ number_format((float) $property->price) }}</span>
                                </td>
                                <td class="hidden xl:table-cell">
                                    <span class="whitespace-nowrap">{{ $property->updated_at?->diffForHumans() ?? '—' }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.properties.edit', $property) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" onsubmit="return confirm('Delete this property and its images? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $properties->onEachSide(1)->links('admin.components.pagination') }}
        @else
            <div class="adm-empty">
                <span class="adm-empty-icon">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m4.5-6H16.5m-1.5 3H16.5m-1.5 3H16.5M9 21v-3.75a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5V21"/></svg>
                </span>
                <h2 class="adm-card-title">{{ request()->filled('search') || request()->filled('development') || request()->filled('unit_type') || request()->filled('status') ? 'No properties match those filters' : 'No properties yet' }}</h2>
                <p class="adm-card-note mb-5 max-w-md">Clear the filters to see everything again, or add a new listing to the portfolio.</p>
                <div class="flex flex-wrap justify-center gap-2">
                    @if(request()->filled('search') || request()->filled('development') || request()->filled('unit_type') || request()->filled('status'))
                        <a href="{{ route('admin.properties.index') }}" class="adm-btn adm-btn-secondary">Clear filters</a>
                    @endif
                    <a href="{{ route('admin.properties.create') }}" class="adm-btn adm-btn-primary">Add a property</a>
                </div>
            </div>
        @endif
    </div>
@endsection
