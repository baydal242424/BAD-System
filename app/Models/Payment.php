<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $primaryKey = 'payment_id';
    protected $fillable = ['subscription_id', 'recorded_by', 'amount', 'payment_date', 'payment_method', 'receipt_no'];
    public function recordedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'recorded_by', 'id');
    }
}
