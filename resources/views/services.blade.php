<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP - Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #fafafa; font-family: 'Inter', sans-serif; }
        .table-container { background: #ffffff; border: 1px solid #eaecf0; border-radius: 8px; padding: 20px; }
        .badge-status { padding: 4px 12px; border-radius: 16px; font-size: 0.8rem; font-weight: 500; }
        .badge-active { background-color: #ecfdf3; color: #027a48; }
        .badge-inactive { background-color: #fef3f2; color: #b42318; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h4>Services</h4>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Data</button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-container">
        <table class="table align-middle">
            <thead>
                <tr><th>Service Name</th><th>Price</th><th>Status</th><th class="text-end">Action</th></tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge-status {{ $service->status ? 'badge-active' : 'badge-inactive' }}">
                            {{ $service->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="btn btn-sm" data-bs-toggle="dropdown">⋮</button>
                            <ul class="dropdown-menu">
                                <li>
                                    <form action="/services/{{ $service->id }}/toggle" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            {{ $service->status ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </li>
                                <li><button class="dropdown-item">Edit</button></li>
                                <li>
                                    <form action="/services/{{ $service->id }}/delete" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="/services" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-body">
                    <h5>Add New Service</h5>
                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                    <input type="number" name="price" class="form-control mb-2" placeholder="Price" required>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>