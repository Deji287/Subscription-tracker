<?php

namespace App\Http\Controllers\API;

use App\Models\Subscription;
use App\Http\Controllers\API\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class SubscriptionController extends BaseController
{

    public function index(Request $request)

    {
        $user = JWTAuth::user();

        if ($user->hasRole('admin')) {
            $subscriptions = Subscription::all();
        } else {
            $subscriptions = $user->subscriptions;
        }

        return response()->json($subscriptions);
    }

    public function store(Request $request)
    {

        $this->authorize('create', Subscription::class);
        $validator = Validator::make($request->all(), [
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cost' => 'required|numeric|min:0',
            'currency' => 'string|size:3',
            'billing_cycle' => 'required|in:monthly,yearly,weekly,daily',
            'start_date' => 'required|date',
            'next_billing_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();
        $validated['user_id'] = JWTAuth::id();
        $subscription = Subscription::create($validated);



        return response()->json($subscription, 201);
    }

    public function show(Subscription $subscription)
    {
        $this->authorize('view', $subscription);

        return response()->json($subscription->load('category'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $this->authorize('update', $subscription);

        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'cost' => 'numeric|min:0',
            'currency' => 'string|size:3',
            'billing_cycle' => 'in:monthly,yearly,weekly,daily',
            'start_date' => 'date',
            'next_billing_date' => 'date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        $subscription->update($validated);

        return response()->json($subscription);
    }

    public function destroy(Subscription $subscription)
    {
        $this->authorize('delete', $subscription);

        $subscription->delete();

        return response()->json(null, 204);
    }

    public function upcomingRenewals()
    {
        $user = JWTAuth::user();
        $query = Subscription::where('next_billing_date', '>=', now())
            ->where('next_billing_date', '<=', now()->addDays(7))
            ->where('is_active', true);

        if (!$user->can('view any subscription')) {
            $query->where('user_id', $user->id);
        }

        return response()->json($query->with('category')->get());
    }

    public function monthlySpending()
    {
        $user = JWTAuth::user();
        $subscriptions = Subscription::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();

        $total = $subscriptions->sum(function ($sub) {
            // Convert yearly/weekly/daily to monthly equivalent
            return match ($sub->billing_cycle) {
                'monthly' => $sub->cost,
                'yearly'  => $sub->cost / 12,
                'weekly'  => $sub->cost * 4.33,
                'daily'   => $sub->cost * 30,
                default   => $sub->cost,
            };
        });

        return response()->json(['total_monthly_cost' => round($total, 2), 'currency' => 'USD']);
    }
}
