<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RenewalNotification extends Model
{
    use HasFactory;

    protected $primaryKey = 'notification_id';
    protected $fillable = ['subscription_id','notification_date','status','sent_by'];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscription_id','subscription_id');
    }
}
<?php
// RenewalNotification model removed — placeholder to keep repository consistent.

namespace App\Models;

class RenewalNotification
{
    // placeholder
}
