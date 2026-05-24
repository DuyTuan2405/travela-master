<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BookingModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_booking';
    protected $primaryKey = 'bookingId';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'tourId',
        'userId',
        'bookingDate',
        'numAdults',
        'numChildren',
        'totalPrice',
        'bookingStatus',
        'specialRequestes'
    ];

    protected $casts = [
        'bookingDate' => 'date',
        'totalPrice' => 'double',
    ];

    public function tour()
    {
        return $this->belongsTo(ToursModel::class, 'tourId', 'tourId');
    }

    public function user()
    {
        return $this->belongsTo(UserModel::class, 'userId', 'userId');
    }

    public function checkout()
    {
        return $this->hasOne(CheckoutModel::class, 'bookingId', 'bookingId');
    }

    public function getBooking(){

        $list_booking = DB::table($this->table)
        ->join('tbl_tours', 'tbl_tours.tourId', '=', 'tbl_booking.tourId')
        ->join('tbl_checkout', 'tbl_booking.bookingId', '=', 'tbl_checkout.bookingId')
        ->orderByDesc('bookingDate')
        ->get();

        return $list_booking;
    }

    public function updateBooking($bookingId, $data){
        return DB::table($this->table)
        ->where('bookingId',$bookingId)
        ->update($data);
    }

    public function getInvoiceBooking($bookingId){

        $invoice = DB::table($this->table)
            ->join('tbl_tours', 'tbl_tours.tourId', '=', 'tbl_booking.tourId')
            ->join('tbl_checkout', 'tbl_booking.bookingId', '=', 'tbl_checkout.bookingId')
            ->join('tbl_users', 'tbl_users.userId', '=', 'tbl_booking.userId')
            ->where('tbl_booking.bookingId', $bookingId)
            ->select(
                'tbl_booking.*',
                'tbl_tours.title',
                'tbl_tours.destination',
                'tbl_tours.time',
                'tbl_tours.startDate',
                'tbl_tours.priceAdult',
                'tbl_tours.priceChild',
                'tbl_checkout.checkoutId',
                'tbl_checkout.paymentMethod',
                'tbl_checkout.amount',
                'tbl_checkout.paymentStatus',
                'tbl_checkout.transactionId',
                'tbl_checkout.paymentDate',
                'tbl_users.fullName',
                'tbl_users.address',
                'tbl_users.phoneNumber',
                'tbl_users.email'
            )
            ->first();

        return $invoice;
    }

    public function updateCheckout($bookingId, $data){
        return DB::table('tbl_checkout')
        ->where('bookingId',$bookingId)
        ->update($data);
    }
}
