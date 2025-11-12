@extends('layouts.bare')

@section('body')
    <div class="container-fluid">
        <div class="row align-items-center justify-content-center vh-100">
            <div class="col-sm-8 col-md-6 col-lg-4 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        @include('partials.messages')

                        @yield('auth-body')
                    </div>
                </div>

                @yield('auth-footer')
            </div>
        </div>
    </div>
@endsection
