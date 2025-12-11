<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Customer;
use App\Models\Plan;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with(['customer','plan'])->get();
        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $customers = Customer::all();
        $plans = Plan::all();
        return view('subscriptions.create', compact('customers','plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string',
            'plan_id' => 'required|exists:plans,plan_id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'nullable|string',
        ]);

        // Find customer by first name, last name, or full name
        $customer = Customer::where('first_name', 'like', '%' . $validated['customer_name'] . '%')
            ->orWhere('last_name', 'like', '%' . $validated['customer_name'] . '%')
            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $validated['customer_name'] . '%'])
            ->first();

        if (!$customer) {
            return redirect()->back()->withInput()->withErrors(['customer_name' => 'Customer not found. Try entering a full name like "John Doe".']);
        }

        try {
            Subscription::create([
                'customer_id' => $customer->customer_id,
                'plan_id' => $validated['plan_id'],
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'status' => $validated['status'] ?? 'active',
            ]);

            return redirect()->route('subscriptions.index')->with('success', 'Subscription created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Failed to create subscription: ' . $e->getMessage()]);
        }
    }

    public function edit(Subscription $subscription)
    {
        $customers = Customer::all();
        $plans = Plan::all();
        return view('subscriptions.edit', compact('subscription','customers','plans'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,customer_id',
            'plan_id' => 'required|exists:plans,plan_id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'required|string',
        ]);
        $subscription->update($data);
        return redirect()->route('subscriptions.index')->with('success', 'Subscription updated');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return redirect()->route('subscriptions.index');
    }
}
 
