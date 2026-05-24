<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\ToursModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class ToursManagementController extends Controller
{
    private $tours;

    public function __construct()
    {
        $this->tours = new ToursModel();
    }
    public function index()
    {
        $title = 'Quản lý Tours';

        $tours = $this->tours->getAllTours();
        return view('admin.tours', compact('title', 'tours'));
    }

    public function pageAddTours()
    {
        $title = 'Thêm Tours';

        return view('admin.add-tours', compact('title'));
    }

    public function addTours(Request $request)
    {
        ob_clean();
        try {
            $name = $request->input('name');
            $destination = $request->input('destination');
            $domain = $request->input('domain');
            $quantity = $request->input('number');
            $price_adult = $request->input('price_adult');
            $price_child = $request->input('price_child');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $description = $request->input('description');
            $images = $request->input('images'); // JSON string of image filenames

            if (!$name || !$destination || !$domain || !$start_date || !$end_date) {
                return response()->json(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin bắt buộc'], 422);
            }

            // Chuyển start_date và end_date từ định dạng d/m/Y sang Y-m-d
            try {
                $startDate = Carbon::createFromFormat('d/m/Y', $start_date)->format('Y-m-d');
                $endDate = Carbon::createFromFormat('d/m/Y', $end_date)->format('Y-m-d');
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Định dạng ngày không hợp lệ: ' . $e->getMessage()]);
            }

            // Tính số ngày giữa start_date và end_date
            try {
                $days = Carbon::createFromFormat('Y-m-d', $startDate)->diffInDays(Carbon::createFromFormat('Y-m-d', $endDate));
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Lỗi tính ngày: ' . $e->getMessage()]);
            }

            // Tính số đêm: số ngày - 1
            $nights = $days - 1;

            // Định dạng thời gian theo kiểu "X ngày Y đêm"
            $time = "{$days} ngày {$nights} đêm";

            $dataTours = [
                'title' => $name,
                'time' => $time,
                'description' => $description,
                'quantity' => $quantity,
                'priceAdult' => $price_adult,
                'priceChild' => $price_child,
                'destination' => $destination,
                'domain' => $domain,
                'availability' => 0,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'images' => null,
                'itinerary' => null,
            ];

            $createTour = $this->tours->createTours($dataTours);

            if (!$createTour) {
                return response()->json(['success' => false, 'message' => 'Không tạo được tour.']);
            }

            // Nếu có images, insert vào tbl_images
            if ($images) {
                $imageArray = json_decode($images, true);
                if (is_array($imageArray)) {
                    foreach ($imageArray as $filename) {
                        $this->tours->uploadImages([
                            'tourId' => $createTour,
                            'imageURL' => $filename,
                            'description' => ''
                        ]);
                    }
                    // Update tour with images
                    $dataTours['images'] = json_encode($imageArray);
                    $this->tours->updateTour($createTour, ['images' => json_encode($imageArray)]);
                }
            }

            // Lưu tourId mới vào session
            session(['last_added_tour_id' => $createTour]);

            return response()->json([
                'success' => true,
                'message' => 'Tour added successfully!',
                'tourId' => $createTour
            ], 200);

        } catch (\Exception $e) {
            ob_clean();
            \Log::error('addTours error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false, 
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addImagesTours(Request $request)
    {
        try {
            $image = $request->file('image');
            $tourId = $request->tourId;

            // Kiểm tra xem file có hợp lệ không
            if (!$image->isValid()) {
                return response()->json(['success' => false, 'message' => 'Invalid file upload'], 400);
            }

            // Lấy tên gốc của file (không bao gồm đường dẫn)
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);

            // Lấy phần mở rộng của file
            $extension = $image->getClientOriginalExtension();

            // Tạo tên file mới: [original_name]_[timestamp].[extension]
            $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $originalName) . '_' . time() . '.' . $extension;

            // Resize hình ảnh về kích thước 400x350
            $resizedImage = Image::make($image)->resize(400, 350);

            // Di chuyển file vào thư mục đích
            $destinationPath = public_path('admin/assets/images/gallery-tours/');
            $resizedImage->save($destinationPath . $filename); // Lưu ảnh đã resize

            // Tạo dữ liệu để lưu vào cơ sở dữ liệu
            $dataUpload = [
                'tourId' => $tourId,
                'imageURL' => $filename,
                'description' => $originalName
            ];

            // Lưu thông tin vào cơ sở dữ liệu
            $uploadImage = $this->tours->uploadImages($dataUpload);

            // Kiểm tra kết quả lưu trữ
            if ($uploadImage) {
                return response()->json([
                    'success' => true,
                    'message' => 'Image uploaded successfully',
                    'data' => [
                        'filename' => $filename,
                        'tourId' => $tourId
                    ]
                ], 200);
            }

            return response()->json(['success' => false, 'message' => 'Failed to save image data'], 500);
        } catch (\Exception $e) {
            // Xử lý lỗi bất ngờ
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function addTimeline(Request $request)
    {
        $tourId = $request->input('tourId');

        // Nếu tourId được gửi là chuỗi 'null', chuyển về null
        if (is_string($tourId) && strtolower($tourId) === 'null') {
            $tourId = null;
        }

        // Nếu không có tourId, thử lấy tourId mới nhất lưu trong session
        if (empty($tourId)) {
            $tourId = session('last_added_tour_id');
        }

        // Kiểm tra tourId bắt buộc phải có
        if (empty($tourId)) {
            $errorResponse = ['success' => false, 'message' => 'Id tour không hợp lệ. Vui lòng tạo tour trước khi thêm lộ trình.'];
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json($errorResponse, 422);
            }
            return redirect()->back()->with('error', $errorResponse['message']);
        }

        // Chuyển tourId sang số nguyên
        $tourId = (int) $tourId;

        // Tạo một mảng chứa các timeline
        $timelines = [];

        // Kiểm tra nếu timeline được gửi dưới dạng JSON
        if ($request->has('timeline') && is_string($request->timeline)) {
            $timelineData = json_decode($request->timeline, true);
            if (is_array($timelineData)) {
                foreach ($timelineData as $item) {
                    if (isset($item['title']) && isset($item['itinerary'])) {
                        $timelines[] = [
                            'tourId' => $tourId,
                            'title' => $item['title'],
                            'description' => $item['itinerary'],
                        ];
                    }
                }
            }
        } else {
            // Logic cũ: Lặp qua tất cả các keys trong request để tìm các cặp `day-X` và `itinerary-X`
            foreach ($request->all() as $key => $value) {
                if (preg_match('/^day-(\d+)$/', $key, $matches)) {
                    $dayNumber = $matches[1]; // Lấy số ngày (X) từ `day-X`

                    // Tìm `itinerary-X` tương ứng
                    $itineraryKey = "itinerary-{$dayNumber}";
                    if ($request->has($itineraryKey)) {
                        $timelines[] = [
                            'tourId' => $tourId,
                            'title' => $value,
                            'description' => $request->input($itineraryKey),
                        ];
                    }
                }
            }
        }

        foreach ($timelines as $timeline) {
            $this->tours->addTimeLine($timeline);
        }

        $uploadedImageNames = [];
        if ($request->has('images')) {
            $images = json_decode($request->images, true);
            if (is_array($images)) {
                foreach ($images as $image) {
                    $this->tours->uploadImages([
                        'tourId' => $tourId,
                        'imageURL' => $image,
                        'description' => ''
                    ]);
                    $uploadedImageNames[] = $image;
                }
            }
        }

        $itineraryDescriptions = [];
        foreach ($timelines as $timeline) {
            $itineraryDescriptions[] = $timeline['description'];
        }

        $dataUpdate = [
            'availability' => 1,
            'images' => count($uploadedImageNames) > 0 ? json_encode($uploadedImageNames) : null,
            'itinerary' => count($itineraryDescriptions) > 0 ? json_encode($itineraryDescriptions) : null,
        ];

        $updateAvailability = $this->tours->updateTour($tourId, $dataUpdate);
        $successResponse = ['success' => true, 'message' => 'Thêm tour thành công!'];

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json($successResponse, 200);
        }

        toastr()->success($successResponse['message']);
        return redirect()->route('admin.page-add-tours');
    }

    public function getTourEdit(Request $request)
    {
        $tourId = $request->tourId;

        $getTour = $this->tours->getTour($tourId);
        // Lấy ngày bắt đầu của tour và ngày hiện tại
        $startDate = Carbon::parse($getTour->startDate); // Chuyển đổi ngày bắt đầu sang đối tượng Carbon
        $today = Carbon::now(); // Lấy ngày hiện tại

        // Kiểm tra nếu ngày bắt đầu <= hôm nay
        if ($startDate->lessThanOrEqualTo($today)) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể chỉnh sửa vì tour đã hoặc đang diễn ra.',
            ]);
        }


        $getImages = $this->tours->getImages($tourId);
        $getTimeLine = $this->tours->getTimeLine($tourId);
        if ($getTour) {
            return response()->json([
                'success' => true,
                'tour' => $getTour,
                'images' => $getImages,
                'timeline' => $getTimeLine
            ]);
        } else {
            return response()->json([
                'success' => false,
            ]);
        }
    }

    public function uploadTempImagesTours(Request $request)
    {
        ob_clean();
        try {
            $image = $request->file('image');
            $tourId = $request->tourId;

            if (!$image) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy file ảnh'], 400);
            }

            if (!$image->isValid()) {
                return response()->json(['success' => false, 'message' => 'File ảnh không hợp lệ'], 400);
            }

            // Lấy tên gốc của file
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();
            $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $originalName) . '_' . time() . '.' . $extension;

            // Đường dẫn lưu file
            $destinationPath = public_path('admin/assets/images/gallery-tours/');
            
            // Tạo thư mục nếu chưa tồn tại
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Resize ảnh
            try {
                $resizedImage = Image::make($image)->resize(400, 350);
                $fullPath = $destinationPath . $filename;
                $resizedImage->save($fullPath);

                if (!file_exists($fullPath)) {
                    throw new \Exception('File không được lưu sau khi resize');
                }
            } catch (\Exception $imgError) {
                // Nếu resize fail, copy file gốc
                $image->move($destinationPath, $filename);
                $fullPath = $destinationPath . $filename;
            }

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'data' => [
                    'filename' => $filename,
                    'tourId' => $tourId
                ]
            ], 200);

        } catch (\Exception $e) {
            ob_clean();
            \Log::error('uploadTempImagesTours error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json([
                'success' => false, 
                'message' => 'Lỗi upload: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateTour(Request $request)
    {
        $tourId = $request->tourId;
        $name = $request->input('name');
        $destination = $request->input('destination');
        $domain = $request->input('domain');
        $quantity = $request->input('number');
        $price_adult = $request->input('price_adult');
        $price_child = $request->input('price_child');
        $description = $request->input('description');

        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        try {
            $startDate = Carbon::createFromFormat('d/m/Y', $start_date)->format('Y-m-d');
            $endDate = Carbon::createFromFormat('d/m/Y', $end_date)->format('Y-m-d');
        } catch (\Exception $e) {
            $startDate = $start_date;
            $endDate = $end_date;
        }

        $days = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));
        $nights = max(0, $days - 1);
        $time = "{$days} ngày {$nights} đêm";

        $dataTours = [
            'title'       => $name,
            'description' => $description,
            'quantity'    => $quantity,
            'priceAdult'  => $price_adult,
            'priceChild'  => $price_child,
            'destination' => $destination,
            'domain'      => $domain,
            'startDate'   => $startDate,
            'endDate'     => $endDate,
            'time'        => $time,
            'itinerary'   => $request->input('description'),
        ];

        $delete_timeline = $this->tours->deleteData($tourId, 'tbl_timeline');
        $delete_images = $this->tours->deleteData($tourId, 'tbl_images');

        $updateTour = $this->tours->updateTour($tourId, $dataTours);

        // Tạo mảng tạm để lưu tên ảnh
        $images = $request->input('images');  // Mảng các tên ảnh gửi lên từ request

        if ($images && is_array($images)) {
            foreach ($images as $image) {
                $dataUpload = [
                    'tourId' => $tourId,
                    'imageURL' => $image, 
                    'description' => $name  
                ];
                $this->tours->uploadImages($dataUpload);
            }
        }

        $timelines = $request->input('timeline');

        if ($timelines && is_array($timelines)) {
            foreach ($timelines as $timeline) {
                $data = [
                    'tourId' => $tourId,
                    'title' => $timeline['title'],
                    'description' => $timeline['itinerary']
                ];

                $this->tours->addTimeLine($data);  // Gọi phương thức addTimeLine()
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Sửa thành công!',
        ]);

    }

    public function deleteTour(Request $request)
    {
        $tourId = $request->tourId;

        $result = $this->tours->deleteTour($tourId);
        $tours = $this->tours->getAllTours();
        // Kiểm tra kết quả trả về từ Model
        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => view('admin.partials.list-tours', compact('tours'))->render()
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ]);
        }
    }

}
