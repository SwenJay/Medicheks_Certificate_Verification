<?php
include "config.php";
session_start();
if (!isset($_SESSION['admin'])) {
    die("Unauthorized.");
}

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $cert = $_POST['cert_number'];
    $issued_by = $_POST['issued_by'];
    $issued_date = $_POST['issued_date'];
    $expiry_date = $_POST['expiry_date'];
    $status = $_POST['status'];

    $file_name = $_FILES['pdf']['name'];
    $target = "uploads/" . $cert . ".pdf";

    if (move_uploaded_file($_FILES['pdf']['tmp_name'], $target)) {
        $sql = "INSERT INTO certificates (name, cert_number, issued_by, issued_date, expiry_date, status, file_path)
                VALUES ('$name', '$cert', '$issued_by', '$issued_date', '$expiry_date', '$status', '$target')";
        
        if ($conn->query($sql)) {
            $message = "Certificate uploaded successfully!";
            $message_type = "success";
        } else {
            $message = "Error: " . $conn->error;
            $message_type = "danger";
        }
    } else {
        $message = "Error uploading file.";
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Certificate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Upload Result</h3>
                        <a href="admin_panel.php" class="btn btn-primary">⬅ Go Back to Admin Panel</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
