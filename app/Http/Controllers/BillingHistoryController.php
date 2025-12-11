<?php

namespace App\Http\Controllers;

use App\Models\BillingHistory;
use App\Models\Subscription;
use Illuminate\Http\Request;

class BillingHistoryController extends Controller
{
    public function index()
    {
        $histories = BillingHistory::with('subscription')->get();
        return view('billing_histories.index', compact('histories'));
    }

    public function create()
    {
        $subscriptions = Subscription::all();
        return view('billing_histories.create', compact('subscriptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subscription_id' => 'required|exists:subscriptions,subscription_id',
            'billing_date' => 'nullable|date',
            'amount_due' => 'nullable|numeric',
        ]);
        BillingHistory::create($data);
        return redirect()->route('billing_histories.index');
    }

    public function destroy(BillingHistory $billing_history)
    {
        $billing_history->delete();
        return redirect()->route('billing_histories.index');
    }
}
