<?php
require_once __DIR__ . '/config.php';
if (is_admin()) redirect(BASE_URL . '/admin/index.php');

$error    = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $a = $db->getOne("SELECT * FROM admin WHERE username = ?", [$username]);
    if ($a && password_verify($password, $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => (int)$a['id'], 'nama' => $a['nama'], 'username' => $a['username']];
        flash('success', 'Selamat datang, ' . $a['nama'] . '!');
        redirect(BASE_URL . '/admin/index.php');
    }
    $error = 'Username atau password salah.';
}

$judul = 'Login Admin';
include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-3 text-center">Login Admin</h4>
                <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3"><label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= e($username) ?>" required autofocus></div>
                    <div class="mb-3"><label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required></div>
                    <button class="btn btn-success w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
