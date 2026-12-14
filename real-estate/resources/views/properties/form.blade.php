@extends('layouts.app')

@php
    $editing = $property->exists;
@endphp
@section('title', $editing ? 'Edit listing' : 'New listing')

@section('content')
<section class="listing-form mx-auto">
    <a class="back-link" href="{{ route('properties.mine') }}">← My listings</a>
    <h1 class="mt-3 mb-4">{{ $editing ? 'Edit listing' : 'Create a listing' }}</h1>
    <form class="surface" method="POST" action="{{ $editing ? route('properties.update', $property) : route('properties.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label" for="title">Property title</label>
            <input @class(['form-control', 'is-invalid' => $errors->has('title')]) id="title" name="title" type="text" value="{{ old('title', $property->title) }}" minlength="3" maxlength="255" pattern=".*\S.*" title="Enter a property title (at least 3 non-space characters)." required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="location">Location or address</label>
            <input @class(['form-control', 'is-invalid' => $errors->has('location')]) id="location" name="location" type="text" value="{{ old('location', $property->location) }}" minlength="2" maxlength="255" pattern=".*\S.*" title="Enter a location or address (at least 2 non-space characters)." required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label" for="price">Price (LKR)</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('price')]) id="price" name="price" type="number" min="0.01" max="999999999999.99" step="0.01" value="{{ old('price', $property->price) }}" required>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="contact_number">Contact number</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('contact_number')]) id="contact_number" name="contact_number" type="tel" value="{{ old('contact_number', $property->contact_number) }}" minlength="7" maxlength="25" pattern="^\+?(?:[0-9 ()-]*\d){7,15}[0-9 ()-]*$" title="Enter 7 to 15 digits using numbers, spaces, +, -, or parentheses." required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Description</label>
            <textarea @class(['form-control', 'is-invalid' => $errors->has('description')]) id="description" name="description" rows="5" minlength="5" maxlength="5000" data-require-non-blank required>{{ old('description', $property->description) }}</textarea>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Publish listing' }}</button>
            <a class="btn btn-outline-secondary" href="{{ route('properties.mine') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
