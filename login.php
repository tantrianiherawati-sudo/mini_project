<?php
// Asumsi file config.php dan functions.php sudah benar
require 'config.php';
// require 'functions.php'; // Jika functions.php berisi redirect()

// Asumsi fungsi redirect ada di functions.php
function redirect($url) {
    header("Location: " . $url);
    exit;
}

$error = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        // Mulai sesi jika belum dimulai (asumsi dilakukan di config.php atau index.php)
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        redirect('index.php'); // Arahkan ke halaman utama setelah login
    } else {
        $error = "Username atau password salah";
    }
}

// Cek apakah ada parameter sukses setelah registrasi
if (isset($_GET['registered']) && $_GET['registered'] == 'success') {
    $success_message = "Registrasi berhasil! Silakan login.";
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css?v=4">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="auth-box">
        <h2>Welcome Back!</h2>

        <?php if ($success_message): ?>
            <div class="message success">
                <?= htmlspecialchars($success_message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="username" placeholder="Username" 
                      value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
            
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit">Login</button>
            
            <p class="mt-4">Belum punya akun? <a href="register.php" class="link-auth">Daftar di sini</a></p>
        </form>
    </div>
</body>
</html>
