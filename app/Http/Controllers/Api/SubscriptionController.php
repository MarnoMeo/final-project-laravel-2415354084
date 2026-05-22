<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SubscriptionController extends Controller
{
    /**
     * Menampilkan semua data langganan beserta data Customer & Service (Eager Loading)
     */
    public function index(): JsonResponse
    {
        // Menggunakan with() agar data customer dan service otomatis ikut terbawa dalam JSON
        $subscriptions = Subscription::with(['customer', 'service'])->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Subscriptions retrieved successfully',
            'data' => $subscriptions
        ], 200);
    }

    /**
     * Membuat transaksi langganan baru (POST)
     */
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'customer_id' => 'required|exists:customers,id', // Harus ada di tabel customers
            'service_id'  => 'required|exists:services,id',  // Harus ada di tabel services
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after:start_date', // Tanggal selesai harus setelah tanggal mulai
        ]);

        // LOGIKA OTOMATIS: Ambil harga dari tabel services berdasarkan service_id yang dipilih
        $service = Service::findOrFail($request->service_id);
        $validatedData['total_price'] = $service->price;
        $validatedData['status'] = 'active';

        $subscription = Subscription::create($validatedData);

        // Muat relasinya agar output JSON lengkap
        $subscription->load(['customer', 'service']);

        return response()->json([
            'success' => true,
            'message' => 'Subscription created successfully',
            'data' => $subscription
        ], 201);
    }

    /**
     * Menampilkan detail satu transaksi langganan
     */
    public function show(Subscription $subscription): JsonResponse
    {
        $subscription->load(['customer', 'service']);

        return response()->json([
            'success' => true,
            'message' => 'Subscription detail retrieved',
            'data' => $subscription
        ], 200);
    }

    /**
     * Memperbarui status langganan (Misal: cancelled atau expired)
     */
    public function update(Request $request, Subscription $subscription): JsonResponse
    {
        $validatedData = $request->validate([
            'status' => 'required|in:active,expired,cancelled',
        ]);

        $subscription->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Subscription status updated successfully',
            'data' => $subscription
        ], 200);
    }

    /**
     * Menghapus riwayat transaksi langganan
     */
    public function destroy(Subscription $subscription): JsonResponse
    {
        $subscription->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subscription deleted successfully'
        ], 200);
    }
}