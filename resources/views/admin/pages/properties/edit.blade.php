@extends('admin.layout.admin')

@section('title', 'Edit Property')
@section('page-title', 'Edit Property')

@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <a href="{{ route('admin.properties.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm mb-3 -ml-2">← All properties</a>
            <span class="adm-eyebrow block">Editing listing</span>
            <h1 class="adm-page-title break-words">{{ $property->title }}</h1>
            <p class="adm-page-subtitle">{{ $property->development?->name }} · {{ $property->development?->developer ?: 'Developer not set' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('properties.show', $property->slug) }}" target="_blank" rel="noopener" class="adm-btn adm-btn-secondary">
                View on site
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5M10.5 13.5L20.25 3.75M15.75 3.75h4.5v4.5"/></svg>
            </a>
            <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" onsubmit="return confirm('Delete this property and all of its images? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="adm-btn adm-btn-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="adm-form-page">
        @include('admin.pages.properties._form', ['property' => $property])
    </div>
@endsection
