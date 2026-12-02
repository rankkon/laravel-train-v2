<?php

return [
    'password' => [
        'letters' => '※Mật khẩu phải có ít nhất một chữ cái.',
        'numbers' => '※Mật khẩu phải có ít nhất một chữ số.',
        'symbols' => '※Mật khẩu phải có ít nhất một ký tự đặc biệt.',
    ],
    'custom'   => [
        'username'      => [
            'required' => '※Vui lòng điền tên đăng nhập.',
            'max'      => '※Tên đăng nhập không được quá :max ký tự.',
            'unique'   => '※Tên đăng nhập đã tồn tại.',
        ],
        'full_name'     => [
            'required' => '※Vui lòng nhập tên người dùng.',
            'max'      => '※Tên người dùng không được quá :max ký tự.',
        ],
        'password'      => [
            'required'  => '※Vui lòng điền mật khẩu.',
            'min'       => '※Mật khẩu phải có ít nhất :min ký tự.',
            'confirmed' => '※Xác nhận mật khẩu không khớp.',
        ],
        'password_confirmation' => [
            'required' => '※Vui lòng xác nhận mật khẩu.',
            'same'     => '※Xác nhận mật khẩu không khớp.',
        ],
        'email'         => [
            'required' => '※Vui lòng nhập email.',
            'email'    => '※Email không đúng định dạng.',
            'max'      => '※Email không được quá :max ký tự.',
            'unique'   => '※Email đã được sử dụng.',
        ],
        'birth_date'    => [
            'before_or_equal' => '※Ngày sinh không hợp lệ.',
            'date_format' => '※Ngày sinh không đúng định dạng.',
        ],
        'user_type'     => [
            'in' => '※Vui lòng chọn loại người dùng trong danh sách.',
        ],
        'department'    => [
            'in' => '※Vui lòng chọn phòng ban trong danh sách.',
        ],
        'title'         => [
            'required' => '※Vui lòng nhập tiêu đề.',
            'max'      => '※Tiêu đề không được quá :max ký tự.',
        ],
        'approver_id'   => [
            'required' => '※Vui lòng chọn người duyệt đang hoạt động.',
            'in'       => '※Vui lòng chọn người duyệt đang hoạt động.',
        ],
        'leave_type'    => [
            'required' => '※Vui lòng chọn loại đơn.',
            'in'       => '※Vui lòng chọn loại đơn trong danh sách.',
        ],
        'start_date'    => [
            'required'       => '※Vui lòng chọn ngày bắt đầu.',
            'after_or_equal' => '※Ngày bắt đầu không thể trước hôm nay.',
            'date_format' => '※Ngày bắt đầu không đúng định dạng.',
        ],
        'end_date'      => [
            'required'       => '※Vui lòng chọn ngày kết thúc.',
            'after_or_equal' => '※Ngày kết thúc phải cùng hoặc sau ngày bắt đầu.',
            'date_format' => '※Ngày kết thúc không đúng định dạng.',
        ],
        'attachment'    => [
            'mimes'    => '※Chỉ chấp nhận ảnh JPG, JPEG, PNG hoặc GIF.',
            'uploaded' => '※Tải tệp không thành công. Vui lòng chọn lại tệp.',
        ],
        'cancel_reason' => [
            'required' => '※Vui lòng nhập lý do hủy đơn.',
        ],
    ],
];
