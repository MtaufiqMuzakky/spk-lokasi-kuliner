<?php
require_once __DIR__ . '/config/koneksi.php';

if (is_logged_in()) {
    header("Location: " . (is_admin() ? "dashboard.php" : "riwayat.php"));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && verify_app_password($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        header("Location: " . ($user['role'] === 'admin' ? "dashboard.php" : "riwayat.php"));
        exit;
    } else {
        $error = "Username atau kata sandi tidak sesuai.";
    }
}

$page_title = "Masuk Akun — Lokakarya Kuliner Kampus";
require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="mx-auto" style="max-width: 440px;">
    <div class="card-editorial p-4 p-md-5">
        <h4 class="fw-bold mb-1 text-center">Masuk ke Akun</h4>
        <p class="small text-center mb-4" style="color: var(--text-muted);">
            Simpan riwayat perbandingan lokasi atau kelola data survei
        </p>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success small py-2">Pendaftaran berhasil. Silakan masuk dengan akun Anda.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger small py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" id="inpUser" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Kata Sandi</label>
                <input type="password" name="password" id="inpPass" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-terracotta w-100">Masuk</button>
        </form>

        <div class="text-center mt-3 small">
            Belum punya akun? <a href="register.php" class="fw-semibold text-decoration-none" style="color: var(--accent);">Daftar gratis</a>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>