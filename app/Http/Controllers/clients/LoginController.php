<?php

namespace App\Http\Controllers\clients;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\admin\LoginModel;
use App\Models\clients\Login;
use App\Models\clients\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{

    private $login;
    private $adminLogin;
    protected $user;

    public function __construct()
    {
        $this->login = new Login();
        $this->adminLogin = new LoginModel();
        $this->user = new User();
    }
    public function index()
    {
        $title = 'Đăng nhập';
        return view('clients.login', compact('title'));
    }


    public function register(Request $request)
    {
        $request->validate([
            'username_register' => 'required|string|max:50',
            'email_register' => 'required|email',
            'password_register' => 'required|string|min:6',
        ]);

        $username_regis = $request->username_register;
        $email = $request->email_register;
        $password_regis = $request->password_register;

        $checkAccountExist = $this->login->checkUserExist($username_regis, $email);
        if ($checkAccountExist) {
            return response()->json([
                'success' => false,
                'message' => 'Tên người dùng hoặc email đã tồn tại!'
            ]);
        }

        $activation_token = Str::random(60); // Tạo token ngẫu nhiên
        // Nếu không tồn tại, thực hiện đăng ký
        $dataInsert = [
            'userName'         => $username_regis,
            'email'            => $email,
            'passWord'         => \Hash::make($password_regis),
            'activation_token' => $activation_token,
            'isActive'         => 'n',
            'createdDate'      => now()->toDateString(),
            'updatedDate'      => now()->toDateString()
        ];

        $this->login->registerAcount($dataInsert);

        // Gửi email kích hoạt
        try {
            $this->sendActivationEmail($email, $activation_token);
        } catch (\Exception $e) {
            // Log the error but continue
            \Log::error('Failed to send activation email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Đăng ký thành công! Vui lòng kiểm tra email để kích hoạt tài khoản.'
        ]);
    }

    public function sendActivationEmail($email, $token)
    {
        $activation_link = route('activate.account', ['token' => $token]);

        Mail::send('clients.mail.emails_activation', ['link' => $activation_link], function ($message) use ($email) {
            $message->to($email);
            $message->subject('Kích hoạt tài khoản của bạn');
        });
    }

    public function activateAccount($token)
    {
        $user = $this->login->getUserByToken($token);
        if ($user) {
            $this->login->activateUserAccount($token);

            return redirect('/login')->with('message', 'Tài khoản của bạn đã được kích hoạt!');
        } else {
            return redirect('/login')->with('error', 'Mã kích hoạt không hợp lệ!');
        }
    }

    //Xử lý người dùng đăng nhập
    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // Nếu là admin, login admin trước để redirect đến admin dashboard
        $adminLogin = $this->adminLogin->login($username, $password);
        if ($adminLogin !== null) {
            $request->session()->put('admin', $username);
            toastr()->success("Đăng nhập thành công!", 'Thông báo');
            return response()->json([
                'success' => true,
                'message' => 'Đăng nhập admin thành công!',
                'redirectUrl' => route('admin.dashboard'),
            ]);
        }

        $data_login = [
            'username' => $username,
            'password' => $password
        ];

        $user_login = $this->login->login($data_login);
        if ($user_login != null) {
            $userId = $this->user->getUserId($username);
            $user = $this->user->getUser($userId);
            $request->session()->put('username', $username);
            $request->session()->put('avatar', optional($user)->avatar);
            toastr()->success("Đăng nhập thành công!", 'Thông báo');
            return response()->json([
                'success' => true,
                'message' => 'Đăng nhập thành công!',
                'redirectUrl' => route('home'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Thông tin tài khoản không chính xác!',
        ]);
    }

    //Xử lý đăng xuất
    public function logout(Request $request)
    {
        // Xóa session lưu trữ thông tin người dùng đã đăng nhập
        $request->session()->forget('username');
        $request->session()->forget('avatar');
        $request->session()->forget('userId');
        toastr()->success("Đăng xuất thành công!",'Thông báo');
        return redirect()->route('home');
    }


}
