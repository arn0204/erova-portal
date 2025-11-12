@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-sm-8 col-md-6 col-lg-4">
            <div class="card">
                <div class="card-header">Confirm your password</div>
                <div class="card-body">
                    <p>You must confirm your password before proceeding.</p>

                    <x-form action="{{ route('password.confirm') }}">
                        <x-form-control type="password" name="password"/>

                        <button type="submit" class="btn btn-success">
                            Continue
                        </button>
                    </x-form>
                </div>
            </div>
        </div>
    </div>
@endsection
