{{-- CSS vẽ vòng quay. JavaScript mở dialog khi bắt đầu xử lý. --}}
<dialog id="loading-dialog" class="loading-dialog">
    <span class="loading-spinner"></span>
    <p>{{ __('messages.processing') }}</p>
</dialog>

<script>
    // Lấy thẻ dialog dùng để báo người dùng chờ trong lúc xử lý.
    const loadingDialog = document.getElementById('loading-dialog');

    // active true để mở hộp loading và false để đóng. Nếu hộp đã mở, trả false để chặn lần mở tiếp theo.
    function setLoading(active) {
        if (active) {
            if (loadingDialog.open) return false;
            loadingDialog.showModal();
        } else {
            loadingDialog.close();
        }
        return true;
    }

    // Form gửi AJAX truyền hàm gửi request vào withLoading() để mở hộp chờ trong lúc đợi phản hồi.
    async function withLoading(action) {
        if (!setLoading(true)) return;

        // Ghi nhớ các nút đang bật để chỉ khôi phục đúng những nút này sau đó.
        const buttons = [...document.querySelectorAll('button:enabled, input[type="submit"]:enabled')];
        buttons.forEach(button => button.disabled = true);

        try {
            return await action();
        } finally {
            // Bật lại các nút và đóng hộp loading dù thao tác thành công hay báo lỗi.
            buttons.forEach(button => button.disabled = false);
            setLoading(false);
        }
    }

    // Chặn Escape đóng hộp loading khi thao tác vẫn đang chạy.
    loadingDialog.addEventListener('cancel', event => event.preventDefault());

    // Bật loading cho form POST thường. Form AJAX tự gọi withLoading().
    // Nếu hộp đã mở, chặn lần submit tiếp theo để tránh gửi form hai lần.
    document.addEventListener('submit', event => {
        if (!event.defaultPrevented && event.target.method === 'post' && !setLoading(true)) {
            event.preventDefault();
        }
    });

    // Đóng hộp chờ cũ nếu trình duyệt khôi phục trang bằng nút Quay lại hoặc Tiến tới.
    window.addEventListener('pageshow', event => {
        if (event.persisted) setLoading(false);
    });
</script>
