@extends('layouts.app')

@section('title', $mine ? 'My listings' : 'All properties')

@section('content')
<header class="page-heading">
    <div>
        <h1>{{ $mine ? 'My listings' : 'All properties' }}</h1>
        <p class="mb-0">{{ $mine ? 'Manage the properties you have published.' : 'Browse properties published by the EstateHub community.' }}</p>
        @auth
            <div class="dashboard-user" aria-label="Signed in account">
                <span class="dashboard-user-name">{{ auth()->user()->name }}</span>
                <span aria-hidden="true">·</span>
                <span class="dashboard-user-email">{{ auth()->user()->email }}</span>
            </div>
        @endauth
    </div>
    <a class="btn btn-primary" href="{{ route('properties.create') }}">+ New listing</a>
</header>

<div class="row g-4">
    @forelse ($properties as $property)
        <div class="col-md-6 col-xl-4">
            <article class="card property-card h-100">
                <div class="card-body">
                    <p class="property-price">LKR {{ number_format((float) $property->price, 2) }}</p>
                    <h2 class="h5 card-title">{{ $property->title }}</h2>
                    <p class="property-location">{{ $property->location }}</p>
                    <p class="property-description">{{ $property->description }}</p>
                    <dl class="property-details mb-0">
                        <dt>Published by</dt><dd>{{ $property->user->name }}</dd>
                        <dt>Listed on</dt><dd><time datetime="{{ $property->created_at->toDateString() }}">{{ $property->created_at->format('j M Y') }}</time></dd>
                        <dt>Contact</dt><dd><a href="tel:{{ preg_replace('/[^+0-9]/', '', $property->contact_number) }}">{{ $property->contact_number }}</a></dd>
                    </dl>
                </div>
                @if ($mine)
                    <div class="card-footer d-flex gap-2">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('properties.edit', $property) }}">Edit</a>
                        <form method="POST" action="{{ route('properties.destroy', $property) }}" data-confirm-delete>
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </div>
                @endif
            </article>
        </div>
    @empty
        <div class="col-12">
            <section class="surface empty-state text-center">
                <h2 class="h4">{{ $mine ? 'You have no listings yet' : 'No properties have been published yet' }}</h2>
                <p class="text-secondary">Publish a property to make it visible to EstateHub members.</p>
                <a class="btn btn-primary" href="{{ route('properties.create') }}">Create a listing</a>
            </section>
        </div>
    @endforelse
</div>

@if ($properties->hasPages())
    <div class="mt-4">{{ $properties->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
