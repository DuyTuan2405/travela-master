<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class UserModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_users';
    protected $primaryKey = 'userId';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'userName',
        'passWord',
        'email',
        'phoneNumber',
        'address',
        'ipAdress',
        'isActive',
        'status',
        'createdDate',
        'updatedDate'
    ];

    protected $casts = [
        'createdDate' => 'date',
        'updatedDate' => 'date',
        'isActive' => 'string',
        'status' => 'string',
    ];

    public function bookings()
    {
        return $this->hasMany(BookingModel::class, 'userId', 'userId');
    }

    public function reviews()
    {
        return $this->hasMany(ReviewsModel::class, 'userId', 'userId');
    }

    public function history()
    {
        return $this->hasMany(HistoryModel::class, 'userId', 'userId');
    }

    public function getAllUsers()
    {
        return DB::table($this->table)->get();
    }

    public function updateActive($id)
    {
        return DB::table($this->table)
            ->where('userId', $id) 
            ->update(['isActive' => 'y']); 
    }

    public function changeStatus($id, $data){
        return DB::table($this->table)
            ->where('userId', $id) 
            ->update($data); 
    }


}
