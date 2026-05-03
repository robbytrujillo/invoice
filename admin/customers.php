<?php
include 'template.php';
include '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO customers (nama,email,telepon,alamat) VALUES (
        '$_POST[nama]',
        '$_POST[email]',
        '$_POST[telepon]',
        '$_POST[alamat]'
    )");
    echo "<script>window.location='customers.php';</script>";
}

$data = mysqli_query($conn, "SELECT * FROM customers");
?>
<div class="card shadow-sm">
    <div class="card-body">
        <h4>Data Customers</h4>
        <form method="POST" class="mb-4">
            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email">
            <input type="text" name="telepon" class="form-control mb-2" placeholder="Telepon">
            <textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>
            <button name="tambah" class="btn btn-primary">Tambah Customer</button>
        </form>
        <table class="table table-bordered table-hover">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
            </tr>
            <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['telepon'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>