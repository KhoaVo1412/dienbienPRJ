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
        return $this->belongsToMany(
            User::class,
            'role_user',
            'role_id',
            'user_id'
        );
    }

    public function syncSpatieRoles()
    {
        $roleNames = $this->roless()->pluck('name')->toArray();
        if (!empty($roleNames)) {
            foreach ($roleNames as $name) {
                \Spatie\Permission\Models\Role::firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web'
                ]);
            }
            $this->syncRoles($roleNames);
        }
    }

    /**
     * Tự động đồng bộ hóa với hệ thống Spatie khi thêm/sửa/xóa role
     */
    protected static function booted()
    {
        static::saved(function ($roless) {
            \Spatie\Permission\Models\Role::firstOrCreate([
                'name' => $roless->name,
                'guard_name' => 'web'
            ]);
        });

        static::deleted(function ($roless) {
            $spatieRole = \Spatie\Permission\Models\Role::where('name', $roless->name)->first();
            if ($spatieRole) {
                $spatieRole->delete();
            }
        });
    }
}
