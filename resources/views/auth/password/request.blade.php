@extends('layouts.auth')

@section('auth-body')
    <x-form action="{{ route('password.email') }}">
        <p>Forgot your password? Enter the email address for your account and we will email you a password reset
            link.</p>

        <x-form-control type="email" name="email"/>

        <button type="submit" class="btn btn-success">
            Email Password Reset Link
        </button>
    </x-form>
@endsection

@section('auth-footer')
    <div class="mt-2 text-center">
        <a href="{{ route('login') }}">Remember your password? Log in here</a>
    </div>
@endsection
