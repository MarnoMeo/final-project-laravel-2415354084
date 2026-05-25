<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    // Menampilkan daftar semua service
    public function index()
    {
        $services = Service::latest()->get();
        // Karena ini di folder API, biasanya kita mengembalikan JSON, 
        // tapi jika dosen minta view, kode ini sudah benar.
        return view('services', compact('services'));
    }

    // Menyimpan data service baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'required'
        ]);

        $data['status'] = ($data['status'] === 'active');
        Service::create($data);

        return redirect('/services')->with('success', 'Service berhasil ditambah!');
    }

    // Mengupdate data service
    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'required'
        ]);

        $data['status'] = ($data['status'] === 'active');
        $service->update($data);

        return redirect('/services')->with('success', 'Service berhasil diupdate!');
    }

    // Menghapus service
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect('/services')->with('success', 'Service berhasil dihapus!');
    }

    // Mengubah status aktif/non-aktif
    public function changeStatus(Service $service)
    {
        $service->update(['status' => !$service->status]);
        return redirect('/services')->with('success', 'Status berhasil diubah!');
    }
}