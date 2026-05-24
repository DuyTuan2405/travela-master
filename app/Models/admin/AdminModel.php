<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AdminModel extends Model
{
    use HasFactory;

    protected $table = 'tbl_admin';
    protected $primaryKey = 'adminId';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'userName',
        'fullName',
        'passWord',
        'email',
        'address',
        'createdDate'
    ];

    protected $casts = [
        'createdDate' => 'datetime',
    ];

    public function getAdmin(){
        return DB::table($this->table)->first();
    }

    public function updateAdmin($data){
        return DB::table($this->table)
        ->where('userName', 'admin')
        ->update($data);
    }
}
