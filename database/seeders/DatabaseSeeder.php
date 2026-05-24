<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tbl_admin')->insert([
            'userName' => 'admin',
            'fullName' => 'Administrator',
            'passWord' => Hash::make('admin123'),
            'email' => 'admin@HowTour.local',
            'address' => 'Vietnam',
            'createdDate' => now(),
        ]);

        DB::table('tbl_users')->insert([
            [
                'userName' => 'nguyenvanA',
                'fullName' => 'Nguyen Van A',
                'passWord' => Hash::make('password'),
                'email' => 'a@HowTour.local',
                'phoneNumber' => '0123456789',
                'address' => 'Hanoi',
                'ipAdress' => '127.0.0.1',
                'avatar' => 'unnamed.png',
                'isActive' => 'y',
                'status' => 'd',
                'createdDate' => now()->subDays(30)->toDateString(),
                'updatedDate' => now()->toDateString(),
            ],
            [
                'userName' => 'tranthiB',
                'fullName' => 'Tran Thi B',
                'passWord' => Hash::make('password'),
                'email' => 'b@HowTour.local',
                'phoneNumber' => '0987654321',
                'address' => 'HCMC',
                'ipAdress' => '127.0.0.1',
                'avatar' => 'unnamed.png',
                'isActive' => 'n',
                'status' => null,
                'createdDate' => now()->subDays(15)->toDateString(),
                'updatedDate' => now()->subDays(1)->toDateString(),
            ],
        ]);

        DB::table('tbl_tours')->insert([
            [
                'title' => 'Tour Miền Bắc 3 ngày',
                'description' => 'Khám phá Hà Nội và Hạ Long',
                'images' => 'cau-the-huc_1735834628.jpg',
                'quantity' => 20,
                'priceAdult' => 1500000,
                'priceChild' => 900000,
                'destination' => 'Hà Nội',
                'time' => '3 ngày',
                'domain' => 'b',
                'availability' => true,
                'itinerary' => 'Ngày 1: Hà Nội, Ngày 2: Hạ Long, Ngày 3: Trở về',
                'startDate' => now()->addDays(7)->toDateString(),
                'endDate' => now()->addDays(10)->toDateString(),
                'reviews' => null,
            ],
            [
                'title' => 'Tour Miền Nam 5 ngày',
                'description' => 'Tham quan Sài Gòn và Phan Thiết',
                'images' => 'ho-hoan-kiem_1732896697.jpg',
                'quantity' => 30,
                'priceAdult' => 3200000,
                'priceChild' => 2000000,
                'destination' => 'Sài Gòn',
                'time' => '5 ngày',
                'domain' => 'n',
                'availability' => true,
                'itinerary' => 'Sài Gòn - Phan Thiết - Mũi Né',
                'startDate' => now()->addDays(14)->toDateString(),
                'endDate' => now()->addDays(19)->toDateString(),
                'reviews' => null,
            ],
            [
                'title' => 'Tour Miền Trung 4 ngày',
                'description' => 'Khám phá Đà Nẵng và Hội An',
                'images' => 'cau-rong-da-nang_1732897880.png',
                'quantity' => 25,
                'priceAdult' => 2500000,
                'priceChild' => 1500000,
                'destination' => 'Đà Nẵng',
                'time' => '4 ngày',
                'domain' => 't',
                'availability' => true,
                'itinerary' => 'Đà Nẵng - Hội An - Bà Nà Hills',
                'startDate' => now()->addDays(21)->toDateString(),
                'endDate' => now()->addDays(25)->toDateString(),
                'reviews' => null,
            ],
        ]);

        DB::table('tbl_booking')->insert([
            'tourId' => 1,
            'userId' => 1,
            'bookingDate' => now()->toDateString(),
            'numAdults' => 2,
            'numChildren' => 1,
            'totalPrice' => 1500000 * 2 + 900000 * 1,
            'bookingStatus' => 'confirmed',
            'specialRequestes' => 'Không ăn cay',
        ]);

        DB::table('tbl_checkout')->insert([
            'bookingId' => 1,
            'paymentMethod' => 'credit_card',
            'paymentDate' => now(),
            'amount' => 3900000,
            'paymentStatus' => 'paid',
            'transactionId' => 'TXN1234567890',
        ]);

        DB::table('tbl_reviews')->insert([
            'tourId' => 1,
            'userId' => 1,
            'rating' => 4.5,
            'comment' => 'Tour rất tốt!',
            'timestamp' => now(),
        ]);

        DB::table('tbl_history')->insert([
            'userId' => 1,
            'tourId' => 1,
            'actionType' => 'booked',
            'timestamp' => now()->timestamp,
        ]);

        DB::table('tbl_images')->insert([
            [
                'tourId' => 1,
                'imageURL' => 'cau-the-huc_1735834628.jpg',
                'description' => 'Cầu Thê Húc',
                'uploadDate' => now(),
            ],
            [
                'tourId' => 1,
                'imageURL' => 'cau-rong-da-nang_1732897880.png',
                'description' => 'Cầu Rồng Đà Nẵng',
                'uploadDate' => now(),
            ],
            [
                'tourId' => 2,
                'imageURL' => 'ho-hoan-kiem_1732896697.jpg',
                'description' => 'Hồ Hoàn Kiếm',
                'uploadDate' => now(),
            ],
            [
                'tourId' => 2,
                'imageURL' => 'ba-na-hill-da-nang-1_1732896298.png',
                'description' => 'Bà Nà Hills',
                'uploadDate' => now(),
            ],
            [
                'tourId' => 3,
                'imageURL' => 'cau-rong-da-nang_1732897880.png',
                'description' => 'Cầu Rồng Đà Nẵng',
                'uploadDate' => now(),
            ],
            [
                'tourId' => 3,
                'imageURL' => 'ba-na-hill-da-nang-1_1732896298.png',
                'description' => 'Bà Nà Hills',
                'uploadDate' => now(),
            ],
        ]);

        DB::table('tbl_timeline')->insert([
            [
                'tourId' => 1,
                'title' => 'Ngày 1: Hà Nội',
                'description' => 'Tham quan Văn Miếu, Hoàn Kiếm, ăn tối phố cổ',
                'createdDate' => now(),
            ],
            [
                'tourId' => 1,
                'title' => 'Ngày 2: Hạ Long',
                'description' => 'Du thuyền trên Vịnh, khám phá hang động',
                'createdDate' => now(),
            ],
            [
                'tourId' => 2,
                'title' => 'Ngày 1: Sài Gòn',
                'description' => 'Tham quan Nhà Thờ Đức Bà, Bưu Điện trung tâm',
                'createdDate' => now(),
            ],
            [
                'tourId' => 2,
                'title' => 'Ngày 2: Phan Thiết',
                'description' => 'Tắm biển Mũi Né, ăn hải sản',
                'createdDate' => now(),
            ],
            [
                'tourId' => 3,
                'title' => 'Ngày 1: Đà Nẵng',
                'description' => 'Tham quan Cầu Rồng, Sơn Trà',
                'createdDate' => now(),
            ],
            [
                'tourId' => 3,
                'title' => 'Ngày 2: Hội An',
                'description' => 'Phố cổ Hội An, làng gốm',
                'createdDate' => now(),
            ],
        ]);

        DB::table('tbl_invoice')->insert([
            'bookingId' => 1,
            'amount' => 3900000,
            'dateIssued' => now()->toDateString(),
            'details' => 'Thanh toán tour Miền Bắc 3 ngày',
        ]);

        DB::table('tbl_promotion')->insert([
            'description' => 'Giảm 10% mùa hè',
            'discount' => 10.0,
            'startdate' => now()->toDateString(),
            'endDate' => now()->addMonths(1)->toDateString(),
            'quantitty' => 100,
        ]);
    }
}
