@extends('admin.layout.admin')

@section('title', 'Edit Development')
@section('page-title', 'Edit Development')

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.developments.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm mb-3 -ml-2">← All developments</a>
            <span class="adm-eyebrow block">Editing development</span>
            <h1 class="adm-page-title break-words">{{ $development->name }}</h1>
            <p class="adm-page-subtitle">{{ $development->properties_count }} {{ \Illuminate\Support\Str::plural('property', $development->properties_count) }} assigned · positions {{ $development->position }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('properties.index', ['development' => $development->name]) }}" target="_blank" rel="noopener" class="adm-btn adm-btn-secondary">
                View listings
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5M10.5 13.5L20.25 3.75M15.75 3.75h4.5v4.5"/></svg>
            </a>
            @if($development->properties_count === 0)
                <form method="POST" action="{{ route('admin.developments.destroy', $development) }}" onsubmit="return confirm('Delete this development and its images? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adm-btn adm-btn-danger">Delete</button>
                </form>
            @else
                <button type="button" class="adm-btn adm-btn-danger opacity-50" disabled title="Move or delete its properties before deleting this development">Delete</button>
            @endif
        </div>
    </div>

    @if($development->properties_count > 0)
        <div class="adm-alert adm-alert-warning">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>This development still has {{ $development->properties_count }} {{ \Illuminate\Support\Str::plural('property', $development->properties_count) }}. Reassign or delete them before removing it.</span>
        </div>
    @endif

    <div class="adm-form-page">
        @include('admin.pages.developments._form', ['development' => $development])
    </div>
@endsection
