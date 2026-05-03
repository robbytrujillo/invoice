<?php
include 'template.php';
include '../config/koneksi.php';

if(isset($_POST['upload_logo'])) {
    $file = $_FILES['logo']['name'];
    $tmp  = $_FILES['logo']['tmp_name'];

    if($file != '') {
        move_uploaded_file($tmp, "../assets/uploads/".$file);
        mysqli_query($conn, "UPDATE users SET logo='$file' WHERE id='".$_SESSION['user']['id']."'");
        echo "<div class='alert alert-success'>Logo berhasil diupload</div>";
    }
}

if(isset($_POST['upload_template'])) {
    $nama = $_POST['nama_template'];
    $file = $_FILES['template']['name'];
    $tmp  = $_FILES['template']['tmp_name'];

    if($file != '') {
        move_uploaded_file($tmp, "../assets/templates/".$file);
        mysqli_query($conn,"INSERT INTO templates(nama_template,file_template) VALUES('$nama','$file')");
        echo "<div class='alert alert-success'>Template berhasil diupload</div>";
    }
}
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4>Pengaturan Perusahaan</h4>

        <hr>

        <h5>Upload Logo</h5>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="logo" class="form-control mb-2" accept="image/*" required>
            <button type="submit" name="upload_logo" class="btn btn-primary">Upload Logo</button>
        </form>

        <hr>

        <h5>Upload Template Invoice</h5>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="nama_template" class="form-control mb-2" placeholder="Nama Template" required>
            <input type="file" name="template" class="form-control mb-2" required>
            <button type="submit" name="upload_template" class="btn btn-success">Upload Template</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>