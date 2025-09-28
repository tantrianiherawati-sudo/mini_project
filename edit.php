<?php
require 'config.php';
require 'functions.php';

// HAPUS BAGIAN INI:
/*
function redirect($url) {
    header("Location: " . $url);
    exit;
}
*/

// Cek apakah user sudah login
// ... (Lanjutkan kode seperti biasa)

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Cukup panggil fungsi redirect() dari functions.php
    if (!function_exists('is_logged_in') || !is_logged_in()) {
        redirect('login.php');
    }
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect('index.php');

$errors = [];

// Ambil data lama
// ... (Lanjutkan kode seperti biasa)

$stmt = $mysqli->prepare("SELECT * FROM items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$item) {
    redirect('index.php');
}

// Inisialisasi variabel dari data item atau dari POST jika ada error
$name = $item['name'];
$description = $item['description'];
$quantity = $item['quantity'];
$price = $item['price'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);

    if ($name === '') $errors[] = 'Nama wajib diisi.';
    if ($quantity < 0) $errors[] = 'Quantity tidak boleh negatif.';
    if ($price < 0) $errors[] = 'Harga tidak boleh negatif.';

    if (empty($errors)) {
        // Asumsi koneksi $mysqli tersedia dari config.php
        $stmt = $mysqli->prepare("UPDATE items SET name=?, description=?, quantity=?, price=? WHERE id=?");
        $stmt->bind_param('ssidi', $name, $description, $quantity, $price, $id);
        
        if ($stmt->execute()) {
            redirect('index.php');
        } else {
            $errors[] = 'Gagal update: ' . $mysqli->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Item: <?= htmlspecialchars($name) ?></title>
<link rel="stylesheet" href="assets/css/style.css?v=5">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="form-container">
    <h2><i class="fa fa-edit"></i> Edit Item</h2>
    
    <?php if (!empty($errors)): ?>
        <?php foreach($errors as $e): ?>
            <div class='message error'><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="post">
        
        <div class="form-group">
            <label for="name">Nama Item <span class="required">*</span></label>
            <input type="text" id="name" name="name" 
                   value="<?= htmlspecialchars($name) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" 
                   value="<?= htmlspecialchars($quantity) ?>" required min="0">
        </div>
        
        <div class="form-group">
            <label for="price">Harga (Rp)</label>
            <input type="number" step="0.01" id="price" name="price" 
                   value="<?= htmlspecialchars($price) ?>" required min="0">
        </div>
        
        <div class="form-actions">
            <button type="submit" name="update" class="btn-primary">
                <i class="fa fa-sync-alt"></i> Update Item
            </button>
            <a href="index.php" class="btn-secondary">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
        
    </form>
</div>
</body>
</html>
