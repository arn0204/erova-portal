@extends('layouts.error')

@section('error-title')
    <small>Error 401</small><br>
    Unauthorised
@endsection

@section('error-body')
    <p class="mb-0">You do not have sufficient permissions to access this page.</p>
@stop
