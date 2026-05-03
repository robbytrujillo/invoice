<?php include '../auth/cek.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Invoice App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <a class="navbar-brand font-weight-bold" href="dashboard.php">Invoice App</a>
    </nav>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-2 mb-3">
                <div class="list-group shadow-sm">
                    <a href="dashboard.php" class="list-group-item">Dashboard</a>
                    <a href="customers.php" class="list-group-item">Customers</a>
                    <a href="invoices.php" class="list-group-item">Invoices</a>
                    <a href="settings.php" class="list-group-item">Settings</a>
                    <a href="../auth/logout.php" class="list-group-item text-danger">Logout</a>
                </div>
            </div>
            <div class="col-md-10">