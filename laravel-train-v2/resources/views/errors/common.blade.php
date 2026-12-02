@extends('layouts.app')

@section('title', __('messages.page_error'))
@section('body-class', 'error-page')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/error.css') }}">
@endsection

@section('content')
    <main class="error-content">
        <h1>{{ __('messages.page_error') }}</h1>
    </main>
@endsection
