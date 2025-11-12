@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-sm-8 col-md-6 col-lg-4">
            <div class="card">
                <div class="card-header">Your email address needs to be verified</div>
                <div class="card-body">
                    <p>You have been sent an email, which includes a verification link that must be clicked in order to
                        verify your email address.</p>

                    @if(session('status') !== \Laravel\Fortify\Fortify::VERIFICATION_LINK_SENT)
                        <p>If you have not received an email within a few minutes, and confirmed it is not in your spam
                            folder, you can request a new verification email below.</p>

                        <x-form action="{{ route('verification.send') }}">
                            <button type="submit" class="btn btn-success">
                                Re-send verification email
                            </button>
                        </x-form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
