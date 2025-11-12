@extends('layouts.auth')

@section('auth-body')
    <x-form action="{{ route('login') }}">
        <x-form-control type="email" name="email"/>

        <x-form-control type="password" name="password"/>

        <div class="mb-3">
            <x-form-checkbox name="remember">Keep me logged in</x-form-checkbox>
        </div>

        <button type="submit" class="btn btn-success">
            Log in
        </button>
    </x-form>
@endsection

@section('auth-footer')
    <div class="mt-2 text-center">
        <a href="{{ route('password.request') }}">Forgot your password?</a>
    </div>
@endsection
