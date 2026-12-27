@extends('realestate.layout.app')

@section('seoTitle', 'Spring Realty | Tatu City Property Specialists — Apartments, Townhouses & Plots')
@section('seoDescription', 'Explore seven developments in Tatu City, Nairobi — studio apartments, family townhouses and serviced plots, with clear personal guidance from Spring Realty.')
@section('seoImage', $developments->firstWhere('slug', 'jabali-towers')?->heroImageUrl() ?? asset('fav.png'))
@section('seoUrl', 'https://springreallty.com/')

@section('content')
    @include('realestate.components.homepage.hero')
    @include('realestate.components.homepage.developers-logos')
    @include('realestate.components.homepage.categories')
    @include('realestate.components.homepage.about')
    @include('realestate.components.homepage.featured-properties', ['properties' => $properties])
    @include('realestate.components.homepage.cta')
@endsection

@section('head')
@php
$jsonLd = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'RealEstateAgent',
        'name' => 'Spring Realty',
        'description' => 'Property consultancy for Tatu City, Nairobi, covering studio apartments, family townhouses and serviced plots across seven developments.',
        'url' => 'https://springreallty.com',
        'telephone' => '+254757896465',
        'email' => 'info@springreallty.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Tatu City',
            'addressLocality' => 'Nairobi',
            'addressCountry' => 'KE',
        ],
        'areaServed' => [
            '@type' => 'City',
            'name' => 'Nairobi',
        ],
        'knowsAbout' => array_merge(['Tatu City'], $developments->pluck('name')->all()),
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://springreallty.com/'],
        ],
    ],
];
@endphp
@endsection
