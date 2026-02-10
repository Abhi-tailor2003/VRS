<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: pages-login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Admin List | BCPL Dashboard</title>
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
                                <h4 class="page-title mb-0">Admin List</h4>
                            </div>
                            <div class="col-lg-6 text-end">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                                    <i class="mdi mdi-plus"></i> Add Admin
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Admin List Table -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div id="messageContainer" class="mb-3"></div>
                                    <div class="table-responsive">
                                        <table id="adminTable" class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Employee ID</th>
                                                    <th>Name</th>
                                                    <th>Phone Number</th>
                                                    <th>Role</th>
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

    <!-- Add Admin Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAdminModalLabel">Add New Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addAdminForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="addEmployeeId">Employee ID *</label>
                                    <input class="form-control" type="text" id="addEmployeeId" name="employee_id" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="addName">Name *</label>
                                    <input class="form-control" type="text" id="addName" name="name" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="addPhoneNumber">Phone Number *</label>
                                    <input class="form-control" type="tel" id="addPhoneNumber" name="phone_number" required pattern="[0-9]{10}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="addRole">Role *</label>
                                    <select class="form-control" id="addRole" name="role" required>
                                        <option value="">Select Role</option>
                                        <option value="admin">Admin</option>
                                        <option value="viewer">Viewer</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="addPassword">Password *</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="addPassword" name="password" required minlength="6">
                                        <button class="btn btn-outline-secondary" type="button" id="addPasswordToggle">
                                            <i class="mdi mdi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="addConfirmPassword">Confirm Password *</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="addConfirmPassword" name="confirm_password" required minlength="6">
                                        <button class="btn btn-outline-secondary" type="button" id="addConfirmPasswordToggle">
                                            <i class="mdi mdi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <button class="btn btn-primary" type="submit">Add Admin</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Admin Modal -->
    <div class="modal fade" id="editAdminModal" tabindex="-1" aria-labelledby="editAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAdminModalLabel">Edit Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editAdminForm">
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
                                    <label class="form-label" for="editRole">Role *</label>
                                    <select class="form-control" id="editRole" name="role" required>
                                        <option value="admin">Admin</option>
                                        <option value="viewer">Viewer</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editNewPassword">New Password (leave blank to keep current)</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="editNewPassword" name="new_password" minlength="6">
                                        <button class="btn btn-outline-secondary" type="button" id="editNewPasswordToggle">
                                            <i class="mdi mdi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label" for="editConfirmPassword">Confirm New Password</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" id="editConfirmPassword" name="confirm_password">
                                        <button class="btn btn-outline-secondary" type="button" id="editConfirmPasswordToggle">
                                            <i class="mdi mdi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <button class="btn btn-primary" type="submit">Update Admin</button>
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
        const adminTable = $('#adminTable').DataTable({
            ajax: {
                url: './API/get-admins.php',
                type: 'GET',
                data: {
                    token: 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb'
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
                { data: 'id' },
                { data: 'employee_id' },
                { data: 'name' },
                { data: 'phone_number' },
                { data: 'role' },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-primary edit-btn" data-employee-id="${row.employee_id}">Edit</button>
                                <button class="btn btn-sm btn-danger delete-btn" data-employee-id="${row.employee_id}">Delete</button>
                            </div>
                        `;
                    }
                }
            ],
            responsive: true
        });

        // Add admin form submit
        $('#addAdminForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            data.token = 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb';

            fetch('./API/add-admin.php', {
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
                    $('#addAdminModal').modal('hide');
                    adminTable.ajax.reload();
                    $('#addAdminForm')[0].reset();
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
                $('#messageContainer').html('<div class="alert alert-danger">An error occurred while adding the admin.</div>');
            });
        });

        // Edit button click
        $('#adminTable').on('click', '.edit-btn', function() {
            const employeeId = $(this).data('employee-id');
            const row = adminTable.row($(this).parents('tr')).data();

            $('#editEmployeeId').val(row.employee_id);
            $('#editName').val(row.name);
            $('#editPhoneNumber').val(row.phone_number);
            $('#editRole').val(row.role);

            $('#editAdminModal').modal('show');
        });

        // Edit form submit
        $('#editAdminForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            data.token = 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb';

            fetch('./API/edit-admin.php', {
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
                    $('#editAdminModal').modal('hide');
                    adminTable.ajax.reload();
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
                $('#messageContainer').html('<div class="alert alert-danger">An error occurred while updating the admin.</div>');
            });
        });

        // Password toggle functionality
        $('#addPasswordToggle').on('click', function() {
            const input = $('#addPassword');
            const icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('mdi-eye').addClass('mdi-eye-off');
            } else {
                input.attr('type', 'password');
                icon.removeClass('mdi-eye-off').addClass('mdi-eye');
            }
        });

        $('#addConfirmPasswordToggle').on('click', function() {
            const input = $('#addConfirmPassword');
            const icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('mdi-eye').addClass('mdi-eye-off');
            } else {
                input.attr('type', 'password');
                icon.removeClass('mdi-eye-off').addClass('mdi-eye');
            }
        });

        $('#editNewPasswordToggle').on('click', function() {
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

        $('#editConfirmPasswordToggle').on('click', function() {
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

        // Delete button click
        $('#adminTable').on('click', '.delete-btn', function() {
            const employeeId = $(this).data('employee-id');

            if (confirm('Are you sure you want to delete this admin? This action cannot be undone.')) {
                fetch('./API/delete-admin.php', {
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
                        adminTable.ajax.reload();
                    } else {
                        $('#messageContainer').html('<div class="alert alert-danger">' + data.message + '</div>');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    $('#messageContainer').html('<div class="alert alert-danger">An error occurred while deleting the admin.</div>');
                });
            }
        });
    });
    </script>
</body>
</html>
