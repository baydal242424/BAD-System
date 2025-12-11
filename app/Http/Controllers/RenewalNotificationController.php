<?php

namespace App\Http\Controllers;

use App\Models\RenewalNotification;
use App\Models\Subscription;
use Illuminate\Http\Request;

class RenewalNotificationController extends Controller
{
    public function index()
    {
        $notes = RenewalNotification::with('subscription')->get();
        return view('renewal_notifications.index', compact('notes'));
    }

    public function create()
    {
        $subscriptions = Subscription::all();
        return view('renewal_notifications.create', compact('subscriptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,subscription_id',
            'notification_date' => 'nullable|date'
        ]);
        RenewalNotification::create($data);
        return redirect()->route('renewal_notifications.index');
    }

    public function destroy(RenewalNotification $renewal_notification)
    {
        $renewal_notification->delete();
        return redirect()->route('renewal_notifications.index');
    }
}
