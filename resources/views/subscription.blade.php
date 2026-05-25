<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP - Subscriptions</title>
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

        /* SIDEBAR STYLE (Persis Figma) */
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
        }

        /* CARD TABEL */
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

        /* BADGE STATUS (Persis Figma) */
        .badge-status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-active { background-color: #ecfdf5; color: #027a48; }
        .badge-deactivate { background-color: #f2f4f7; color: #344054; }
        .badge-trial { background-color: #fefbec; color: #b58914; }
        .badge-isolir { background-color: #fef3f2; color: #b42318; }
        .badge-dismantle { background-color: #f2f4f7; color: #667085; }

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

        /* CUSTOM DROPDOWN MENU */
        .dropdown-figma {
            display: none;
            position: absolute;
            background-color: #ffffff;
            min-width: 180px;
            border: 1px solid #eaecf0;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(16, 24, 40, 0.08);
            z-index: 1000;
            right: 24px;
            top: 50px;
            padding: 6px 0;
        }

        .dropdown-figma.show {
            display: block;
        }

        .dropdown-item-figma {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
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
            color: #101828;
        }

        .dropdown-item-figma i {
            width: 18px;
            text-align: center;
            color: #667085;
            font-size: 1rem;
        }

        /* CUSTOM STYLE UNTUK MODAL INPUT FIGMA */
        .figma-input, .figma-select {
            background-color: #F9FAFB !important;
            border: 1px solid #D0D5DD !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            font-size: 0.95rem !important;
            color: #101828 !important;
        }
        .figma-input::placeholder {
            color: #667085;
        }
        .figma-label {
            font-weight: 500;
            color: #344054;
            margin-bottom: 6px;
            font-size: 0.9rem;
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
                <li class="nav-item"><a href="/services" class="nav-link"><i class="fa-solid fa-box"></i> Services</a></li>
                <li class="nav-item"><a href="/subscription" class="nav-link active"><i class="fa-regular fa-file-text"></i> Subscription</a></li>
            </ul>
        </div>
        <div class="mt-auto">
            <a href="#" class="nav-link text-danger"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
        </div>
    </aside>

    <div class="main-container">
        <div class="header-top">
            <span>Subscriptions</span>
        </div>

        <div class="content-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h4 fw-semibold text-dark mb-0">Subscriptions</h1>
                <button class="btn-add-data" data-bs-toggle="modal" data-bs-target="#addSubscriptionModal">
                    <i class="fa-solid fa-plus me-1"></i> Add Data
                </button>
            </div>

            <div class="table-card">
                <table class="table align-middle mb-0" id="subscriptionTable">
                    <thead>
                        <tr>
                            <th class="ps-4">Customer Name</th>
                            <th>Services</th>
                            <th>Services Period</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="row-a">
                            <td class="ps-4 customer-name-cell">Alice Johnson</td>
                            <td class="service-name-cell">Service A</td>
                            <td class="period-cell">1 Jan 2026 - 1 Jan 2027</td>
                            <td><span class="badge-status badge-active status-text">Active</span></td>
                            <td class="text-end pe-4">
                                <button class="btn-action-trigger" onclick="toggleDropdown(event, 'drop-a')">
                                    <span></span><span></span><span></span><span></span>
                                </button>
                                <div id="drop-a" class="dropdown-figma">
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-a', 'Active')"><i class="fa-solid fa-key"></i> Active</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-a', 'Deactivate')"><i class="fa-solid fa-eye-slash"></i> Deactivate</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-a', 'Trial')"><i class="fa-solid fa-hourglass-half"></i> Trial</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-a', 'Isolir')"><i class="fa-solid fa-ban"></i> Isolir</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-a', 'Dismantle')"><i class="fa-solid fa-trash-can"></i> Dismantle</button>
                                </div>
                            </td>
                        </tr>
                        <tr id="row-b">
                            <td class="ps-4 customer-name-cell">Bob Smith</td>
                            <td class="service-name-cell">Service B</td>
                            <td class="period-cell">15 Feb 2026 - 15 Feb 2027</td>
                            <td><span class="badge-status badge-trial status-text">Trial</span></td>
                            <td class="text-end pe-4">
                                <button class="btn-action-trigger" onclick="toggleDropdown(event, 'drop-b')">
                                    <span></span><span></span><span></span><span></span>
                                </button>
                                <div id="drop-b" class="dropdown-figma">
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-b', 'Active')"><i class="fa-solid fa-key"></i> Active</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-b', 'Deactivate')"><i class="fa-solid fa-eye-slash"></i> Deactivate</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-b', 'Trial')"><i class="fa-solid fa-hourglass-half"></i> Trial</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-b', 'Isolir')"><i class="fa-solid fa-ban"></i> Isolir</button>
                                    <button class="dropdown-item-figma" onclick="triggerStatusModal('row-b', 'Dismantle')"><i class="fa-solid fa-trash-can"></i> Dismantle</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addSubscriptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header border-0 pt-4 pb-0 px-4 justify-content-center">
                    <h5 class="fw-bold text-dark fs-5 m-0">Add Subscriptions</h5>
                </div>
                <div class="modal-body p-4">
                    <form id="subscriptionForm">
                        <div class="mb-3">
                            <label class="form-label figma-label">Customer Name</label>
                            <select class="form-select figma-select" id="inputCustomer" required>
                                <option value="" disabled selected>Select Customer Name</option>
                                <option value="Alice Johnson">Alice Johnson</option>
                                <option value="Bob Smith">Bob Smith</option>
                                <option value="Carol White">Carol White</option>
                                <option value="David Brown">David Brown</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label figma-label">Services</label>
                            <select class="form-select figma-select" id="inputService" required>
                                <option value="" disabled selected>Select Services Name</option>
                                <option value="Service A">Service A</option>
                                <option value="Service B">Service B</option>
                                <option value="Service C">Service C</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label figma-label">Services Period Start</label>
                            <input type="date" class="form-control figma-input" id="inputPeriodStart" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label figma-label">Services Period End</label>
                            <input type="date" class="form-control figma-input" id="inputPeriodEnd" required>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-light px-4 py-2 small fw-medium" data-bs-dismiss="modal" style="border: 1px solid #d0d5dd; border-radius: 8px; min-width: 100px;">Cancel</button>
                            <button type="submit" class="btn px-4 py-2 small fw-medium text-white" style="background-color: #1d2939; border-radius: 8px; min-width: 100px;">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3" id="statusModalIcon"></div>
                    <h5 class="fw-semibold text-dark mb-2" id="statusModalTitle">Change Status</h5>
                    <p class="text-muted small mb-4" id="statusModalText">Are you sure?</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light px-4 py-2 small fw-medium" data-bs-dismiss="modal" style="border: 1px solid #d0d5dd; border-radius: 8px;">Cancel</button>
                        <button type="button" class="btn px-4 py-2 small fw-medium text-white" id="executeStatusBtn" style="border-radius: 8px;"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedRowId = '';
        let targetStatusName = '';
        let rowCounter = 3; // Untuk generate id unik baris baru

        function toggleDropdown(event, id) {
            event.stopPropagation();
            document.querySelectorAll('.dropdown-figma').forEach(drop => {
                if(drop.id !== id) drop.classList.remove('show');
            });
            document.getElementById(id).classList.toggle('show');
        }

        function triggerStatusModal(rowId, statusName) {
            selectedRowId = rowId;
            targetStatusName = statusName;
            
            const modalTitle = document.getElementById('statusModalTitle');
            const modalText = document.getElementById('statusModalText');
            const executeBtn = document.getElementById('executeStatusBtn');
            const modalIcon = document.getElementById('statusModalIcon');

            modalTitle.innerText = "Change Status to " + statusName;
            modalText.innerText = "Are you sure you want to change this subscription status to " + statusName + "?";
            executeBtn.innerText = "Yes, Change It";

            if(statusName === 'Active') {
                executeBtn.className = "btn btn-success px-4 py-2 small fw-medium";
                modalIcon.className = "text-success mb-3";
                modalIcon.innerHTML = '<i class="fa-solid fa-circle-check display-6"></i>';
            } else if(statusName === 'Trial') {
                executeBtn.className = "btn btn-warning px-4 py-2 small fw-medium text-white";
                modalIcon.className = "text-warning mb-3";
                modalIcon.innerHTML = '<i class="fa-solid fa-circle-hourglass-half display-6"></i>';
            } else if(statusName === 'Isolir') {
                executeBtn.className = "btn btn-danger px-4 py-2 small fw-medium";
                modalIcon.className = "text-danger mb-3";
                modalIcon.innerHTML = '<i class="fa-solid fa-circle-ban display-6"></i>';
            } else if(statusName === 'Dismantle') {
                executeBtn.className = "btn btn-secondary px-4 py-2 small fw-medium";
                modalIcon.className = "text-secondary mb-3";
                modalIcon.innerHTML = '<i class="fa-solid fa-circle-trash display-6"></i>';
            } else { 
                executeBtn.className = "btn btn-dark px-4 py-2 small fw-medium";
                modalIcon.className = "text-dark mb-3";
                modalIcon.innerHTML = '<i class="fa-solid fa-circle-minus display-6"></i>';
            }

            const statusModal = new bootstrap.Modal(document.getElementById('statusConfirmModal'));
            statusModal.show();
        }