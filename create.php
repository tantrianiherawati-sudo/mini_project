<?php
// Pastikan functions.php yang berisi redirect() dimuat
require 'config.php';
require 'functions.php';

// Cek apakah user sudah login. Jika belum, arahkan ke login.php.
if (!is_logged_in()) {
    redirect('login.php');
}

$errors = [];
$name = '';
$description = '';
$quantity = 0;
$price = 0.00;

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
        $stmt = $mysqli->prepare("INSERT INTO items (name, description, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssid', $name, $description, $quantity, $price);
        
        if ($stmt->execute()) {
            redirect('index.php');
        } else {
            $errors[] = 'Gagal menyimpan: ' . $mysqli->error;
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
<title>Tambah Item Baru</title>
<link rel="stylesheet" href="assets/css/style.css?v=5">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="form-container">
    <h2><i class="fa fa-plus-circle"></i> Tambah Item Baru</h2>
    
    <?php if (!empty($errors)): ?>
        <?php foreach($errors as $e): ?>
            <div class='message error'><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="post">
        
        <div class="form-group">
            <label for="name">Nama Item <span class="required">*</span></label>
            <input type="text" id="name" name="name" 
                   value="<?= htmlspecialchars($name ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" 
                   value="<?= htmlspecialchars($quantity ?? 0) ?>" required min="0">
        </div>
        
        <div class="form-group">
            <label for="price">Harga (Rp)</label>
            <input type="number" step="0.01" id="price" name="price" 
                   value="<?= htmlspecialchars($price ?? 0) ?>" required min="0">
        </div>
        
        <div class="form-actions">
            <button type="submit" name="create" class="btn-primary">
                <i class="fa fa-save"></i> Simpan Item
            </button>
            <a href="index.php" class="btn-secondary">
                <i class="fa fa-times"></i> Batal
            </a>
        </div>
        
    </form>
</div>
</body>
</html>
