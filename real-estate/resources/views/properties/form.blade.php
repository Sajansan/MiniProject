@extends('layouts.app')

@php
    $editing = $property->exists;
    $maxImageBytes = min(
        \App\Http\Requests\SavePropertyRequest::IMAGE_LIMIT_KB * 1024,
        \Symfony\Component\HttpFoundation\File\UploadedFile::getMaxFilesize()
    );
@endphp
@section('title', $editing ? 'Edit listing' : 'New listing')

@section('content')
<section class="listing-form mx-auto">
    <a class="back-link" href="{{ route('properties.mine') }}">← My listings</a>
    <h1 class="mt-3 mb-4">{{ $editing ? 'Edit listing' : 'Create a listing' }}</h1>
    <form class="surface" method="POST" enctype="multipart/form-data" action="{{ $editing ? route('properties.update', $property) : route('properties.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label" for="title">Property title</label>
            <input @class(['form-control', 'is-invalid' => $errors->has('title')]) id="title" name="title" value="{{ old('title', $property->title) }}" maxlength="255" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="location">Location or address</label>
            <input @class(['form-control', 'is-invalid' => $errors->has('location')]) id="location" name="location" value="{{ old('location', $property->location) }}" maxlength="255" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label class="form-label" for="price">Price (LKR)</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('price')]) id="price" name="price" type="number" min="0.01" max="999999999999.99" step="0.01" value="{{ old('price', $property->price) }}" required>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="contact_number">Contact number</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('contact_number')]) id="contact_number" name="contact_number" type="tel" value="{{ old('contact_number', $property->contact_number) }}" maxlength="25" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Description</label>
            <textarea @class(['form-control', 'is-invalid' => $errors->has('description')]) id="description" name="description" rows="5" maxlength="5000" required>{{ old('description', $property->description) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label" for="property_image">{{ $editing ? 'Replace property image' : 'Property image' }}</label>
            @if ($editing)
                <img class="current-image d-block mb-2" src="{{ route('properties.image', $property) }}" alt="Current property image">
            @endif
            <input @class(['form-control', 'is-invalid' => $errors->has('property_image')]) id="property_image" name="property_image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="image-help" data-max-bytes="{{ $maxImageBytes }}" @required(! $editing)>
            <p class="form-text mb-0" id="image-help">JPEG, PNG or WebP, up to {{ number_format($maxImageBytes / 1048576, 2, '.', '') }} MB on this server. Maximum dimensions are 6000 × 6000 pixels. @if ($editing) Leave empty to keep the current image. @endif</p>
            @error('property_image')
                <p class="invalid-feedback mb-0">{{ $message }}</p>
            @enderror
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Publish listing' }}</button>
            <a class="btn btn-outline-secondary" href="{{ route('properties.mine') }}">Cancel</a>
        </div>
    </form>
</section>
@endsection
