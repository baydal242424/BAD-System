<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $primaryKey = 'subscription_id';
    protected $fillable = ['customer_id','plan_id','start_date','end_date','status'];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id', 'plan_id');
    }

    public function billingHistories()
    {
        return $this->hasMany(BillingHistory::class, 'subscription_id', 'subscription_id');
    }

    public function renewalNotifications()
    {
        return $this->hasMany(RenewalNotification::class, 'subscription_id', 'subscription_id');
    }
}

