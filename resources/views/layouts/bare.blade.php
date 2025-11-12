<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>

    {{-- todo: replace App with appropriate app name --}}
    <title>{{ ! empty($title) ? ($title . ' - ') : null }}{{ config('app.name') }}</title>

    {{-- todo: remove if site should be indexed --}}
    <meta name="robots" content="noindex, nofollow">

    @yield('js-head')

    @section('css')
        @vite('resources/sass/app.scss')
        @stack('css')
    @show
</head>

<body>

@yield('body')

@section('js')
    @vite('resources/js/app.js')
    @stack('js')
@show

@yield('body-end')
</body>
</html>
