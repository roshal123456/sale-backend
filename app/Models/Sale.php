<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
      protected $fillable = [
        'invoice_number',
        'invoice_date',
        'customer_id',
        'sub_total',
        'discount',
        'tax_amount',
        'grand_total',
        'paid_amount',
        'due_amount',
        'payment_status',
        'status',
        'remarks'
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}



}
