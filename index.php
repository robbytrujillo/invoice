<?php
include 'config/koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        $_SESSION['login'] = true;
        $_SESSION['user'] = $user;
        header('Location: admin/dashboard.php');
        exit;
    } else {
        $error = "Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InvoicePro - Solusi Invoice Modern</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        min-height: 100vh;
    }

    .hero {
        color: white;
        padding: 100px 0;
    }

    .hero h1 {
        font-size: 3rem;
        font-weight: bold;
    }

    .feature-card {
        border: none;
        border-radius: 15px;
        transition: 0.3s;
    }

    .feature-card:hover {
        transform: translateY(-8px);
    }

    .login-card {
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
    }

    .btn-custom {
        border-radius: 30px;
    }

    footer {
        color: white;
        padding: 20px 0;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent container">
        <a class="navbar-brand font-weight-bold" href="#">InvoicePro</a>
        <button class="navbar-toggler" data-toggle="collapse" data-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a href="#fitur" class="nav-link">Fitur</a></li>
                <li class="nav-item"><a href="#login" class="nav-link">Login</a></li>
            </ul>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <h1>Kelola Invoice Lebih Cepat & Profesional</h1>
                    <p class="lead">Aplikasi invoice modern untuk bisnis, sekolah, UMKM, dan freelancer dengan PDF, QR
                        Code, dan template custom.</p>
                    <a href="#login" class="btn btn-light btn-lg btn-custom">Mulai Sekarang</a>
                </div>
                <div class="col-lg-6" id="login">
                    <div class="card login-card">
                        <div class="card-body p-4">
                            <h3 class="text-center mb-4">Login Admin</h3>
                            <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>
                            <form method="POST">
                                <input type="text" name="username" class="form-control mb-3" placeholder="Username"
                                    required>
                                <input type="password" name="password" class="form-control mb-3" placeholder="Password"
                                    required>
                                <button type="submit" name="login"
                                    class="btn btn-primary btn-block btn-custom">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-5 font-weight-bold">Fitur Unggulan</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card feature-card shadow-sm p-4">
                        <i class="fas fa-file-invoice fa-3x text-primary mb-3"></i>
                        <h5>Invoice Otomatis</h5>
                        <p>Buat invoice cepat dengan perhitungan pajak dan subtotal otomatis.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card shadow-sm p-4">
                        <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                        <h5>Export PDF</h5>
                        <p>Print dan download invoice profesional menggunakan DOMPDF.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card shadow-sm p-4">
                        <i class="fab fa-whatsapp fa-3x text-success mb-3"></i>
                        <h5>WhatsApp & Email</h5>
                        <p>Kirim invoice langsung ke pelanggan dengan mudah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <small>© <?php echo date('Y'); ?> InvoicePro | Modern Invoice Solution</small>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>