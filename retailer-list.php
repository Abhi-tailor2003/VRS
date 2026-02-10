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
    <title>User List | BCPL Dashboard</title>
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
                            <div class="col-lg-6">
                                <h4 class="page-title mb-0">User List</h4>
                            </div>
                        </div>
                    </div>

                    <!-- User List Table -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div id="messageContainer" class="mb-3"></div>
                                    <!-- Export Button -->
                                    <button id="exportExcel" class="btn btn-success mb-3">
                                        <i class="mdi mdi-file-excel"></i> Export to Excel
                                    </button>

                                    <div class="table-responsive">
                                        <table id="userTable" class="table table-striped ">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Employee ID</th>
                                                    <th>Phone Number</th>
                                                    <th>Email</th>
                                                    <th>Area</th>
                                                    <th>Pincode</th>
                                                    <th>Status</th>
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

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm">
                        <input type="hidden" id="editEmployeeId" name="employee_id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editName">Name *</label>
                                    <input class="form-control" type="text" id="editName" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editPhoneNumber">Phone Number *</label>
                                    <input class="form-control" type="tel" id="editPhoneNumber" name="phone_number" required pattern="[0-9]{10}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="email">Email *</label>
                                    <input class="form-control" type="text" id="email" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="area">Area *</label>
                                    <input class="form-control" type="text" id="area" name="area" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editPincode">Pincode *</label>
                                    <input class="form-control" type="text" id="editPincode" name="pincode" required pattern="[0-9]{6}">
                                </div>
                            </div>
                        </div>                       
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editNewPassword">New Password</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="editNewPassword" name="new_password" placeholder="Leave blank to keep current password">
                                        <span class="input-group-text" id="toggleNewPassword" style="cursor: pointer;">
                                            <i class="mdi mdi-eye"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editConfirmPassword">Confirm New Password</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="editConfirmPassword" name="confirm_password" placeholder="Confirm new password">
                                        <span class="input-group-text" id="toggleConfirmPassword" style="cursor: pointer;">
                                            <i class="mdi mdi-eye"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <button class="btn btn-primary" type="submit">Update User</button>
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
        const userTable = $('#userTable').DataTable({
            ajax: {
                url: './API/get-users.php',
                type: 'GET',
                data: function(d) {
                    d.token = 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb'; // Add token to request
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
                { data: 'employee_id' },
                { data: 'phone_number' },
                { data: 'email' },
                { data: 'area' },
                { data: 'pincode' },
                {
                    data: 'status',
                    render: function(data, type, row) {
                        return data == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-primary edit-btn" data-employee-id="${row.employee_id}">Edit</button>
                                <button class="btn btn-sm btn-warning toggle-status-btn" data-employee-id="${row.employee_id}" data-status="${row.status}">${row.status == 1 ? 'Deactivate' : 'Activate'}</button>
                                <button class="btn btn-sm btn-danger delete-btn" data-employee-id="${row.employee_id}">Delete</button>
                            </div>
                        `;
                    }
                }
            ],
            responsive: true
        });

        // Edit button click
        $('#userTable').on('click', '.edit-btn', function() {
            const employeeId = $(this).data('employee-id');
            const row = userTable.row($(this).parents('tr')).data();

            $('#editEmployeeId').val(row.employee_id);
            $('#editName').val(row.name);
            $('#editPhoneNumber').val(row.phone_number);
            $('#email').val(row.email);
            $('#area').val(row.area);
            $('#editPincode').val(row.pincode);
            $('#editNewPassword').val('');
            $('#editConfirmPassword').val('');

            $('#editUserModal').modal('show');
        });

        // Edit form submit
        $('#editUserForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            fetch('./API/edit-user.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ ...data, token: 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    $('#messageContainer').html('<div class="alert alert-success">' + data.message + '</div>');
                    $('#editUserModal').modal('hide');
                    userTable.ajax.reload();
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
                $('#messageContainer').html('<div class="alert alert-danger">An error occurred while updating the user.</div>');
            });
        });

        // Toggle status button click
        $('#userTable').on('click', '.toggle-status-btn', function() {
            const employeeId = $(this).data('employee-id');

            if (confirm('Are you sure you want to change the status of this user?')) {
                fetch('./API/toggle-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ employee_id: employeeId, token: 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        $('#messageContainer').html('<div class="alert alert-success">' + data.message + '</div>');
                        userTable.ajax.reload();
                    } else {
                        $('#messageContainer').html('<div class="alert alert-danger">' + data.message + '</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#messageContainer').html('<div class="alert alert-danger">An error occurred while updating the user status.</div>');
                });
            }
        });

        // Delete button click
        $('#userTable').on('click', '.delete-btn', function() {
            const employeeId = $(this).data('employee-id');

            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                fetch('./API/delete-user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ employee_id: employeeId, token: 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        $('#messageContainer').html('<div class="alert alert-success">' + data.message + '</div>');
                        userTable.ajax.reload();
                    } else {
                        $('#messageContainer').html('<div class="alert alert-danger">' + data.message + '</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#messageContainer').html('<div class="alert alert-danger">An error occurred while deleting the user.</div>');
                });
            }
        });

        // Export to Excel button click
        $('#exportExcel').on('click', function(e) {
            e.preventDefault();

            fetch('./API/export-users-excel.php?token=d9f3b8a7e45c4f1ab29ce84f7d1a92fb')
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
                    a.download = 'retailer_data.xlsx';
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

         // Toggle password visibility for New Password
            $('#toggleNewPassword').on('click', function() {
                const input = $('#editNewPassword');
                const icon = $(this).find('i');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('mdi-eye').addClass('mdi-eye-off');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('mdi-eye-off').addClass('mdi-eye');
                }
            });

            // Toggle password visibility for Confirm Password
            $('#toggleConfirmPassword').on('click', function() {
                const input = $('#editConfirmPassword');
                const icon = $(this).find('i');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('mdi-eye').addClass('mdi-eye-off');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('mdi-eye-off').addClass('mdi-eye');
                }
            });
    });
    </script>
</body>
</html>
