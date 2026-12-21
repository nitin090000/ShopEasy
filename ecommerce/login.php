<?php
require_once 'includes/header.php';

// Already logged in? Send them to the right place
if (is_logged_in()) {
    header("Location: " . (is_admin() ? "admin/dashboard.php" : "index.php"));
    exit;
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);   // prevents session fixation
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];

        header("Location: " . ($user['role'] === 'admin' ? "admin/dashboard.php" : "index.php"));
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}

$success = $_SESSION['success'] ?? "";
unset($_SESSION['success']);
?>

<div class="card auth-card shadow-sm">
    <div class="card-body p-4">
        <div class="text-center mb-4"><div class="auth-icon"><i class="bi bi-person-circle"></i></div><h3 class="mt-1 mb-0">Welcome back</h3><p class="text-muted small mb-0">Login to continue shopping</p></div>

        <?php if ($success): ?>
            <div class="alert alert-success py-2"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group"><input type="password" name="password" class="form-control" required><button type="button" class="btn btn-outline-secondary" data-toggle-password aria-label="Show password"><i class="bi bi-eye"></i></button></div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3 mb-0">New here? <a href="register.php">Create an account</a></p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
