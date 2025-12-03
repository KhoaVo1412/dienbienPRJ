<?php

namespace App\Models\ModelGarden;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppMap extends Model
{
    use HasFactory;
    protected $table = "appmaps";

    protected $fillable = [
        'id',
        'appMap',
        'updated_at',
    ];
}
