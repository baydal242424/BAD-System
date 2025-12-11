<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingHistory extends Model
{
    use HasFactory;

    protected $primaryKey = 'billing_id';
    protected $fillable = ['billing_date','amount_due','amount_paid','status','due_date','subscription_id'];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscription_id','subscription_id');
    }
}
<?php
// BillingHistory model removed — placeholder only.

namespace App\Models;

class BillingHistory
{
    // placeholder
}
