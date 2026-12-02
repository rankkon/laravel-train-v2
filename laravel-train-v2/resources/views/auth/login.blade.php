@extends('layouts.base')

@section('title', 'Đăng nhập')
@section('body-class', 'login-page')

@section('styles')
     <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('body')
    <div class="login-surface">
        @include('layouts.header')

        <main class="login-container">
            <h1 class="login-title">Sanshin IT Solution</h1>

            {{-- Form gửi POST và hiển thị lỗi do server trả về --}}
            <form method="post" action="{{ route('login.submit') }}" novalidate>
                @csrf
                <div class="login-field login-username @error('username') login-field-invalid @enderror">
                    <label for="username">Tên đăng nhập</label>
                    <span class="required-marker">*</span>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           @if ($errors->has('username') || $errors->has('login')) class="login-input-error" aria-invalid="true" autofocus @endif
                           @if ($errors->has('username')) aria-describedby="login-username-error"
                           @elseif ($errors->has('login')) aria-describedby="login-credentials-error" @endif
                           placeholder="Tên đăng nhập" required>
                    @error('username')
                        <p class="login-field-error" id="login-username-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="login-field login-password @error('password') login-field-invalid @enderror">
                    <label for="password">Mật khẩu</label>
                    <span class="required-marker">*</span>
                    <input type="password" id="password" name="password"
                           @error('password')
                               class="login-input-error" aria-invalid="true" aria-describedby="login-password-error"
                               @unless ($errors->has('username')) autofocus @endunless
                           @enderror
                           placeholder="Mật khẩu" required>
                    @include('components.password-toggle')
                    @error('password')
                        <p class="login-field-error" id="login-password-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="login-actions">
                    <button class="button-login">
                        <span class="button-text">Login</span>
                    </button>
                    <button class="button-clear" name="action" value="clear">
                        <span class="button-text">Clear</span>
                    </button>
                </div>

                {{-- Hiển thị thông báo khi sai thông tin đăng nhập hoặc tài khoản bị khóa. --}}
                @error('login')
                    <p class="login-error" id="login-credentials-error">{{ $message }}</p>
                @enderror
            </form>
        </main>
    </div>
@endsection
