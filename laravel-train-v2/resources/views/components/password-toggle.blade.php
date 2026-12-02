{{-- Nút con mắt dùng ở login và form sửa người dùng. type="button" giữ thao tác trong trình duyệt. --}}
<button type="button" class="password-toggle" aria-pressed="false" title="Hiện mật khẩu">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
        <circle cx="12" cy="12" r="3" />
        {{-- CSS bật nét gạch chéo khi mật khẩu đang hiện. --}}
        <path class="password-eye-slash" d="m3 3 18 18" />
    </svg>
</button>
<script id="password-toggle-script">
    // Tìm ô mật khẩu và nút hình con mắt trong form.
    const passwordInput = document.getElementById('password');
    const toggleButton  = document.querySelector('.password-toggle');

    toggleButton.addEventListener('click', function () {
        // Nếu ô đang che mật khẩu, lần bấm này sẽ chuyển sang hiện mật khẩu.
        const showPassword = passwordInput.type === 'password';
        const label        = showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu';

        // Đổi type giữa text và password để hiện hoặc che mật khẩu.
        passwordInput.type = showPassword ? 'text' : 'password';

        // Đổi gợi ý trên nút thành thao tác cho lần bấm tiếp theo.
        toggleButton.title = label;

        // Ghi trạng thái của nút để trình đọc màn hình và CSS nhận biết khi mật khẩu đang hiện.
        toggleButton.setAttribute('aria-pressed', String(showPassword));
    });
</script>
