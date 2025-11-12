@extends('layouts.error')

@section('js-head')
    @parent
    <meta http-equiv="refresh" content="60"/>
@endsection

@section('error-title')
    Down for maintenance
@endsection

@section('error-body')
    <p>The system is undergoing maintenance, this should only take a few moments.</p>

    <p>This page should refresh every 60 seconds to get you back into the system when it's available.</p>

    <p class="mb-0"><small>If the page does not automatically refresh, press F5 on your keyboard or tap the
            refresh/reload icon.</small></p>
@stop
