<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) 
{
    header('Location: pages-login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">
<head>
    <meta charset="utf-8" />
    <title>Registerations List | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Third Party CSS -->
    <link href="assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-select-bs5/css//select.bootstrap5.min.css" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/custom-loader.css" rel="stylesheet" type="text/css">
    <script src="assets/js/config.js"></script>
</head>

<body>
<div class="layout-wrapper">
    <!-- Side Navigation -->
    <?php include 'side_nav.php';?>

    <div class="page-content">
        <!-- Top Bar -->
        <?php include 'top_bar.php';?>

        <!-- Loader Overlay -->
        <div id="loader-overlay" class="loader-overlay">
            <div class="loader"></div>
        </div>

        <div class="px-3">
            <div class="container-fluid">
                <div class="py-3 py-lg-4">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4 class="page-title mb-0">Customer Gift Registration</h4>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-none d-lg-block">
                                <ol class="breadcrumb m-0 float-end">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                    <li class="breadcrumb-item active">Gift Registerations</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Customer Registeration Details</h4>
                                <p class="text-muted font-size-13 mb-4">
                                    View and manage customer registeration details
                                </p>

                                <!-- Download Button -->
                                <button id="downloadExcel" class="btn btn-primary mb-3">
                                    Download Complete Data (Excel)
                                </button>

                                <table id="scroll-horizontal-datatable" class="table w-100 nowrap" style="max-width: 100px;">
                                    <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Mobile Number</th>
                                        <th>IMEI</th>
                                        <th>Address</th>
                                        <th>Pin Code</th>
                                        <th>Model Purchase</th>
                                        <th>Old Phone Brand</th>
                                        <th>Gift Name</th>
                                        <th>Registration Date</th>
                                        <th>Customer Image</th>
                                        <th>Invoice Image</th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <div><script>document.write(new Date().getFullYear())</script> © Dashtrap</div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-none d-md-flex gap-4 align-item-center justify-content-md-end">
                            <p class="mb-0">Design & Develop by <a href="#" target="_blank">BUBUGAO</a> </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Vendor Scripts -->
<script src="assets/js/vendor.min.js"></script>
<script src="assets/js/app.js"></script>

<!-- DataTables Scripts -->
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

<!-- Page Specific Script -->
<script>
$(document).ready(function() {
    const showLoader = () => {
        document.getElementById('loader-overlay').style.display = 'flex';
    };

    const hideLoader = () => {
        document.getElementById('loader-overlay').style.display = 'none';
    };

    // Initialize DataTable
    if ($.fn.DataTable.isDataTable('#scroll-horizontal-datatable')) {
        $('#scroll-horizontal-datatable').DataTable().destroy();
    }

    showLoader();

    $('#scroll-horizontal-datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: './API/api_fetch_registration_data.php',
            complete: hideLoader
        },
        columns: [
            { data: 'full_name' },
            { data: 'mobile_number' },
            { data: 'imei' },
            { data: 'address' },
            { data: 'pin_code' },
            { data: 'model_purchase' },
            { data: 'old_phone' },
            { data: 'gift_name' },
            { data: 'time' },
            { data: 'customer_image', orderable: false },
            { data: 'invoice_image', orderable: false }
        ],
        responsive: true
    });

    $('#downloadExcel').on('click', function(e) {
        e.preventDefault();
        showLoader();

        fetch('./API/api_download_registration_excel.php')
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
                a.download = 'registration_data.xlsx';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                hideLoader();
            })
            .catch(error => {
                console.error('Download failed:', error);
                alert('Failed to download Excel file. Please try again.');
                hideLoader();
            });
    });
});
</script>

<!-- Custom Loader CSS -->
<style>
.loader-overlay {
    display: none;
    position: fixed;
    top: 80px;
    left: 240px;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.8);
    z-index: 1050;
    justify-content: center;
    align-items: center;
}

.loader {
    border: 6px solid #f3f3f3;
    border-top: 6px solid #3498db;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}


</style>
</body>
</html>
