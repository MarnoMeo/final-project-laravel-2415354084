<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    /**
     * Menampilkan semua data customer (Bisa difilter status)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Customer::query();

        // Fitur Filter: jika ada parameter ?status=active atau ?status=inactive
        if ($request->has('status')) {
            $status = $request->query('status') === 'active';
            $query->where('status', $status);
        }

        $customers = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Customers retrieved successfully',
            'data' => $customers
        ], 200);
    }

    /**
     * Menambahkan customer baru (POST)
     */
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'phone_number' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
        ]);

        $customer = Customer::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Customer created successfully',
            'data' => $customer
        ], 201);
    }

    /**
     * Menampilkan detail satu customer (GET by ID)
     */
    public function show(Customer $customer): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Customer detail retrieved',
            'data' => $customer
        ], 200);
    }

    /**
     * Memperbarui data customer (PUT/PATCH)
     */
    public function update(Request $request, Customer $customer): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:customers,email,' . $customer->id,
            'phone_number' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
        ]);

        $customer->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Customer updated successfully',
            'data' => $customer
        ], 200);
    }

    /**
     * Menghapus data customer (DELETE)
     */
    public function destroy(Customer $customer): JsonResponse
    {
        // Proteksi Keamanan: Jangan hapus jika customer punya riwayat langganan aktif
        if ($customer->subscriptions()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete customer. This customer currently has active subscriptions.'
            ], 422);
        }

        $customer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Customer deleted successfully'
        ], 200);
    }
}