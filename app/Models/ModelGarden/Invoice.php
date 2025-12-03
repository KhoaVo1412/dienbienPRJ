<?php

namespace App\Models\ModelGarden;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'desc',
        'supplier',
        'status',
        'date',
        'createdbyy',
    ];

    public function invoice_products()
    {
        return $this->hasMany(InvoiceProduct::class, 'invoiceID');
    }
    public function pickings()
    {
        return $this->hasMany(Picking::class);
    }
}
