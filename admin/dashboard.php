<?php
include 'template.php';
include '../config/koneksi.php';

$total_customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM customers"))['total'];
$total_invoice = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM invoices"))['total'];
?>
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card p-4 shadow-sm">
            <h5>Total Customers</h5>
            <h2><?= $total_customer ?></h2>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card p-4 shadow-sm">
            <h5>Total Invoices</h5>
            <h2><?= $total_invoice ?></h2>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>