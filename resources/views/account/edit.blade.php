@extends('layouts.app')

@php
    $feature_class = \Laravel\Fortify\Features::class;
@endphp

@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            @if($feature_class::enabled($feature_class::updateProfileInformation()))
                <h1 id="account-settings" class="mt-0">Your account details</h1>

                @include('partials.error-bag', ['name' => 'updateProfileInformation'])

                <x-form action="{{ route('user-profile-information.update') }}" method="PUT">
                    <x-form-control type="text" name="name" value="{{ $user->name }}" required/>

                    <x-form-control type="email" name="email" value="{{ $user->email }}" required/>

                    <x-button type="submit" success>Update account details</x-button>
                </x-form>

                <hr class="my-4">
            @endif

            @if($feature_class::enabled($feature_class::updatePasswords()))

                <h1 id="password-settings" class="mt-0">Your account password</h1>

                @include('partials.error-bag', ['name' => 'updatePassword'])

                <x-form action="{{ route('user-password.update') }}" method="PUT">
                    <x-form-control type="password" name="current_password" required/>

                    <x-form-control type="password" name="password" required/>

                    <x-form-control type="password" name="password_confirmation" required/>

                    <x-button type="submit" success>Update password</x-button>
                </x-form>

                <hr class="my-4">
            @endif

            @if($feature_class::enabled($feature_class::twoFactorAuthentication()))
                <h1 id="two-factor-settings" class="mt-0">Two factor authentication</h1>

                @if( ! $user->hasEnabledTwoFactorAuthentication())
                    @if(session('status') === \Laravel\Fortify\Fortify::TWO_FACTOR_AUTHENTICATION_ENABLED || (isset($errors) && $errors->hasBag('confirmTwoFactorAuthentication')))
                        @include('partials.error-bag', ['name' => 'confirmTwoFactorAuthentication'])

                        <p>In the authenticator app of your choice, scan the below QR code. Once scanned, enter the
                            number into the field below to confirm it has been set up correctly.</p>

                        <div class="mb-3 text-center">
                            {!! $user->twoFactorQrCodeSvg() !!}
                        </div>

                        <x-form action="{{ route('two-factor.confirm') }}">
                            <div class="row">
                                <div class="col-sm-6 offset-sm-3">
                                    <x-form-control type="number" max="999999" name="code" required
                                                    :prefillValue="false"/>
                                    <x-button type="submit" class="w-100" success>Verify code</x-button>
                                </div>
                            </div>

                        </x-form>
                    @else
                        <p class="text-danger">Two-factor authentication is <b>disabled</b> on your account. It is
                            recommended to enable two-factor authentication in order to further secure your account.</p>

                        <x-form action="{{ route('two-factor.enable') }}">
                            <x-button type="submit" success>Enable two-factor authentication</x-button>
                        </x-form>
                    @endif
                @else
                    <p class="text-success">You have two-factor authentication <b>enabled</b> on your account.</p>

                    <x-form action="{{ route('two-factor.disable') }}" method="DELETE"
                            onsubmit="return confirm('Are you sure you want to disable two-factor authentication on your account?');">
                        <x-button type="submit" danger>Disable two-factor authenticaton</x-button>
                    </x-form>

                    <h2 class="mt-3">Your recovery codes</h2>

                    <p>Your recovery codes allow you to re-gain access to your account without your 2FA device (such as
                        if your device is lost or broken). These should be kept in a secure location, and are only valid
                        for a one-time use per code.</p>

                    <div id="recovery-codes" class="d-none"></div>

                    <div class="d-flex align-items-center">
                        <a href="#" id="load-recovery-codes" class="btn btn-info me-4 flex-grow-1">View recovery
                            codes</a>

                        <x-form action="{{ route('two-factor.recovery-codes') }}" class="flex-grow-1"
                                onsubmit="return confirm('Are you sure you want to regenerate your recovery codes? This will invalidate your previous recovery codes.');">
                            <x-button type="submit" class="w-100" warning>Regenerate recovery codes</x-button>
                        </x-form>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var destination = '{{ $destination ?? null }}';

            switch (destination) {
                case 'account':
                    window.location.hash = '#account-settings';
                    break;
                case 'password':
                    window.location.hash = '#password-settings';
                    break;
                case 'two-factor':
                    window.location.hash = '#two-factor-settings';
                    break;
            }

            @if($user->hasEnabledTwoFactorAuthentication())
            var recoveryCodes = document.getElementById('recovery-codes');
            var failedToLoadRecoveryCodes = function () {
                recoveryCodes.className = '';
                recoveryCodes.classList.add('text-danger');
                recoveryCodes.innerText = 'There was an error loading your recovery codes, please try again.';
            };
            document.getElementById('load-recovery-codes').addEventListener('click', function (event) {
                event.preventDefault();
                var xhr = new XMLHttpRequest();
                xhr.onerror = failedToLoadRecoveryCodes;
                xhr.onload = function () {
                    if (xhr.status !== 200) {
                        failedToLoadRecoveryCodes();
                        return;
                    }

                    var response = JSON.parse(xhr.responseText);

                    var preElem = document.createElement('pre');
                    preElem.classList.add('mt-1', 'p-3', 'lh-lg', 'bg-light', 'border', 'border-dark', 'border-1', 'text-center');
                    preElem.innerText = response.join("\n");
                    recoveryCodes.className = '';
                    recoveryCodes.innerText = 'Your recovery codes are shown below, please store these securely as you may need them if you lose access to your 2FA device.';
                    recoveryCodes.appendChild(preElem);
                };

                xhr.open('GET', '{{ route('two-factor.recovery-codes') }}');
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.send();
            });
            @endif
        });
    </script>
@endpush
