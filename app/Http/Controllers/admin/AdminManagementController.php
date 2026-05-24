<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\AdminModel;
use Illuminate\Http\Request;

class AdminManagementController extends Controller
{
    private $admin;

    public function __construct()
    {
        $this->admin = new AdminModel();
    }
    public function index()
    {
        $title = 'Quản lý Admin';

        $admin = $this->admin->getAdmin();

        return view('admin.profile-admin', compact('title', 'admin'));
    }

    public function updateAdmin(Request $request)
    {
        $fullName = $request->fullName;
        $password = $request->password;
        $email = $request->email;
        $address = $request->address;

        $admin = $this->admin->getAdmin();
        $oldPass = $admin->passWord;

        $dataUpdate = [
            'fullName' => $fullName,
            'email' => $email,
            'address' => $address
        ];

        if (!empty($password)) {
            if (!\Hash::check($password, $oldPass)) {
                $dataUpdate['passWord'] = \Hash::make($password);
            }
        }

        $update = $this->admin->updateAdmin($dataUpdate);
        $newinfo = $this->admin->getAdmin();
        if ($update) {
            return response()->json(
                [
                    'success' => true,
                    'data' => $newinfo
                ]
            );
        } else {
            return response()->json(['success' => false, 'message' => 'Không có thông tin nào thay đổi!']);
        }
    }

    public function updateAvatar(Request $req)
    {
        try {
            \Log::info('Admin avatar upload started');

            $avatar = $req->file('avatarAdmin');
            \Log::info('Admin file received: ' . $avatar->getClientOriginalName());

            // Tạo tên mới cho tệp ảnh
            $filename = 'avt_admin.jpg'; // Tên tệp mới
            $oldPath = public_path('admin/assets/images/user-profile/avt_admin.jpg');
            if (file_exists($oldPath)) {
                unlink($oldPath);
                \Log::info('Old admin avatar deleted');
            }

            // Di chuyển ảnh vào thư mục public/admin/assets/images/user-profile/
            $update = $avatar->move(public_path('admin/assets/images/user-profile'), $filename);
            \Log::info('Admin file moved: ' . ($update ? 'success' : 'failed'));

            if (!$update) {
                \Log::error('Admin avatar move failed');
                return response()->json(['success' => false, 'message' => 'Có vấn đề khi cập nhật ảnh!']);
            }
            \Log::info('Admin avatar update completed');
            ob_clean(); // Clear any output buffers to prevent HTML in JSON response
            return response()->json(['success' => true, 'message' => 'Cập nhật ảnh thành công!']);
        } catch (\Exception $e) {
            \Log::error('Admin avatar upload exception: ' . $e->getMessage());
            ob_clean(); // Clear any output buffers
            return response()->json(['success' => false, 'message' => 'Có lỗi xảy ra. Vui lòng thử lại sau.'], 500);
        }
    }

}
