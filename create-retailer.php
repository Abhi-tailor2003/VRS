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
    <title>Create User | BCPL Dashboard</title>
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
    <!-- External Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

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
                                <h4 class="page-title mb-0">Create New User</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Create User Form -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-body">
                                    <form id="createUserForm">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="name">Name *</label>
                                                    <input class="form-control" type="text" id="name" name="name" required placeholder="Enter full name">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="employee_id">Employee ID *</label>
                                                    <input class="form-control" type="text" id="employee_id" name="employee_id" required placeholder="Enter employee ID">
                                                </div>
                                            </div>
                                        </div>                                        

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="phone_number">Phone Number *</label>
                                                    <input class="form-control" type="tel" id="phone_number" name="phone_number" required placeholder="Enter 10-digit phone number" pattern="[0-9]{10}">
                                                </div>
                                            </div>
                                             <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="email">Email *</label>
                                                    <input class="form-control" type="text" id="email" name="email" required placeholder="Enter store name">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="area">Area *</label>
                                                    <input class="form-control" type="text" id="area" name="area" required placeholder="Enter store ID">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="pincode">Pincode *</label>
                                                    <input class="form-control" type="text" id="pincode" name="pincode" required placeholder="Enter pincode" pattern="[0-9]{6}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="password">Password *</label>
                                                    <div class="input-group">
                                                        <input class="form-control" type="password" id="password" name="password" required placeholder="Enter password (min 6 characters)" minlength="6">
                                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                            <i class="fas fa-eye" id="passwordIcon"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="form-label" for="confirm_password">Confirm Password *</label>
                                                    <div class="input-group">
                                                        <input class="form-control" type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm password" minlength="6">
                                                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                                            <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="row">

                                            
                                            <div class="col-md-6">
                                               
                                            </div>
                                        </div> -->
                                         <div class="form-group mt-4 mb-0">
                                                    <button class="btn btn-primary" type="submit">Create User</button>
                                                    <button class="btn btn-secondary ms-2" type="reset">Reset Form</button>
                                                </div>
                                        <div id="messageContainer" class="mt-3"></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vendor JS Dependencies -->
    <script src="assets/js/vendor.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/libs/jquery-knob/jquery.knob.min.js"></script>
    <script src="assets/libs/jquery-sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/libs/morris.js/morris.min.js"></script>
    <script src="assets/libs/raphael/raphael.min.js"></script>
    <script src="assets/js/pages/dashboard.js"></script>

    <script>
        // Password visibility toggle functions
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        });

        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const confirmPasswordInput = document.getElementById('confirm_password');
            const confirmPasswordIcon = document.getElementById('confirmPasswordIcon');
            if (confirmPasswordInput.type === 'password') {
                confirmPasswordInput.type = 'text';
                confirmPasswordIcon.classList.remove('fa-eye');
                confirmPasswordIcon.classList.add('fa-eye-slash');
            } else {
                confirmPasswordInput.type = 'password';
                confirmPasswordIcon.classList.remove('fa-eye-slash');
                confirmPasswordIcon.classList.add('fa-eye');
            }
        });

        document.getElementById('createUserForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                document.getElementById('messageContainer').innerHTML = '<div class="alert alert-danger">Passwords do not match.</div>';
                return;
            }

            const formData = new FormData(this);

            // Convert FormData to JSON
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            data.token = 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb';

            fetch('./API/add-user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    const messageContainer = document.getElementById('messageContainer');

                    if (data.success) {
                        messageContainer.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                        document.getElementById('createUserForm').reset();
                    } else {
                        let errorHtml = '<div class="alert alert-danger"><ul class="mb-0">';
                        if (data.errors && data.errors.length > 0) {
                            data.errors.forEach(error => {
                                errorHtml += `<li>${error}</li>`;
                            });
                        } else {
                            errorHtml += `<li>${data.message}</li>`;
                        }
                        errorHtml += '</ul></div>';
                        messageContainer.innerHTML = errorHtml;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('messageContainer').innerHTML = '<div class="alert alert-danger">An error occurred while creating the user.</div>';
                });
        });
    </script>
</body>

</html>