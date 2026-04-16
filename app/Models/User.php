<?php

namespace App\Models;

use App\Models\Decompose;
use App\Models\Worker;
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
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $guard_name = 'web';

    protected $fillable = [
        'name',
        'email',
        'password',
        'remember_token',
    ];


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

    public function roless()
    {
        return $this->belongsToMany(
            Roless::class,
            'role_user',
            'user_id',
            'role_id'
        );
    }

    public function hasRoless($role)
    {
        return $this->roless()->where('name', $role)->exists();
    }

    /**
     * Synchronizes legacy roless to Spatie roles
     */
    public function syncSpatieRoles()
    {
        $roleNames = $this->roless()->pluck('name')->toArray();
        if (!empty($roleNames)) {
            $this->syncRoles($roleNames);
        }
    }
}
