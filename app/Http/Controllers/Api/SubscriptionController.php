<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Menampilkan semua data (Bisa untuk Web Blade atau API JSON)
     */
    public function index(Request $request)
    {
        $query = Service::query();

        if ($request->has('status')) {
            $status = $request->query('status') === 'active';
            $query->where('status', $status);
        }

        $services = $query->latest()->get();

        // JIKA DIAKSES LEWAT BROWSER BIASA (Tampilan Web HTML)
        if (!$request->wantsJson() && !$request->is('api/*')) {
            return view('services', compact('services'));
        }

        // JIKA DIAKSES OLEH API (Flutter)
        return response()->json([
            'success' => true,
            'message' => 'Services retrieved successfully',
            'data' => $services
        ], 200);
    }

    /**
     * Menambah data baru
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable',
        ]);

        if (isset($validatedData['status'])) {
            $validatedData['status'] = ($validatedData['status'] === 'active' || $validatedData['status'] === '1' || $validatedData['status'] === true);
        }

        $service = Service::create($validatedData);

        if (!$request->wantsJson() && !$request->is('api/*')) {
            return redirect('/services')->with('success', 'Service created successfully');
        }

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully',
            'data' => $service
        ], 201);
    }

    /**
     * Menampilkan detail data berdasarkan ID
     */
    public function show(Service $service)
    {
        return response()->json([
            'success' => true,
            'message' => 'Service detail retrieved',
            'data' => $service
        ], 200);
    }

    /**
     * Memperbarui data
     */
    public function update(Request $request, Service $service)
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable',
        ]);

        if (isset($validatedData['status'])) {
            $validatedData['status'] = ($validatedData['status'] === 'active' || $validatedData['status'] === '1' || $validatedData['status'] === true);
        }

        $service->update($validatedData);

        if (!$request->wantsJson() && !$request->is('api/*')) {
            return redirect('/services')->with('success', 'Service updated successfully');
        }

        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully',
            'data' => $service
        ], 200);
    }

    /**
     * Menghapus data
     */
    public function destroy(Request $request, Service $service)
    {
        $service->delete();

        if (!$request->wantsJson() && !$request->is('api/*')) {
            return redirect('/services')->with('success', 'Service deleted successfully');
        }

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully'
        ], 200);
    }

    /**
     * Toggle Status Instan
     */
    public function changeStatus(Request $request, Service $service)
    {
        $service->update([
            'status' => !$service->status
        ]);

        if (!$request->wantsJson() && !$request->is('api/*')) {
            return redirect('/services')->with('success', 'Service status changed successfully');
        }

        return response()->json([
            'success' => true,
            'message' => 'Service status changed successfully',
            'data' => $service
        ], 200);
    }
}