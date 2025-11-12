@extends('layouts.bare')

@push('css')
    <style>
        .error-container {
            height: auto;
            max-width: 600px;
            text-align: center;
        }
    </style>
@endpush

@section('body')
    <div class="d-flex align-items-center justify-content-center w-100 vh-100">
        <div class="error-container">
            <h1 class="text-danger mb-3">
                @yield('error-title')
            </h1>
            <div class="card">
                <div class="card-body">
                    @yield('error-body')
                </div>
            </div>
        </div>
    </div>
@endsection
