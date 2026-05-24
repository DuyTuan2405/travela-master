<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use App\Models\clients\User;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{

    public function __construct()
    {
        parent::__construct(); // Gọi constructor của Controller để khởi tạo $user
    }

    public function index()
    {
        $title = 'Thông tin cá nhân';
        $userId = $this->getUserId();
        $user = $this->user->getUser($userId);
        // dd( $userId );
        return view('clients.user-profile', compact('title', 'user'));
    }

    public function update(Request $req)
    {
        $fullName = $req->fullName;
        $address = $req->address;
        $email = $req->email;
        $phone = $req->phone;

        $dataUpdate = [
            'fullName' => $fullName,
            'address' => $address,
            'email' => $email,
            'phoneNumber' => $phone
        ];

        $userId = $this->getUserId();

        $update = $this->user->updateUser($userId, $dataUpdate);
        if (!$update) {
            return response()->json(['error' => true, 'message' => 'Bạn chưa thay đổi thông tin nào, vui lòng kiểm tra lại!']);
        }
        return response()->json(['success' => true, 'message' => 'Cập nhật thông tin thành công!']);
    }
    public function changePassword(Request $req)
    {
        $userId = $this->getUserId();
        $user = $this->user->getUser($userId);

        if (\Hash::check($req->oldPass, $user->passWord)) {
            $update = $this->user->updateUser($userId, ['passWord' => \Hash::make($req->newPass)]);
            if (!$update) {
                return response()->json(['error' => true, 'message' => 'Mật khẩu mới trùng với mật khẩu cũ!']);
            } else {
                return response()->json(['success' => true, 'message' => 'Đổi mật khẩu thành công!']);

            }
        } else {
            return response()->json(['error' => true, 'message' => 'Mật khẩu cũ không chính xác.'], 500);
        }
    }

    public function changeAvatar(Request $req)
    {
        try {
            \Log::info('Avatar upload started');

            $userId = $this->getUserId();
            \Log::info('User ID: ' . $userId);

            if (!$userId) {
                \Log::error('User ID is null - session issue');
                return response()->json(['success' => false, 'message' => 'Phiên đăng nhập hết hạn. Vui lòng đăng nhập lại.'], 401);
            }

            $req->validate([
                'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
            ]);

            // Lấy tệp ảnh
            $avatar = $req->file('avatar');
            \Log::info('File received: ' . $avatar->getClientOriginalName());

            // Tạo tên mới cho tệp ảnh
            $filename = time() . '.' . $avatar->getClientOriginalExtension(); // Tên tệp mới theo thời gian
            \Log::info('New filename: ' . $filename);

            $user = $this->user->getUser($userId);
            if (!$user) {
                \Log::error('User not found in database for ID: ' . $userId);
                return response()->json(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng.'], 404);
            }
            \Log::info('Current user avatar: ' . ($user->avatar ?? 'null'));

            if ($user->avatar && $user->avatar !== 'user_avatar.jpg') {
                // Đường dẫn đến ảnh cũ
                $oldAvatarPath = public_path('admin/assets/images/user-profile/' . $user->avatar);

                // Kiểm tra tệp cũ có tồn tại và xóa nếu có
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                    \Log::info('Old avatar deleted');
                }
            }

            // Di chuyển ảnh vào thư mục public/admin/assets/images/user-profile/
            $targetPath = public_path('admin/assets/images/user-profile');
            \Log::info('Target path: ' . $targetPath);

            $avatar->move($targetPath, $filename);
            \Log::info('File moved successfully');

            $update = $this->user->updateUser($userId, ['avatar' => $filename]);
            \Log::info('Database update result: ' . $update);

            if (!$update) {
                \Log::error('Database update failed for user ' . $userId);
                return response()->json(['success' => false, 'message' => 'Có vấn đề khi cập nhật ảnh!']);
            }

            $req->session()->put('avatar', $filename);
            \Log::info('Session updated');
            ob_clean(); // Clear any output buffers to prevent HTML in JSON response
            return response()->json(['success' => true, 'message' => 'Cập nhật ảnh thành công!']);
        } catch (\Exception $e) {
            \Log::error('Avatar upload exception: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            ob_clean(); // Clear any output buffers
            return response()->json(['success' => false, 'message' => 'Có lỗi xảy ra. Vui lòng thử lại sau.'], 500);
        }
    }

}
