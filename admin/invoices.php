<?php
include 'template.php';
include '../config/koneksi.php';

$customers = mysqli_query($conn, "SELECT * FROM customers");

if(isset($_POST['simpan'])) {
    $invoice = 'INV-' . time();
    $customer = $_POST['customer_id'];
    $tanggal = $_POST['tanggal'];
    $jatuh_tempo = $_POST['jatuh_tempo'];
    $subtotal = $_POST['subtotal'];
    $pajak = $_POST['pajak'];
    $total = $subtotal + $pajak;

    mysqli_query($conn, "INSERT INTO invoices 
    (invoice_number, customer_id, tanggal, jatuh_tempo, subtotal, pajak, total, status)
    VALUES
    ('$invoice','$customer','$tanggal','$jatuh_tempo','$subtotal','$pajak','$total','Pending')");
}
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h4>Buat Invoice</h4>
        <form method="POST">
            <select name="customer_id" class="form-control mb-2" required>
                <option value="">Pilih Customer</option>
                <?php while($c=mysqli_fetch_assoc($customers)): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nama'] ?></option>
                <?php endwhile; ?>
            </select>
            <input type="date" name="tanggal" class="form-control mb-2" required>
            <input type="date" name="jatuh_tempo" class="form-control mb-2" required>
            <input type="number" id="subtotal" name="subtotal" class="form-control mb-2" placeholder="Subtotal"
                required>
            <input type="number" id="pajak" name="pajak" class="form-control mb-2" placeholder="Pajak" required>
            <button name="simpan" class="btn btn-success">Simpan Invoice</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>