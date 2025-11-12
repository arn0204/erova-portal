@extends('layouts.auth')

@section('auth-body')
    <x-form action="{{ route('password.update') }}">
        <x-form-input type="hidden" name="token" value="{{ request()->route('token') }}"/>

        <x-form-control type="email" name="email"/>

        <x-form-control type="password" name="password"/>

        <x-form-control type="password" name="password_confirmation"/>

        <button type="submit" class="btn btn-success">
            Reset Password
        </button>
    </x-form>
@endsection
