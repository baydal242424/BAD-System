<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::orderBy('payment_date', 'desc')->get();
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $subscriptions = \App\Models\Subscription::with('customer', 'plan')->get();
        return view('payments.create', compact('subscriptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subscription_id' => 'nullable|integer',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string',
            'receipt_no' => 'nullable|string',
        ]);

        // record who created this payment if user is authenticated
        if (Auth::check()) {
            $data['recorded_by'] = Auth::id();
        }

        $payment = Payment::create($data);

        return redirect()->route('payments.index')->with('success', 'Payment recorded');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted');
    }
}
