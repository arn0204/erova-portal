@extends('layouts.auth')

@section('auth-body')
    <x-form action="{{ route('two-factor.login') }}">
        <div class="standard-code-toggle">
            <x-form-control type="text" name="code" inputmode="numeric" pattern="\d{6}" :prefillValue="false"/>
        </div>
        <div class="recovery-code-toggle d-none">
            <x-form-control type="text" name="recovery_code" :prefillValue="false"/>
        </div>

        <button type="submit" class="btn btn-success">
            Proceed
        </button>

        <div class="standard-code-toggle form-text mt-3">
            Lost your 2FA device? <a href="#" class="toggle-code" data-mode="recovery">Use a recovery code</a>
        </div>
        <div class="recovery-code-toggle form-text mt-3 d-none">
            Found your 2FA device? <a href="#" class="toggle-code" data-mode="standard">Use a standard code</a>
        </div>
    </x-form>
@endsection

@section('auth-footer')
    <div class="mt-2 text-center">
        <a href="{{ route('login') }}">Return to login?</a>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const standardMode = 'standard';
            const recoveryMode = 'recovery';

            function toggleCodes(mode) {
                mode = mode === standardMode ? standardMode : recoveryMode;
                var oppositeMode = mode === standardMode ? recoveryMode : standardMode;
                Array.from(document.getElementsByClassName(mode + '-code-toggle')).forEach(function (el) {
                    el.classList.remove('d-none');
                });
                Array.from(document.getElementsByClassName(oppositeMode + '-code-toggle')).forEach(function (el) {
                    el.classList.add('d-none');
                });

                document.getElementById(mode === standardMode ? 'code' : 'recovery_code').removeAttribute('disabled');
                document.getElementById(mode !== standardMode ? 'code' : 'recovery_code').setAttribute('disabled', 'disabled');
            }

            Array.from(document.getElementsByClassName('toggle-code')).forEach(function (toggleElement) {
                toggleElement.addEventListener('click', function (event) {
                    event.preventDefault();
                    toggleCodes(event.target.dataset.mode);
                })
            });

            toggleCodes(standardMode);
        });
    </script>
@endpush
