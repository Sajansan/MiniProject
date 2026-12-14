@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<section class="auth-panel surface mx-auto">
    <h1>Create an account</h1>
    <p class="text-secondary mb-4">Join EstateHub to explore and publish properties.</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="name">Full name</label>
            <input @class(['form-control', 'is-invalid' => $errors->has('name')]) id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" minlength="2" maxlength="255" pattern=".*\p{L}.*" title="Enter your full name (at least 2 characters, containing at least one letter)." required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input @class(['form-control', 'is-invalid' => $errors->has('email')]) id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" pattern="[^\s@]+@[^\s@]+\.[^\s@]{2,}" title="Enter a valid email address (e.g. name@example.com)." required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div class="input-group has-validation">
                <input @class(['form-control', 'is-invalid' => $errors->has('password')]) id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="password-help" required>
                <x-password-toggle target="password" />
            </div>
            <p class="form-text mb-0" id="password-help">Use at least 8 characters.</p>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <div class="input-group has-validation">
                <input @class(['form-control', 'is-invalid' => $errors->has('password')]) id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="72" data-match-password="password" required>
                <x-password-toggle target="password_confirmation" show-label="Show confirm password" hide-label="Hide confirm password" />
            </div>
        </div>
        <button class="btn btn-primary w-100" type="submit">Create account</button>
    </form>
    <p class="mt-4 mb-0 text-center">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</section>
@endsection
