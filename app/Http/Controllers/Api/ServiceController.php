<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    /**
     * 4 & 6. Menampilkan semua data (Bisa difilter berdasarkan status)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Service::query();

        // Poin 6: Fitur Filter Status (?status=active atau ?status=inactive)
        if ($request->has('status')) {
            $status = $request->query('status') === 'active';
            $query->where('status', $status);
        }

        $services = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Services retrieved successfully',
            'data' => $services
        ], 200);
    }

    /**
     * 1. Menambah data baru
     */
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $service = Service::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully',
            'data' => $service
        ], 201);
    }

    /**
     * 5. Menampilkan detail data berdasarkan ID
     */
    public function show(Service $service): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Service detail retrieved',
            'data' => $service
        ], 200);
    }

    /**
     * 2. Memperbarui data (Selain subscription)
     */
    public function update(Request $request, Service $service): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $service->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully',
            'data' => $service
        ], 200);
    }

    /**
     * 3. Menghapus data (Selain subscription)
     */
    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully'
        ], 200);
    }

    /**
     * 7. Endpoint Khusus: Mengubah Status Service secara instan (Toggle Status)
     */
    public function changeStatus(Service $service): JsonResponse
    {
        // Membalikkan status: jika true jadi false, jika false jadi true
        $service->update([
            'status' => !$service->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Service status changed successfully',
            'data' => $service
        ], 200);
    }
}