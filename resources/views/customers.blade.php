<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP - Customers</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #fafafa;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            color: #1d2939;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        /* SIDEBAR STYLE */
        .sidebar {
            width: 240px;
            background-color: #ffffff;
            border-right: 1px solid #eaecf0;
            padding: 24px 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }
        .logo-section {
            padding: 0 24px 24px 24px;
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 1.25rem;
            color: #101828;
        }
        .logo-img-placeholder {
            width: 32px;
            height: 32px;
            background-color: #344054;
            border-radius: 8px;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .nav-container {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 12px 24px;
            color: #475467;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .nav-link-custom:hover {
            background-color: #f2f4f7;
            color: #101828;
        }
        .nav-link-custom.active {
            background-color: #f2f4f7;
            color: #101828;
            font-weight: 600;
        }
        .nav-link-custom i {
            margin-right: 12px;
            font-size: 1.15rem;
        }

        /* MAIN CONTENT STYLE */
        .main-content {
            flex: 1;
            margin-left: 240px;
            padding: 32px 40px;
            min-height: 100vh;
        }
        .page-header {
            border-bottom: 1px solid #eaecf0;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }
        .btn-add-data {
            background-color: #344054;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }
        .btn-add-data:hover {
            background-color: #1d2939;
            color: #ffffff;
        }

        /* STAT CARDS STYLE (Bagian Atas Figma) */
        .stat-card {
            background: #ffffff;
            border: 1px solid #eaecf0;
            border-radius: 12px;
            padding: 20px 24px;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
        }
        .stat-title {
            font-size: 0.875rem;
            color: #475467;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 600;
            color: #101828;
            line-height: 1;
        }

        /* TABEL STYLE */
        .table-container {
            background: #ffffff;
            border: 1px solid #eaecf0;
            border-radius: 8px;
            position: relative;
        }
        .table-custom {
            margin-bottom: 0;
        }
        .table-custom thead th {
            background-color: #f9fafb !important;
            color: #475467;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 12px 24px;
            border-bottom: 1px solid #eaecf0 !important;
        }
        .table-custom tbody td {
            padding: 16px 24px;
            font-size: 0.9rem;
            color: #344054;
            border-bottom: 1px solid #eaecf0;
        }
        
        /* BADGE STATUS STYLE */
        .badge-active {
            background-color: #ecfdf3;
            color: #027a48;
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }
        .badge-inactive {
            background-color: #fef3f2;
            color: #b42318;
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        /* DROPDOWN ACTION STYLE */
        .action-menu-btn {
            background: none;
            border: none;
            color: #344054;
            font-size: 1.1rem;
            padding: 4px 8px;
            cursor: pointer;
        }
        
        .dropdown {
            position: relative;
        }
        .dropdown-menu-figma {
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(16, 24, 40, 0.1);
            border: 1px solid #eaecf0;
            padding: 6px;
            min-width: 160px;
            z-index: 1050;
        }
        
        .dropdown-item-figma {
            padding: 10px 16px;
            font-size: 0.85rem;
            color: #344054;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }
        .dropdown-item-figma:hover {
            background-color: #f9fafb;
            color: #101828;
        }

        /* MODAL POP-UP STYLE */
        .modal-content-figma {
            border-radius: 12px;
            border: none;
            box-shadow: 0 20px 24px -4px rgba(16, 24, 40, 0.1);
            padding: 24px;
        }
        .modal-header-figma {
            border: none;
            padding: 0 0 20px 0;
        }
        .modal-title-figma {
            font-weight: 600;
            font-size: 1.25rem;
            color: #101828;
            text-align: center;
            width: 100%;
        }
        .form-label-figma {
            font-weight: 500;
            font-size: 0.9rem;
            color: #344054;
            margin-bottom: 6px;
        }
        .form-input-figma {
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.95rem;
            background-color: #ffffff;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
        }
        .btn-cancel-figma {
            background: #ffffff;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 500;
            font-size: 0.9rem;
            color: #344054;
        }
        .btn-submit-figma {
            background: #344054;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 500;
            font-size: 0.9rem;
            color: #ffffff;
        }

        /* ICON ALERT */
        .alert-icon-circle { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; font-size: 1.5rem; }
        .icon-danger { background-color: #fef3f2; color: #d92d20; }
        .icon-success { background-color: #ecfdf3; color: #027a48; }
        .icon-warning { background-color: #fffaeb; color: #b54708; }

        .btn-danger-figma { background: #d92d20; border: none; border-radius: 8px; padding: 10px 16px; color: white; font-weight: 500; font-size: 0.9rem; }
        .btn-success-figma { background: #027a48; border: none; border-radius: 8px; padding: 10px 16px; color: white; font-weight: 500; font-size: 0.9rem; }
        .btn-warning-figma { background: #b54708; border: none; border-radius: 8px; padding: 10px 16px; color: white; font-weight: 500; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="sidebar">
            <div>
                <div class="logo-section">
                    <div class="logo-img-placeholder">
                        <i class="bi bi-building-fill text-white" style="font-size: 1rem;"></i>
                    </div>
                    <span>ERP</span>
                </div>
                <nav class="nav-container">
                    <a href="#" class="nav-link-custom"><i class="bi bi-person"></i> Users</a>
                    <a href="/customers" class="nav-link-custom active"><i class="bi bi-people"></i> Customers</a>
                    <a href="/services" class="nav-link-custom"><i class="bi bi-box-seam"></i> Services</a>
                    <a href="#" class="nav-link-custom"><i class="bi bi-file-earmark-text"></i> Subscription</a>
                </nav>
            </div>
            <div>
                <a href="#" class="nav-link-custom text-secondary"><i class="bi bi-box-arrow-left"></i> Sign Out</a>
            </div>
        </div>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center page-header">
                <h4 class="fw-semibold m-0" style="color: #101828; font-size: 1.5rem;">Customers</h4>
                <button class="btn-add-data" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                    <i class="bi bi-plus-lg"></i> Add Data
                </button>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-title">Total Customers</div>
                        <div class="stat-value" id="totalCount">0</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-title">Active Customers</div>
                        <div class="stat-value" id="activeCount" style="color: #027a48;">0</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-title">Inactive Customers</div>
                        <div class="stat-value" id="inactiveCount" style="color: #b42318;">0</div>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <table class="table table-custom align-middle" id="customerTable">
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th class="text-end" style="padding-right: 32px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-id="021423457">
                            <td class="fw-normal customer-id" style="color: #667085;">021423457</td>
                            <td class="fw-normal customer-name">Alice Johnson</td>
                            <td class="customer-email">alice@gmail.com</td>
                            <td class="customer-address">Swan Street</td>
                            <td><span class="badge-status badge-active">Active</span></td>
                            <td class="text-end" style="padding-right: 28px;">
                                <div class="dropdown">
                                    <button class="action-menu-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-justify" style="font-size: 1.3rem;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-figma">
                                        <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="active"><i class="bi bi-key"></i> Active</a></li>
                                        <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="deactivate"><i class="bi bi-eye-slash"></i> Deactivate</a></li>
                                        <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="edit"><i class="bi bi-pencil"></i> Edit</a></li>
                                        <li><hr class="dropdown-divider" style="margin: 4px 0; color: #eaecf0;"></li>
                                        <li><a class="dropdown-item dropdown-item-figma text-danger btn-trigger-action" href="#" data-action="delete"><i class="bi bi-trash"></i> Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr data-id="021423458">
                            <td class="fw-normal customer-id" style="color: #667085;">021423458</td>
                            <td class="fw-normal customer-name">Bob Smith</td>
                            <td class="customer-email">bob@gmail.com</td>
                            <td class="customer-address">Maple Avenue</td>
                            <td><span class="badge-status badge-inactive">Inactive</span></td>
                            <td class="text-end" style="padding-right: 28px;">
                                <div class="dropdown">
                                    <button class="action-menu-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-justify" style="font-size: 1.3rem;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-figma">
                                        <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="active"><i class="bi bi-key"></i> Active</a></li>
                                        <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="deactivate"><i class="bi bi-eye-slash"></i> Deactivate</a></li>
                                        <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="edit"><i class="bi bi-pencil"></i> Edit</a></li>
                                        <li><hr class="dropdown-divider" style="margin: 4px 0; color: #eaecf0;"></li>
                                        <li><a class="dropdown-item dropdown-item-figma text-danger btn-trigger-action" href="#" data-action="delete"><i class="bi bi-trash"></i> Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-figma">
                <div class="modal-header modal-header-figma"><h5 class="modal-title-figma">Add Customer</h5></div>
                <div class="modal-body p-0">
                    <form id="formAddCustomer">
                        <div class="mb-3"><label class="form-label form-label-figma">Customer ID</label><input type="text" id="addId" class="form-control form-input-figma shadow-none" placeholder="Enter ID" required></div>
                        <div class="mb-3"><label class="form-label form-label-figma">Customer Name</label><input type="text" id="addName" class="form-control form-input-figma shadow-none" placeholder="Enter name" required></div>
                        <div class="mb-3"><label class="form-label form-label-figma">Email</label><input type="email" id="addEmail" class="form-control form-input-figma shadow-none" placeholder="Enter email" required></div>
                        <div class="mb-3"><label class="form-label form-label-figma">Address</label><input type="text" id="addAddress" class="form-control form-input-figma shadow-none" placeholder="Enter address" required></div>
                        <div class="mb-4">
                            <label class="form-label form-label-figma">Status</label>
                            <select id="addStatus" class="form-select form-input-figma shadow-none" required>
                                <option value="" selected disabled>Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-cancel-figma shadow-none" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-submit-figma shadow-none">Submit</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-figma">
                <div class="modal-header modal-header-figma"><h5 class="modal-title-figma">Edit Customer</h5></div>
                <div class="modal-body p-0">
                    <form id="formEditCustomer">
                        <div class="mb-3"><label class="form-label form-label-figma">Customer ID</label><input type="text" id="editId" class="form-control form-input-figma shadow-none" disabled style="background-color: #f2f4f7;"></div>
                        <div class="mb-3"><label class="form-label form-label-figma">Customer Name</label><input type="text" id="editName" class="form-control form-input-figma shadow-none" required></div>
                        <div class="mb-3"><label class="form-label form-label-figma">Email</label><input type="email" id="editEmail" class="form-control form-input-figma shadow-none" required></div>
                        <div class="mb-3"><label class="form-label form-label-figma">Address</label><input type="text" id="editAddress" class="form-control form-input-figma shadow-none" required></div>
                        <div class="mb-4">
                            <label class="form-label form-label-figma">Status</label>
                            <select id="editStatus" class="form-select form-input-figma shadow-none">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-cancel-figma shadow-none" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-submit-figma shadow-none">Save Changes</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="activeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content modal-content-figma text-center">
                <div class="modal-body p-0">
                    <div class="alert-icon-circle icon-success"><i class="bi bi-check-circle"></i></div>
                    <h5 class="fw-semibold mb-2">Activate Customer</h5>
                    <p class="text-secondary mb-4" style="font-size: 0.9rem;">Are you sure you want to activate this customer account?</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <button type="button" class="btn btn-cancel-figma w-100 shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmActivateBtn" class="btn btn-success-figma w-100 shadow-none">Activate</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content modal-content-figma text-center">
                <div class="modal-body p-0">
                    <div class="alert-icon-circle icon-warning"><i class="bi bi-eye-slash"></i></div>
                    <h5 class="fw-semibold mb-2">Deactivate Customer</h5>
                    <p class="text-secondary mb-4" style="font-size: 0.9rem;">Are you sure you want to suspend this customer account?</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <button type="button" class="btn btn-cancel-figma w-100 shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmDeactivateBtn" class="btn btn-warning-figma w-100 shadow-none">Deactivate</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content modal-content-figma text-center">
                <div class="modal-body p-0">
                    <div class="alert-icon-circle icon-danger"><i class="bi bi-exclamation-triangle"></i></div>
                    <h5 class="fw-semibold mb-2">Delete Customer</h5>
                    <p class="text-secondary mb-4" style="font-size: 0.9rem;">Are you sure you want to delete this customer? This action cannot be undone.</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <button type="button" class="btn btn-cancel-figma w-100 shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger-figma w-100 shadow-none">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let selectedRow = null;
        let selectedCustomerId = null;

        const modalActive = new bootstrap.Modal(document.getElementById('activeModal'));
        const modalDeactivate = new bootstrap.Modal(document.getElementById('deactivateModal'));
        const modalEdit = new bootstrap.Modal(document.getElementById('editCustomerModal'));
        const modalDelete = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
        const modalAdd = new bootstrap.Modal(document.getElementById('addCustomerModal'));

        // FUNGSI UTAMA: Menghitung ulang jumlah baris tabel secara real-time
        function updateDashboardCounters() {
            const rows = document.querySelectorAll('#customerTable tbody tr');
            let total = rows.length;
            let active = 0;
            let inactive = 0;

            rows.forEach(row => {
                const badge = row.querySelector('.badge-status');
                if(badge) {
                    const statusText = badge.textContent.trim().toLowerCase();
                    if(statusText === 'active') active++;
                    if(statusText === 'inactive') inactive++;
                }
            });

            // Ganti angka teks di komponen atas figma
            document.getElementById('totalCount').textContent = total;
            document.getElementById('activeCount').textContent = active;
            document.getElementById('inactiveCount').textContent = inactive;
        }

        // Jalankan hitungan pertama kali saat halaman dibuka
        window.addEventListener('DOMContentLoaded', updateDashboardCounters);

        // Menu Aksi Trigger Listener
        document.getElementById('customerTable').addEventListener('click', function(e) {
            const trigger = e.target.closest('.btn-trigger-action');
            if (!trigger) return;

            e.preventDefault();
            selectedRow = trigger.closest('tr');
            selectedCustomerId = selectedRow.getAttribute('data-id');
            const action = trigger.getAttribute('data-action');

            if (action === 'active') {
                modalActive.show();
            } else if (action === 'deactivate') {
                modalDeactivate.show();
            } else if (action === 'delete') {
                modalDelete.show();
            } else if (action === 'edit') {
                document.getElementById('editId').value = selectedCustomerId;
                document.getElementById('editName').value = selectedRow.querySelector('.customer-name').textContent;
                document.getElementById('editEmail').value = selectedRow.querySelector('.customer-email').textContent;
                document.getElementById('editAddress').value = selectedRow.querySelector('.customer-address').textContent;
                
                const currentStatus = selectedRow.querySelector('.badge-status').textContent.trim().toLowerCase();
                document.getElementById('editStatus').value = currentStatus === 'active' ? 'active' : 'inactive';
                
                modalEdit.show();
            }
        });

        // 1. Eksekusi Konfirmasi Active
        document.getElementById('confirmActivateBtn').addEventListener('click', function() {
            if (selectedRow) {
                const badge = selectedRow.querySelector('.badge-status');
                badge.className = 'badge-status badge-active';
                badge.textContent = 'Active';
                modalActive.hide();
                updateDashboardCounters(); // update angka atas
            }
        });

        // 2. Eksekusi Konfirmasi Deactivate
        document.getElementById('confirmDeactivateBtn').addEventListener('click', function() {
            if (selectedRow) {
                const badge = selectedRow.querySelector('.badge-status');
                badge.className = 'badge-status badge-inactive';
                badge.textContent = 'Inactive';
                modalDeactivate.hide();
                updateDashboardCounters(); // update angka atas
            }
        });

        // 3. Eksekusi Konfirmasi Delete
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (selectedRow) {
                selectedRow.remove();
                modalDelete.hide();
                updateDashboardCounters(); // update angka atas
            }
        });

        // 4. Submit Form Edit
        document.getElementById('formEditCustomer').addEventListener('submit', function(e) {
            e.preventDefault();
            if (selectedRow) {
                selectedRow.querySelector('.customer-name').textContent = document.getElementById('editName').value;
                selectedRow.querySelector('.customer-email').textContent = document.getElementById('editEmail').value;
                selectedRow.querySelector('.customer-address').textContent = document.getElementById('editAddress').value;
                
                const statusVal = document.getElementById('editStatus').value;
                const badge = selectedRow.querySelector('.badge-status');
                if (statusVal === 'active') {
                    badge.className = 'badge-status badge-active';
                    badge.textContent = 'Active';
                } else {
                    badge.className = 'badge-status badge-inactive';
                    badge.textContent = 'Inactive';
                }
                modalEdit.hide();
                updateDashboardCounters(); // update angka atas
            }
        });

        // 5. Submit Form Tambah Data Baru
        document.getElementById('formAddCustomer').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const id = document.getElementById('addId').value;
            const name = document.getElementById('addName').value;
            const email = document.getElementById('addEmail').value;
            const address = document.getElementById('addAddress').value;
            const status = document.getElementById('addStatus').value;
            
            const badgeClass = status === 'active' ? 'badge-active' : 'badge-inactive';
            const badgeText = status === 'active' ? 'Active' : 'Inactive';

            const newRow = document.createElement('tr');
            newRow.setAttribute('data-id', id);
            newRow.innerHTML = `
                <td class="fw-normal customer-id" style="color: #667085;">${id}</td>
                <td class="fw-normal customer-name">${name}</td>
                <td class="customer-email">${email}</td>
                <td class="customer-address">${address}</td>
                <td><span class="badge-status ${badgeClass}">${badgeText}</span></td>
                <td class="text-end" style="padding-right: 28px;">
                    <div class="dropdown">
                        <button class="action-menu-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-justify" style="font-size: 1.3rem;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-figma">
                            <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="active"><i class="bi bi-key"></i> Active</a></li>
                            <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="deactivate"><i class="bi bi-eye-slash"></i> Deactivate</a></li>
                            <li><a class="dropdown-item dropdown-item-figma btn-trigger-action" href="#" data-action="edit"><i class="bi bi-pencil"></i> Edit</a></li>
                            <li><hr class="dropdown-divider" style="margin: 4px 0; color: #eaecf0;"></li>
                            <li><a class="dropdown-item dropdown-item-figma text-danger btn-trigger-action" href="#" data-action="delete"><i class="bi bi-trash"></i> Delete</a></li>
                        </ul>
                    </div>
                </td>
            `;
            
            document.querySelector('#customerTable tbody').appendChild(newRow);
            document.getElementById('formAddCustomer').reset();
            modalAdd.hide();
            updateDashboardCounters(); // update angka atas setelah tambah data baru
        });
    </script>
</body>
</html>