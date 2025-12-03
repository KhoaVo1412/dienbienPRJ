<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roless extends Model
{
    use HasFactory;
    protected $table = 'roless';
    public function users()
    {
        // Khắc phục lỗi bằng cách chỉ định rõ các tham số:
        return $this->belongsToMany(
            User::class,
            'role_user', // <-- Tên bảng Pivot THỰC TẾ (từ ảnh)
            'role_id',   // <-- Khóa ngoại của Roless (trường trong bảng Pivot)
            'user_id'    // <-- Khóa ngoại của User (trường trong bảng Pivot)
        );
    }
}
