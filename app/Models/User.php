<?php

namespace App\Models;


use App\Models\ModelGarden\Decompose;
use App\Models\ModelGarden\Worker;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use OwenIt\Auditing\Contracts\Auditable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;

// Import Model Roless đã sửa
use App\Models\Roless;


class User extends Authenticatable implements JWTSubject, Auditable

{
    use HasFactory, Notifiable, HasApiTokens, HasRoles;
    use \OwenIt\Auditing\Auditable;

    // Thuộc tính để Model biết nó đang trỏ đến bảng nào (Mặc định là 'users')
    protected $table = 'users';

    // Chỉ giữ lại phương thức auditExclude (cách làm chuẩn)
    public function auditExclude()
    {
        return ['email_verified_at', 'password', 'remember_token', 'reset_password_token', 'reset_password_expired_at'];
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    // Loại bỏ protected $guard_name = 'web'; (Dư thừa)

    protected $fillable = [
        'name',
        'email',
        'password',
        'remember_token',
    ];

    // Loại bỏ protected $auditExclude = [...]; (Dư thừa vì đã có phương thức auditExclude())

    // Phương thức bắt buộc của JWTSubject
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Phương thức bắt buộc của JWTSubject
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // --- CÁC RELATIONSHIP KHÁC ---

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function decomposes()
    {
        return $this->hasMany(Decompose::class);
    }
    public function worker()
    {
        return $this->hasOne(Worker::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =========================================================
    // KHẮC PHỤC LỖI TRUY VẤN ROLESS_USER (Giữ logic cũ)
    // =========================================================

    public function roless()
    {
        // Sử dụng tên bảng Pivot THỰC TẾ và Khóa ngoại THỰC TẾ
        return $this->belongsToMany(
            Roless::class,
            'role_user', // <-- Tên bảng Pivot THỰC TẾ
            'user_id',   // <-- Khóa ngoại của User (Model này)
            'role_id'    // <-- Khóa ngoại của Roless (Model đích)
        );
    }

    public function hasRoless($role)
    {
        // Logic kiểm tra cũ
        return $this->roless()->where('name', $role)->exists();
    }

    // =========================================================
}
