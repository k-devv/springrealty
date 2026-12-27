@extends('admin.layout.admin')

@section('title', 'New Property')
@section('page-title', 'New Property')

@section('content')
    <div class="mb-7">
        <a href="{{ route('admin.properties.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm mb-3 -ml-2">← All properties</a>
        <span class="adm-eyebrow block">New listing</span>
        <h1 class="adm-page-title">Add a property</h1>
        <p class="adm-page-subtitle">Start with the essentials. Once created, the full editor opens so you can add photography and polish the listing.</p>
    </div>

    <div class="adm-form-page">
        @include('admin.pages.properties._form', ['property' => $property])
    </div>
@endsection
