<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    // 1. Menampilkan Halaman List Subscriptions
    public function index(Request $request)
    {
        $subscriptions = Subscription::with(['customer', 'service'])->latest()->get();
        $customers = Customer::all();
        $services = Service::all();

        // Jika diakses oleh API/Flutter, kembalikan JSON
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $subscriptions
            ], 200);
        }

        // Jika diakses lewat browser, tampilkan Web Blade
        return view('subscription', compact('subscriptions', 'customers', 'services'));
    }

    // 2. Menyimpan Data Subscription Baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'service_id'    => 'required|exists:services,id',
            'start_period'  => 'required|date',
            'end_period'    => 'required|date|after_or_equal:start_period',
            'status'        => 'required|string'
        ]);

        $subscription = Subscription::create($data);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Subscription created successfully',
                'data' => $subscription
            ], 201);
        }

        return redirect('/subscription')->with('success', 'Subscription berhasil ditambahkan!');
    }

    // 3. Mengubah Status via Dropdown Action
    public function updateStatus(Request $request, Subscription $subscription)
    {
        $request->validate([
            'status' => 'required|string|in:Active,Deactivate,Trial,Isolir,Dismantle'
        ]);

        $subscription->update([
            'status' => $request->status
        ]);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'data' => $subscription
            ], 200);
        }

        return redirect('/subscription')->with('success', 'Status subscription berhasil diperbarui!');
    }
}