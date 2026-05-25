<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP - Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #fcfcfd;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR STYLE */
        .sidebar {
            width: 260px;
            background-color: #ffffff;
            border-right: 1px solid #eaecf0;
            display: flex;
            flex-direction: column;
            padding: 24px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
            font-weight: 700;
            font-size: 1.25rem;
            color: #101828;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            text-decoration: none;
            color: #475467;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 6px;
        }

        .nav-link.active {
            background-color: #f2f4f7;
            color: #101828;
            font-weight: 600;
        }

        /* MAIN CONTAINER & HEADER */
        .main-container {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .header-top {
            height: 60px;
            border-bottom: 1px solid #eaecf0;
            display: flex;
            align-items: center;
            padding: 0 40px;
            font-size: 1rem;
            color: #475467;
        }

        .content-body {
            padding: 40px;
            overflow-y: auto;
        }

        .btn-add-data {
            background-color: #1d2939;
            color: #ffffff;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
        }

        /* LAYOUT CARD TABEL */
        .table-card {
            background-color: #ffffff;
            border: 1px solid #eaecf0;
            border-radius: 8px;
            overflow: visible;
            box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f9fafb;
            padding: 16px 24px;
            font-size: 1rem;
            font-weight: 500;
            color: #475467;
            border-bottom: 1px solid #eaecf0;
        }

        td {
            padding: 20px 24px;
            font-size: 1rem;
            color: #344054;
            border-bottom: 1px solid #eaecf0;
            position: relative;
        }

        /* BADGE STATUS */
        .badge-status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-active {
            background-color: #ecfdf5;
            color: #027a48;
        }

        .badge-inactive {
            background-color: #fef3f2;
            color: #b42318;
        }

        /* IKON 4 GARIS FIGMA */
        .btn-action-trigger {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            display: inline-flex;
            flex-direction: column;
            gap: 2.5px;
            width: 20px;
        }

        .btn-action-trigger span {
            display: block;
            width: 100%;
            height: 1.5px;
            background-color: #344054;
        }

        /* DROPDOWN MENU */
        .dropdown-figma {
            display: none;
            position: absolute;
            background-color: #ffffff;
            min-width: 165px;
            border: 1px solid #eaecf0;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(16, 24, 40, 0.08);
            z-index: 1000;
            right: 24px;
            top: 50px;
            padding: 4px 0;
        }

        .dropdown-figma.show {
            display: block;
        }

        .dropdown-item-figma {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: #344054;
            font-size: 0.95rem;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .dropdown-item-figma:hover {
            background-color: #f9fafb;
        }

        /* STYLE KUSTOM MODAL ADD SERVICES (PERSIS FIGMA) */
        .modal-add-figma .modal-content {
            border-radius: 12px;
            border: none;
            padding: 12px;
        }
        .modal-add-figma .modal-header-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #101828;
            text-align: center;
            margin-top: 10px;
            margin-bottom: 24px;
        }
        .modal-add-figma .form-label {
            font-weight: 500;
            color: #101828;
            font-size: 0.95rem;
            margin-bottom: 6px;
        }
        .modal-add-figma .form-control,
        .modal-add-figma .form-select {
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.95rem;
            color: #101828;
            background-color: #f9fafb;
        }
        .modal-add-figma .form-control::placeholder {
            color: #98a2b3;
        }
        .modal-add-figma .form-select {
            color: #667085;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23667085' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 14px;
        }
        .modal-add-figma .btn-cancel-modal {
            background-color: #ffffff;
            color: #344054;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .modal-add-figma .btn-submit-modal {
            background-color: #344054;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 500;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="logo-section">
                <i class="fa-solid fa-building text-dark fs-5"></i>
                <span class="logo-text">ERP</span>
            </div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item"><a href="/users" class="nav-link"><i class="fa-regular fa-user"></i> Users</a></li>
                <li class="nav-item"><a href="/customers" class="nav-link"><i class="fa-solid fa-user-group"></i> Customers</a></li>
                <li class="nav-item"><a href="/services" class="nav-link active"><i class="fa-solid fa-box"></i> Services</a></li>
                <li class="nav-item"><a href="/subscription" class="nav-link"><i class="fa-regular fa-file-text"></i> Subscription</a></li>
            </ul>
        </div>
        <div class="mt-auto">
            <a href="#" class="nav-link text-danger"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
        </div>
    </aside>

    <div class="main-container">
        <div class="header-top">
            <span>Services</span>
        </div>

        <div class="content-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h4 fw-semibold text-dark mb-0">Services</h1>
                <button class="btn-add-data" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                    <i class="fa-solid fa-plus me-1"></i> Add Data
                </button>
            </div>

            <div class="table-card">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Service Name</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody id="servicesTableBody">
                        <tr id="row-1">
                            <td class="ps-4 service-name">Service A</td>
                            <td class="service-price">Rp100.000,00</td>
                            <td><span class="badge-status badge-active status-text">Active</span></td>
                            <td class="text-end pe-4">
                                <button class="btn-action-trigger" onclick="toggleDropdown(event, 'drop-1')">
                                    <span></span><span></span><span></span><span></span>
                                </button>
                                <div id="drop-1" class="dropdown-figma">
                                    <button class="dropdown-item-figma" onclick="changeStatus('row-1', true)"><i class="fa-solid fa-key"></i> Active</button>
                                    <button class="dropdown-item-figma" onclick="changeStatus('row-1', false)"><i class="fa-solid fa-eye-slash"></i> Deactivate</button>
                                    <button class="dropdown-item-figma" onclick="deleteRow('row-1')"><i class="fa-regular fa-trash-can"></i> Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr id="row-2">
                            <td class="ps-4 service-name">Service B</td>
                            <td class="service-price">Rp250.000,00</td>
                            <td><span class="badge-status badge-active status-text">Active</span></td>
                            <td class="text-end pe-4">
                                <button class="btn-action-trigger" onclick="toggleDropdown(event, 'drop-2')">
                                    <span></span><span></span><span></span><span></span>
                                </button>
                                <div id="drop-2" class="dropdown-figma">
                                    <button class="dropdown-item-figma" onclick="changeStatus('row-2', true)"><i class="fa-solid fa-key"></i> Active</button>
                                    <button class="dropdown-item-figma" onclick="changeStatus('row-2', false)"><i class="fa-solid fa-eye-slash"></i> Deactivate</button>
                                    <button class="dropdown-item-figma" onclick="deleteRow('row-2')"><i class="fa-regular fa-trash-can"></i> Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade modal-add-figma" id="addServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
            <div class="modal-content shadow-lg">
                <div class="modal-body p-4">
                    <h4 class="modal-header-title">Add Services</h4>
                    
                    <form id="addServiceForm">
                        <div class="mb-3">
                            <label class="form-label">Service Name</label>
                            <input type="text" class="form-control" id="inputName" placeholder="Enter your name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="text" class="form-control" id="inputPrice" placeholder="Enter your price" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="inputDesc" rows="3" placeholder="Enter your description" required></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="selectStatus" required>
                                <option value="" disabled selected>Select Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-cancel-modal" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-submit-modal">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let rowCounter = 3; // Pembantu penomoran ID baris baru agar unik

        // Buka tutup menu titik 4 aksi
        function toggleDropdown(event, id) {
            event.stopPropagation();
            document.querySelectorAll('.dropdown-figma').forEach(drop => {
                if(drop.id !== id) drop.classList.remove('show');
            });
            document.getElementById(id).classList.toggle('show');
        }

        // LOGIKA UTAMA: Menangkap input data dan memasukkannya ke tabel saat klik SUBMIT
        document.getElementById('addServiceForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah reload halaman
            
            // Ambil data dari input field modal figma
            const name = document.getElementById('inputName').value;
            let price = document.getElementById('inputPrice').value;
            const status = document.getElementById('selectStatus').value;
            
            // Otomatisasi format rupiah sederhana jika Anda menginput angka biasa
            if (!price.startsWith('Rp')) {
                let numeric = parseInt(price.replace(/[^0-9]/g, ''));
                price = isNaN(numeric) ? price : 'Rp' + numeric.toLocaleString('id-ID') + ',00';
            }

            // Membuat ID baris baru
            const newRowId = 'row-' + rowCounter;
            const newDropId = 'drop-' + rowCounter;
            rowCounter++;

            // Menentukan warna badge sesuai pilihan status di modal
            const badgeClass = (status === 'Active') ? 'badge-active' : 'badge-inactive';

            // Generate elemen baris tabel baru (`<tr>`)
            const newRowHTML = `
                <tr id="${newRowId}">
                    <td class="ps-4 service-name">${name}</td>
                    <td class="service-price">${price}</td>
                    <td><span class="badge-status ${badgeClass} status-text">${status}</span></td>
                    <td class="text-end pe-4">
                        <button class="btn-action-trigger" onclick="toggleDropdown(event, '${newDropId}')">
                            <span></span><span></span><span></span><span></span>
                        </button>
                        <div id="${newDropId}" class="dropdown-figma">
                            <button class="dropdown-item-figma" onclick="changeStatus('${newRowId}', true)"><i class="fa-solid fa-key"></i> Active</button>
                            <button class="dropdown-item-figma" onclick="changeStatus('${newRowId}', false)"><i class="fa-solid fa-eye-slash"></i> Deactivate</button>
                            <button class="dropdown-item-figma" onclick="deleteRow('${newRowId}')"><i class="fa-regular fa-trash-can"></i> Delete</button>
                        </div>
                    </td>
                </tr>
            `;

            // Masukkan data baru ke baris paling bawah tabel secara instant
            document.getElementById('servicesTableBody').insertAdjacentHTML('beforeend', newRowHTML);

            // Bersihkan isi form input agar kosong kembali saat dibuka nanti
            document.getElementById('addServiceForm').reset();

            // Tutup pop up modal figma secara otomatis
            const modalElement = document.getElementById('addServiceModal');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            modalInstance.hide();
        });

        // Aksi mengubah status langsung lewat menu dropdown data baru
        function changeStatus(rowId, isActive) {
            const row = document.getElementById(rowId);
            const badge = row.querySelector('.status-text');
            if (isActive) {
                badge.className = "badge-status badge-active status-text";
                badge.innerText = "Active";
            } else {
                badge.className = "badge-status badge-inactive status-text";
                badge.innerText = "Inactive";
            }
        }

        // Aksi menghapus data baris dari tabel
        function deleteRow(rowId) {
            if(confirm("Apakah Anda yakin ingin menghapus layanan ini?")) {
                document.getElementById(rowId).remove();
            }
        }

        // Menutup dropdown otomatis jika klik di luar area menu
        window.onclick = function() {
            document.querySelectorAll('.dropdown-figma').forEach(drop => {
                drop.classList.remove('show');
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>