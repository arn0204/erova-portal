@extends('layouts.bare')

@section('body')
    <div class="container">
        @section('messages')
            @include('partials.messages')
        @show

        @yield('content')
    </div>
@endsection
