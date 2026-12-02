@extends('layouts.app')

@section('title', 'Đặt mật khẩu mới')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endsection

@section('content')
    <dialog id="password-setup-dialog" class="popup-dialog password-setup-dialog" closedby="none">
        <div class="popup-header">
            <h2 class="popup-title">{{ __('messages.password_setup_title') }}</h2>
        </div>

        <p class="password-setup-description">{{ __('messages.password_setup_description') }}</p>

        <form id="password-setup-form" method="post" action="{{ route('password.update') }}" novalidate>
            @csrf
            <div class="password-setup-fields">
                <div>
                    <label for="new-password">Mật khẩu mới <span class="password-setup-required">*</span></label>
                    <input type="password" id="new-password" name="password" required
                        data-required-message="{{ __('validation.custom.password.required') }}">
                    <p id="new-password-error" class="password-setup-error" data-form-error="password" hidden></p>
                </div>
                <div>
                    <label for="password-confirmation">Xác nhận mật khẩu <span class="password-setup-required">*</span></label>
                    <input type="password" id="password-confirmation" name="password_confirmation" required
                        data-mismatch-message="{{ __('validation.custom.password.confirmed') }}">
                    <p id="password-confirmation-error" class="password-setup-error" data-form-error="password_confirmation" hidden></p>
                </div>
                <p class="password-setup-error" data-form-error="form" hidden></p>
            </div>
            <div class="popup-actions">
                <button type="submit" class="popup-button popup-confirm">Lưu mật khẩu</button>
            </div>
        </form>
    </dialog>
@endsection

@section('scripts')
    <script>
        // Lấy popup, form và hai ô nhập theo tên trường gửi lên Laravel.
        const passwordDialog = document.getElementById('password-setup-dialog');
        const passwordForm   = document.getElementById('password-setup-form');
        const newPassword = passwordForm.elements.namedItem('password');
        const passwordConfirmation = passwordForm.elements.namedItem('password_confirmation');

        // Mở popup ngay, đặt con trỏ vào ô mật khẩu mới và chặn phím Escape.
        passwordDialog.showModal();
        newPassword.focus();
        passwordDialog.addEventListener('cancel', event => event.preventDefault());

        passwordForm.addEventListener('submit', async event => {
            // Gửi form bằng JavaScript và xóa thông báo từ lần gửi trước.
            event.preventDefault();
            clearFieldErrors(passwordForm);

            // Kiểm tra hai ô có dữ liệu và khớp nhau. Laravel kiểm tra thêm độ mạnh mật khẩu.
            if (!newPassword.value) {
                showFieldError(newPassword.name, newPassword.dataset.requiredMessage, passwordForm);
            }
            if (!passwordConfirmation.value || (newPassword.value && passwordConfirmation.value !== newPassword.value)) {
                showFieldError(passwordConfirmation.name, passwordConfirmation.dataset.mismatchMessage, passwordForm);
            }
            // Nếu có lỗi, đưa con trỏ vào ô lỗi đầu tiên và dừng gửi form.
            const invalidField = passwordForm.querySelector('[aria-invalid="true"]');
            if (invalidField) {
                invalidField.focus();
                return;
            }

            // Hiện hộp chờ và gửi dữ liệu form bằng POST đến route password.update.
            try {
                await withLoading(async () => {
                    const response = await sendRequest(passwordForm.action, {
                        method: 'POST',
                        body: new FormData(passwordForm),
                    });
                    // Lưu thành công thì mở trang đăng nhập theo URL Laravel trả về.
                    const result         = await response.json();
                    window.location.href = result.redirect;
                });
            } catch (error) {
                // Dùng lỗi theo trường từ Laravel. Nếu phản hồi thiếu danh sách lỗi, hiện lỗi chung.
                const errors = error.errors ?? { form: [confirmation.dataset.error] };
                for (const [field, messages] of Object.entries(errors)) {
                    // Điền lỗi vào thẻ p tương ứng. Nếu trường thiếu chỗ hiển thị, dùng vùng lỗi chung.
                    if (!showFieldError(field, messages.join('\n'), passwordForm)) {
                        showFieldError('form', messages.join('\n'), passwordForm);
                    }
                }
                // Đưa con trỏ về ô lỗi đầu tiên nếu có.
                passwordForm.querySelector('[aria-invalid="true"]')?.focus();
            }
        });
    </script>
@endsection
