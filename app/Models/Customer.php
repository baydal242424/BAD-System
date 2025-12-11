<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $primaryKey = 'customer_id';
    protected $fillable = ['first_name','last_name','email','contact_no','address'];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'customer_id', 'customer_id');
    }
}

