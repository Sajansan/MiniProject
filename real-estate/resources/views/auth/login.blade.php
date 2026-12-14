@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<section class="auth-panel surface mx-auto">
    <h1>Sign in</h1>
    <p class="text-secondary mb-4">Browse properties and manage your listings.</p>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input @class(['form-control', 'is-invalid' => $errors->has('email')]) id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" maxlength="255" required>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <div class="input-group has-validation">
                <input @class(['form-control', 'is-invalid' => $errors->has('password')]) id="password" name="password" type="password" autocomplete="current-password" required>
                <x-password-toggle target="password" />
            </div>
        </div>
        <button class="btn btn-primary w-100" type="submit">Sign in</button>
    </form>
    <p class="mt-4 mb-0 text-center">New to EstateHub? <a href="{{ route('register') }}">Create an account</a></p>
</section>
@endsection
