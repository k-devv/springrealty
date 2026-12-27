@extends('admin.layout.admin')

@section('title', 'Property Logs')
@section('page-title', 'Property Logs')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="adm-eyebrow">Activity</span>
            <h1 class="adm-page-title">Property logs</h1>
            <p class="adm-page-subtitle">Every property, newest edit first. Times shown in Nairobi time.</p>
        </div>
        <a href="{{ route('admin.properties.index') }}" class="adm-btn adm-btn-secondary">← Back to properties</a>
    </div>

    <div class="adm-card overflow-hidden">
        @if($properties->count() > 0)
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th class="hidden md:table-cell">Development</th>
                            <th class="hidden lg:table-cell">Price</th>
                            <th>Last edited</th>
                            <th class="text-right">Open</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($properties as $property)
                            @php $thumb = $property->displayImageUrl(); @endphp
                            <tr>
                                <td>
                                    <div class="flex min-w-[16rem] items-center gap-3">
                                        @if($thumb)
                                            <img src="{{ $thumb }}" alt="" class="adm-thumb" loading="lazy">
                                        @else
                                            <span class="adm-placeholder">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5M4.5 21V8.25L12 3l7.5 5.25V21"/></svg>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="adm-table-title">{{ $property->title }}</p>
                                            <p class="adm-table-meta">{{ $property->address ?: $property->city }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden md:table-cell">
                                    <span class="block text-sm font-medium" style="color: var(--adm-ink)">{{ $property->development?->name ?? '—' }}</span>
                                    <span class="adm-table-meta block">{{ $property->development?->developer }}</span>
                                </td>
                                <td class="hidden lg:table-cell">
                                    <span class="whitespace-nowrap text-sm font-semibold" style="color: var(--adm-ink)">KES {{ number_format((float) $property->price) }}</span>
                                </td>
                                <td>
                                    <span class="whitespace-nowrap text-sm" style="color: var(--adm-ink)">{{ $property->updated_at?->timezone('Africa/Nairobi')->format('d M Y') }}</span>
                                    <span class="adm-table-meta block">{{ $property->updated_at?->timezone('Africa/Nairobi')->format('H:i') }} EAT</span>
                                </td>
                                <td>
                                    <div class="flex justify-end">
                                        <a href="{{ route('admin.properties.edit', $property) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Open</a>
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
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <h2 class="adm-card-title">No property activity yet</h2>
                <p class="adm-card-note max-w-md">Edits will appear here with their timestamp once a property is created or changed.</p>
            </div>
        @endif
    </div>
@endsection
