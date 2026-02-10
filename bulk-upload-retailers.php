<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: pages-login.php');
    exit();
}
if (isset($_GET['download']) && $_GET['download'] == 'sample') {

    $file = 'assets/files/rso-sample.xlsx';

    if (file_exists($file)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="rso-sample.xlsx"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    } else {
        echo "File not found!";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Bulk Upload Retailers | BCPL Dashboard</title>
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
                                <h4 class="page-title mb-0">Bulk Upload Retailers</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Bulk Upload Form -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <h5>Instructions:</h5>
                                        <ul>
                                            <li>Upload an Excel file (.xlsx or .xls), CSV file (.csv), or text file (.txt) with retailer data.</li>
                                            <li>The file must have the following columns in order: Employee ID, Name, Phone Number, Password (optional), Email, Area, Pincode.</li>
                                            <li>Password column is optional; if not provided, a default password will be set.</li>
                                            <li>Ensure all required fields are filled for each row.</li>
                                        </ul>
                                        <p><button id="downloadSample">Download Sample</button></p>
                                    </div>
                                    <form id="bulkUploadForm" enctype="multipart/form-data">
                                        <div class="form-group mb-3">
                                            <label class="form-label" for="excelFile">Select File *</label>
                                            <input class="form-control" type="file" id="excelFile" name="excelFile" accept=".xlsx,.xls,.csv,.txt" required>
                                        </div>
                                        <div class="form-group mb-0">
                                            <button class="btn btn-primary" type="submit" id="uploadBtn">
                                                Upload and Process
                                            </button>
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
        // document.getElementById('downloadSample').addEventListener('click', function(e) {
        //     e.preventDefault();
        //     // Create a sample Excel file or provide a link
        //     alert('Sample Excel file download not implemented yet. Please create a file with the required columns.');
        // });

        document.getElementById('downloadSample').addEventListener('click', function() {
            window.location.href = "?download=sample";
        });

        document.getElementById('bulkUploadForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const uploadBtn = document.getElementById('uploadBtn');

            // Show loading state
            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';

            const formData = new FormData(this);

            formData.append('token', 'd9f3b8a7e45c4f1ab29ce84f7d1a92fb');

            fetch('./API/bulk-upload-retailers.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageContainer = document.getElementById('messageContainer');

                if (data.success) {
                    messageContainer.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    if (data.details) {
                        messageContainer.innerHTML += `<div class="mt-2"><strong>Details:</strong><br>${data.details}</div>`;
                    }
                    document.getElementById('bulkUploadForm').reset();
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
                document.getElementById('messageContainer').innerHTML = '<div class="alert alert-danger">An error occurred while processing the upload.</div>';
            })
            .finally(() => {
                // Hide loading state
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = 'Upload and Process';
            });
        });

        
    </script>
</body>

</html>
