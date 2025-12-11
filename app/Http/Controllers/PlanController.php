<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::all();
        return view('plans.index', compact('plans'));
    }

    public function create()
    {
        return view('plans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plan_name' => 'required|string',
            'price' => 'nullable|numeric'
        ]);
        Plan::create($data);
        return redirect()->route('plans.index')->with('success', 'Plan created.');
    }

    public function edit(Plan $plan)
    {
        return view('plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'plan_name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'billing_cycle' => 'required|string',
        ]);
        $plan->update($data);
        return redirect()->route('plans.index')->with('success', 'Plan updated');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('plans.index');
    }
}
 
