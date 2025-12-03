<?php

namespace App\Models\ModelGarden;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerType extends Model
{
    use HasFactory;
    protected $table = 'customer_types';

    protected $fillable = ['id', 'name'];
}
