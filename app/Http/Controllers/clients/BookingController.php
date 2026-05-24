<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use App\Models\clients\Booking;
use App\Models\clients\Checkout;
use App\Models\clients\Tours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class BookingController extends Controller
{
    private $tour;
    private $booking;
    private $checkout;

    public function __construct()
    {
        parent::__construct(); // Gọi constructor của Controller để khởi tạo $user
        $this->tour = new Tours();
        $this->booking = new Booking();
        $this->checkout = new Checkout();
    }

    public function index($id)
    {

        $title = 'Đặt Tour';
        $tour = $this->tour->getTourDetail($id);
        $transIdMomo = null; // Initialize the variable
        return view('clients.booking', compact('title', 'tour', 'transIdMomo'));
    }

    public function createBooking(Request $req)
    {
        // dd($req);
        $address = $req->input('address');
        $email = $req->input('email');
        $fullName = $req->input('fullName');
        $numAdults = $req->input('numAdults');
        $numChildren = $req->input('numChildren');
        $paymentMethod = $req->input('payment_hidden');
        $tel = $req->input('tel');
        $totalPrice = $req->input('totalPrice');
        $tourId = $req->input('tourId');
        $userId = $this->getUserId();
        /**
         * Xử lý booking và checkout
         */
        $bookingStatus = ($paymentMethod === 'paypal-payment' || $paymentMethod === 'momo-payment') ? 'b' : 'confirmed';
        $paymentStatus = ($paymentMethod === 'paypal-payment' || $paymentMethod === 'momo-payment') ? 'n' : 'y';

        $dataBooking = [
            'tourId' => $tourId,
            'userId' => $userId,
            'bookingDate' => now()->toDateString(),
            'address' => $address,
            'fullName' => $fullName,
            'email' => $email,
            'numAdults' => $numAdults,
            'numChildren' => $numChildren,
            'phoneNumber' => $tel,
            'totalPrice' => $totalPrice,
            'bookingStatus' => $bookingStatus
        ];

        $bookingId = $this->booking->createBooking($dataBooking);

        $dataCheckout = [
            'bookingId' => $bookingId,
            'paymentMethod' => $paymentMethod,
            'amount' => $totalPrice,
            'paymentStatus' => $paymentStatus,
        ];

        if ($paymentMethod === 'paypal-payment') {
            $dataCheckout['transactionId'] = $req->transactionIdPaypal;
        } elseif ($paymentMethod === 'momo-payment') {
            \Log::info('createBooking - Saving to session - bookingId: ' . $bookingId);
            session()->put('bookingId', $bookingId);
            $dataCheckout['transactionId'] = $req->transactionIdMomo;
        }
        $checkoutId = $this->checkout->createCheckout($dataCheckout);

        if ($paymentMethod === 'momo-payment') {
            \Log::info('createBooking - Saving to session - checkoutId: ' . $checkoutId);
            session()->put('checkoutId', $checkoutId);
        }

        if (empty($bookingId) && !$checkoutId) {
            toastr()->error('Có vấn đề khi đặt tour!');
            return redirect()->back(); // Quay lại trang hiện tại nếu có lỗi
        }

        /**
         * Update quantity mới cho tour đó, trừ số lượng
         */
        $tour = $this->tour->getTourDetail($tourId);
        $dataUpdate = [
            'quantity' => $tour->quantity - ($numAdults + $numChildren)
        ];

        $updateQuantity = $this->tour->updateTours($tourId, $dataUpdate);

        /******************************* */

        toastr()->success('Đặt tour thành công!');
        return redirect()->route('tour-booked', [
            'bookingId' => $bookingId,
            'checkoutId' => $checkoutId,
        ]);

    }

    public function createMomoPayment(Request $request)
    {
        try {
            // Create booking and checkout FIRST before creating Momo payment
            $tourId = $request->tourId;
            $amount = intval(preg_replace('/\D/', '', $request->amount));

            // Demo MoMo limit: ví dụ giới hạn 10 triệu
            $maxMoMoAmount = 10000000;
            if ($amount <= 0 || $amount > $maxMoMoAmount) {
                return response()->json(['error' => "Số tiền không hợp lệ hoặc vượt quá giới hạn $maxMoMoAmount VND (demo MoMo)."], 400);
            }

            \Log::info('createMomoPayment - Received - tourId: ' . $tourId . ', amount: ' . $amount);
            
            // Get user ID
            $userId = $this->getUserId();
            
            // Get booking data from session or request (was saved in localStorage by JS)
            $bookingData = [
                'tourId' => $tourId,
                'userId' => $userId,
                'bookingDate' => now()->toDateString(),
                'address' => $request->input('address', ''),
                'fullName' => $request->input('fullName', ''),
                'email' => $request->input('email', ''),
                'numAdults' => $request->input('numAdults', 1),
                'numChildren' => $request->input('numChildren', 0),
                'phoneNumber' => $request->input('tel', ''),
                'totalPrice' => $amount,
                'bookingStatus' => 'b'
            ];
            
            // Create booking
            $bookingId = $this->booking->createBooking($bookingData);
            \Log::info('createMomoPayment - Booking created - bookingId: ' . $bookingId);
            
            // Create checkout
            $checkoutData = [
                'bookingId' => $bookingId,
                'paymentMethod' => 'momo-payment',
                'amount' => $amount,
                'paymentStatus' => 'n',
            ];
            $checkoutId = $this->checkout->createCheckout($checkoutData);
            \Log::info('createMomoPayment - Checkout created - checkoutId: ' . $checkoutId);
            
            // Save to session for callback processing
            session()->put('tourId', $tourId);
            session()->put('bookingId', $bookingId);
            session()->put('checkoutId', $checkoutId);
            
            \Log::info('createMomoPayment - Saved to session - bookingId: ' . $bookingId . ', checkoutId: ' . $checkoutId);
            
            // Update tour quantity
            $tour = $this->tour->getTourDetail($tourId);
            $numAdults = $request->input('numAdults', 1);
            $numChildren = $request->input('numChildren', 0);
            $dataUpdate = [
                'quantity' => $tour->quantity - ($numAdults + $numChildren)
            ];
            $this->tour->updateTours($tourId, $dataUpdate);
            \Log::info('createMomoPayment - Updated tour quantity');
            
            // Now create Momo payment
            $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
            $partnerCode = "MOMOBKUN20180529";
            $accessKey = "klm05TvNBzhg7h7j";
            $secretKey = "at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa";
    
            $orderInfo = "Thanh toán đơn hàng";
            $requestId = time();
            $orderId = time();
            $extraData = "";
            $redirectUrl = route('handlePaymentMomoCallback', [
                'bookingId' => $bookingId,
                'checkoutId' => $checkoutId,
                'tourId' => $tourId
            ]);
            $ipnUrl = route('handlePaymentMomoCallback', [
                'bookingId' => $bookingId,
                'checkoutId' => $checkoutId,
                'tourId' => $tourId
            ]);
            $requestType = 'payWithATM';
    
            // Tạo rawHash và chữ ký theo cách thủ công
            $rawHash = "accessKey=" . $accessKey . 
                       "&amount=" . $amount . 
                       "&extraData=" . $extraData . 
                       "&ipnUrl=" . $ipnUrl . 
                       "&orderId=" . $orderId . 
                       "&orderInfo=" . $orderInfo . 
                       "&partnerCode=" . $partnerCode . 
                       "&redirectUrl=" . $redirectUrl . 
                       "&requestId=" . $requestId . 
                       "&requestType=" . $requestType;
    
            // Tạo chữ ký
            $signature = hash_hmac("sha256", $rawHash, $secretKey);
    
            // Dữ liệu gửi đến MoMo
            $data = [
                'partnerCode' => $partnerCode,
                'partnerName' => "Test", // Tên đối tác
                'storeId' => "MomoTestStore", // ID cửa hàng
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $orderId,
                'orderInfo' => $orderInfo,
                'redirectUrl' => $redirectUrl,
                'ipnUrl' => $ipnUrl,
                'lang' => 'vi',
                'extraData' => $extraData,
                'requestType' => $requestType,
                'signature' => $signature
            ];
    
            // Gửi yêu cầu POST đến MoMo để tạo yêu cầu thanh toán
            $response = Http::post($endpoint, $data);
    
            if ($response->successful()) {
                $body = $response->json();
                if (isset($body['payUrl'])) {
                    return response()->json(['payUrl' => $body['payUrl']]);
                } else {
                    // Nếu không có payUrl, rollback booking và checkout
                    DB::table('tbl_checkout')->where('checkoutId', $checkoutId)->delete();
                    DB::table('tbl_booking')->where('bookingId', $bookingId)->update(['bookingStatus' => 'c']);
                    // trả lại số lượng tour
                    $tour = $this->tour->getTourDetail($tourId);
                    if ($tour) {
                        DB::table('tbl_tours')->where('tourId', $tourId)->update(['quantity' => $tour->quantity + ($request->input('numAdults', 1) + $request->input('numChildren', 0))]);
                    }
                    return response()->json(['error' => 'Invalid response from MoMo', 'details' => $body], 400);
                }
            } else {
                // Nếu kết nối lỗi, rollback booking/checkout
                DB::table('tbl_checkout')->where('checkoutId', $checkoutId)->delete();
                DB::table('tbl_booking')->where('bookingId', $bookingId)->update(['bookingStatus' => 'c']);
                $tour = $this->tour->getTourDetail($tourId);
                if ($tour) {
                    DB::table('tbl_tours')->where('tourId', $tourId)->update(['quantity' => $tour->quantity + ($request->input('numAdults', 1) + $request->input('numChildren', 0))]);
                }
                return response()->json(['error' => 'Lỗi kết nối với MoMo', 'details' => $response->body()], 500);
            }
        } catch (\Exception $e) {
            // Rollback booking + checkout
            if (!empty($checkoutId)) {
                DB::table('tbl_checkout')->where('checkoutId', $checkoutId)->delete();
            }
            if (!empty($bookingId)) {
                DB::table('tbl_booking')->where('bookingId', $bookingId)->update(['bookingStatus' => 'c']);
            }
            // Trả về chi tiết ngoại lệ trong response
            return response()->json(['error' => 'Đã xảy ra lỗi', 'message' => $e->getMessage(), 'trace' => $e->getTraceAsString()], 500);
        }
    }
    

    public function handlePaymentMomoCallback(Request $request)
    {
        $resultCode = $request->input('resultCode');
        $transIdMomo = $request->query('transId');

        // Get tourId from request params first, then session
        $tourId = $request->input('tourId', session()->get('tourId'));
        $tour = $tourId ? $this->tour->getTourDetail($tourId) : null;

        // Handle the payment response
        if ($resultCode == '0') {
            // Fallback: bookingId/checkoutId được gửi qua query param từ redirectUrl
            $bookingId = $request->input('bookingId', session()->get('bookingId'));
            $checkoutId = $request->input('checkoutId', session()->get('checkoutId'));

            // Nếu không có, dùng transId để tìm
            if (!$checkoutId && $transIdMomo) {
                $checkoutRow = DB::table('tbl_checkout')->where('transactionId', $transIdMomo)->first();
                if ($checkoutRow) {
                    $checkoutId = $checkoutRow->checkoutId;
                    $bookingId = $checkoutRow->bookingId;
                }
            }

            if ($bookingId && $checkoutId) {
                session()->put('bookingId', $bookingId);
                session()->put('checkoutId', $checkoutId);
            }

            \Log::info('Momo callback success - Retrieved from session - bookingId: ' . ($bookingId ?? 'null') . ', checkoutId: ' . ($checkoutId ?? 'null'));

            session()->forget(['bookingId', 'checkoutId', 'tourId']);

            // Store transaction ID only, don't update payment status
            // Admin will confirm the payment and update status from admin panel
            if ($checkoutId && $transIdMomo) {
                DB::table('tbl_checkout')
                    ->where('checkoutId', $checkoutId)
                    ->update(['transactionId' => $transIdMomo]);
            }

            return redirect()->route('tour-booked', [
                'bookingId' => $bookingId,
                'checkoutId' => $checkoutId,
            ]);
        } else {
            // Payment failed or pending, clear session but keep tour for error display
            session()->forget(['bookingId', 'checkoutId', 'tourId']);

            // Payment failed, handle the error accordingly
            $title = 'Thanh toán thất bại';
            $transIdMomo = null; // Initialize for the view
            return view('clients.booking', compact('title', 'tour', 'transIdMomo'));
        }
    }
    public function checkBooking(Request $req){
        $tourId = $req->tourId;
        $userId = $this->getUserId();
        $check = $this->booking->checkBooking($tourId,$userId);
        if (!$check) {
            return response()->json(['success' => false]);
        }
        return response()->json(['success' => true]);
    }

}
