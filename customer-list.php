<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: pages-login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Customer List | BCPL Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Myra Studio" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- App css -->
    <link href="assets/libs/morris.js/morris.css" rel="stylesheet">
    <link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <script src="assets/js/config.js"></script>
    <!-- jQuery -->
    <script src="assets/libs/jquery/jquery.min.js"></script>
    <!-- DataTables CSS -->
    <link href="assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <!-- DataTables JS -->
    <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
</head>

<body>
    <div class="layout-wrapper">
        <!-- Side Navigation Include -->
        <?php include 'side_nav.php'; ?>

        <!-- Page Content Container -->
        <div class="page-content">
            <!-- Top Navigation Bar Include -->
            <?php include 'top_bar.php'; ?>

            <!-- Main Content -->
            <div class="px-3">
                <div class="container-fluid">
                    <!-- Page Header -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-4">
                                <h4 class="page-title mb-4">Customer List</h4>
                                 <div class="form-group mb-3">
                                    <label for="storeFilter" class="form-label">Filter by Store ID:</label>
                                    <select id="storeFilter" class="form-select">
                                        <option value="">Select Store</option>
                                        <!-- Store IDs will be loaded here -->
                                    </select>
                                </div>

                            </div>
                            <div class="col-lg-8 text-end">
                                <button id="exportExcel" class="btn btn-success">
                                    <i class="mdi mdi-download"></i> Export to Excel
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Customer List Table -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div id="messageContainer" class="mb-3"></div>
                                    <div class="table-responsive">
                                        <table id="customerTable" class="table table-striped ">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Mobile No</th>
                                                    <th>Brand</th>
                                                    <th>Address</th>
                                                    <th>Pincode</th>                                                    
                                                    <th>Store Name</th>
                                                    <th>Store ID</th>
                                                    <th>Retailer Code</th>
                                                    <th>Retailer Name</th>
                                                    <th>Status</th>                                                    
                                                    <th>Reamrk</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data will be loaded here via AJAX -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Customer Modal -->
    <div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCustomerModalLabel">Edit Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editCustomerForm">
                        <input type="hidden" id="editCustomerId" name="id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editName">Name *</label>
                                    <input class="form-control" type="text" id="editName" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editMobileNo">Mobile No *</label>
                                    <input class="form-control" type="tel" id="editMobileNo" name="mobile_no" required pattern="[0-9]{10}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editModel">Model *</label>
                                    <input class="form-control" type="text" id="editModel" name="model" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editAddress">Address *</label>
                                    <input class="form-control" type="text" id="editAddress" name="address" required>
                                </div>
                            </div>

                            
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editpincode">Pincode*</label>
                                    <input class="form-control" type="text" id="editpincode" name="pincode" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group mt-4">
                            <button class="btn btn-primary" type="submit">Update Customer</button>
                        </div>
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Vendor JS Dependencies -->
    <script src="assets/js/vendor.min.js"></script>
     <script src="assets/js/pages/datatables.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/libs/jquery-knob/jquery.knob.min.js"></script>
    <script src="assets/libs/jquery-sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/libs/morris.js/morris.min.js"></script>
    <script src="assets/libs/raphael/raphael.min.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>
 <!-- third party js -->
        <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
        <script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
        <script src="assets/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/buttons.flash.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
        <script src="assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
        <script src="assets/libs/datatables.net-select/js/dataTables.select.min.js"></script>
        <script src="assets/libs/pdfmake/build/pdfmake.min.js"></script>
        <script src="assets/libs/pdfmake/build/vfs_fonts.js"></script>
        <!-- third party js ends -->
    <script>
    $(document).ready(function() {
        console.log('Document ready, initializing DataTable...');

        // Load store IDs for filter dropdown
        fetch('./API/get-store-ids.php?token=d9f3b8a7e45c4f1ab29ce84f7d1a92fb')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const storeFilter = $('#storeFilter');
                    data.data.forEach(storeId => {
                        storeFilter.append(`<option value="${storeId}">${storeId}</option>`);
                    });
                }
            })
            .catch(error => {
                console.error('Error loading store IDs:', error);
            });

        const customerTable = $('#customerTable').DataTable({
            ajax: {
                url: './API/get-all-customers.php',
                type: 'GET',
                data: function(d) {
                    d.token = 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb';
                    const selectedStore = $('#storeFilter').val();
                    if (selectedStore && selectedStore !== '') {
                        d.store_id = selectedStore;
                    }
                },
                dataSrc: function(json) {
                    console.log('API Response:', json);
                    if (json.success) {
                        return json.data;
                    } else {
                        $('#messageContainer').html('<div class="alert alert-danger">' + json.message + '</div>');
                        return [];
                    }
                }
            },
            columns: [
                { data: 'name' },
                { data: 'mobile_no' },
                { data: 'model' },
                { data: 'address' },
                { data: 'pincode' },
                { data: 'store_name' },
                { data: 'store_id' },
                { data: 'rso_code' },
                { data: 'rso_name' },
                { data: 'status' },
                { data: 'remark' },
                {
                    data: null,
                    render: function(data, type, row) {
                        let editBtn = '';
                        if (row.status === 'pending') {
                            editBtn = `<button class="btn btn-sm btn-primary edit-btn" data-mobile-no="${row.mobile_no}">Edit</button>`;
                        }
                        return `
                            <div class="d-flex gap-1">
                                ${editBtn}
                               
                            </div>
                        `;
                    }
                }
            ],
            rowCallback: function(row, data, index) {
                if (data.status === 'progress') {
                    $(row).css('background-color', '#ffeb0030'); // light yellow
                } else if (data.status === 'rejected') {
                    $(row).css('background-color', '#ff00002e'); // light red
                } else if (data.status === 'converted') {
                    $(row).css('background-color', '#00f9001f'); // light green
                }
            },
            responsive: true
        });

        // Edit button click
        $('#customerTable').on('click', '.edit-btn', function() {
            const mobileNo = $(this).data('mobile-no');
            const row = customerTable.row($(this).parents('tr')).data();

            $('#editCustomerId').val(row.id);
            $('#editName').val(row.name);
            $('#editMobileNo').val(row.mobile_no);
            $('#editAddress').val(row.address);
            $('#editModel').val(row.model);
            $('#editpincode').val(row.pincode);

            $('#editCustomerModal').modal('show');
        });

        // Edit form submit
        $('#editCustomerForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            data.token = 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb';

            fetch('./API/edit-customer.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    $('#messageContainer').html('<div class="alert alert-success">' + data.message + '</div>');
                    $('#editCustomerModal').modal('hide');
                    customerTable.ajax.reload();
                } else {
                    let errorHtml = '<div class="alert alert-danger"><ul class="mb-0">';
                    if (data.errors && data.errors.length > 0) {
                        data.errors.forEach(error => {
                            errorHtml += '<li>' + error + '</li>';
                        });
                    } else {
                        errorHtml += '<li>' + data.message + '</li>';
                    }
                    errorHtml += '</ul></div>';
                    $('#messageContainer').html(errorHtml);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                $('#messageContainer').html('<div class="alert alert-danger">An error occurred while updating the customer.</div>');
            });
        });

        // Store filter change event
        $('#storeFilter').on('change', function() {
            customerTable.ajax.reload();
        });



        // Export to Excel button click
        $('#exportExcel').on('click', function(e) {
            e.preventDefault();

            const selectedStore = $('#storeFilter').val();
            let url = './API/export-customers-excel.php?token=d9f3b8a7e45c4f1ab29ce84f7d1a92fb';
            if (selectedStore) {
                url += '&store_id=' + encodeURIComponent(selectedStore);
            }

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('spreadsheetml')) {
                        throw new Error('Invalid content type received');
                    }
                    return response.blob();
                })
                .then(blob => {
                    if (blob.size < 100) { // Minimum size for a valid Excel file
                        throw new Error('Invalid file size');
                    }
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'customer_data.xlsx';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    $('#messageContainer').html('<div class="alert alert-success">Excel file downloaded successfully.</div>');
                })
                .catch(error => {
                    console.error('Download failed:', error);
                    $('#messageContainer').html('<div class="alert alert-danger">Failed to download Excel file. Please try again.</div>');
                });
        });
    });
    </script>
</body>
</html>
