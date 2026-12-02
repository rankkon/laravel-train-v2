<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Http\Middleware\ActiveUser;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware(ActiveUser::class)->except('logout');
        $this->middleware('guest')->only('showLogin','login');
        $this->middleware('auth')->only('showPasswordEdit', 'passwordUpdate');
    }

    // Hiện form login
    public function showLogin() : View {
        return view('auth.login');
    }

    // Xử lý login
    public function login(Request $request) : RedirectResponse {
        if($request->input('action') === 'clear'){
            return redirect()->route('login'); // Mở lại form login khi user bấm xóa trống
        }

        $data = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::query()->where('username', $data['username'])->first();

        // Kiểm tra thông tin đăng nhập
        if (! $user || ! Hash::check($data['password'], $user->password_hash)) {
            throw ValidationException::withMessages([
                'login' => __('messages.login_failed'),
            ])->redirectTo(route('login'));
        }

        // Kiểm tra trạng thái user
        if ($user->status !== AppConstants::STATUS_ACTIVE) {
            throw ValidationException::withMessages([
                'login' => __('messages.account_locked'),
            ])->redirectTo(route('login'));
        }

        Auth::login($user); // login thành công
        return redirect()->route($user->password_status === 0 // Chưa đổi mật khẩu lần đầu
        ? 'password.edit' : 'dashboard'); 
    }

    // Xử lý logout
    public function logout(Request $request) : RedirectResponse {
        Auth::logout(); // Thoát trạng lái login
        $request->session()->invalidate(); // Xóa session cũ
        $request->session()->regenerateToken(); // Tạo token mới
        return redirect()->route('login');
    }

    // Hiện form đổi mật khẩu lần đầu
    public function showPasswordEdit(Request $request) : View|RedirectResponse {
        return $request->user()->password_status === 0 // Chưa đổi mật khẩu lần đầu
        ? view('auth.set-password') : redirect()->route('dashboard');
    }

    // Xử lý đổi mật khẩu lần đầu
    public function passwordUpdate(Request $request) : JsonResponse {
        DB::beginTransaction();
        try{
            $user = User::Where('id', $request->user()->id)->lockForUpdate()->first();
            abort_unless($user && $user->password_status === 0 && $user->status === AppConstants::STATUS_ACTIVE, 403); // Chỉ cho phép đổi mật khẩu lần đầu khi user đang hoạt động
            $data = $request->validate([
                'password' => ['required', Password::min(8)->letters()->numbers()->symbols()],
                'password_confirmation' => ['required', 'same:password'],
            ]);
            $user->update([
                'password_hash'   => Hash::make($data['password']),
                'password_status' => 1,
                'update_at'       => now(),
            ]);
            DB::commit();
        } catch(Throwable $e){
            Log::error('Error setting initial password: ' . $e->getMessage(), ['exception' => $e]);
            DB::rollBack();
            throw $e;
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['redirect' => route('login')]);
    }
}
