@extends('layouts.app')

@section('title', 'Danh sách đơn')
@section('body-class', 'leave-list-page leave-list-screen')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/leave_list.css') }}">
@endsection

@section('content')
    <main class="leave-list">
        <p id="leave-message" hidden></p>
        <div id="leave-list" class="leave-list-content">
            @include('leaves.partials.list')
        </div>
    </main>
    @include('leaves.partials.cancel-dialog')
@endsection

@section('scripts')
    {{-- Trên trang danh sách, leaves.js xử lý tìm kiếm, sắp xếp, phân trang, duyệt và hủy đơn. --}}
    <script src="{{ asset('js/leaves.js') }}" defer></script>
@endsection
