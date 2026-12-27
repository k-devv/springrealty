@extends('admin.layout.admin')

@section('title', 'New Development')
@section('page-title', 'New Development')

@section('content')
    <div class="mb-7">
        <a href="{{ route('admin.developments.index') }}" class="adm-btn adm-btn-ghost adm-btn-sm mb-3 -ml-2">← All developments</a>
        <span class="adm-eyebrow block">New development</span>
        <h1 class="adm-page-title">Add a development</h1>
        <p class="adm-page-subtitle">Create the identity first. The editor opens after saving so you can upload the signature and gallery images.</p>
    </div>

    <div class="adm-form-page">
        @include('admin.pages.developments._form', ['development' => $development])
    </div>
@endsection
