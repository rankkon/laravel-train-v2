@extends('layouts.base')

@section('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('body-attributes')
    data-login-url="{{ route('login') }}"
@endsection

@section('body')
    @include('layouts.header')
    @include('components.sidebar')
    @yield('content')
    @include('components.confirmation')
    {{-- app.js xử lý AJAX, popup xác nhận và các thao tác chung trên form. defer chạy script sau khi trình duyệt đọc xong HTML. --}}
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
