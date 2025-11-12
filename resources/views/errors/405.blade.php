@extends('layouts.error')

@section('error-title')
    <small>Error 405</small><br>
    Method Not Allowed
@endsection

@section('error-body')
    <p class="mb-0">You're trying to access a page incorrectly, please try again using the proper method.</p>
@stop
