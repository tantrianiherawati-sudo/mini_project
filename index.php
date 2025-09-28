<?php
require 'config.php';
require 'functions.php';

// Pastikan fungsi dan config sudah didefinisikan dengan benar
if (!function_exists('is_logged_in') || !is_logged_in()) redirect('login.php');

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    // Pastikan $mysqli tersedia dari config.php
    $param = '%' . $search . '%';
    $stmt = $mysqli->prepare("SELECT id, name, description, quantity, price 
                             FROM items 
                             WHERE name LIKE ? OR description LIKE ? 
                             ORDER BY id DESC");
    $stmt->bind_param('ss', $param, $param);
} else {
    $stmt = $mysqli->prepare("SELECT id, name, description, quantity, price FROM items ORDER BY id DESC");
}

$stmt->execute();
$result = $stmt->get_result();
$items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Gudang Beras</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>
function confirmDelete(name) {
    return confirm('Apakah Anda yakin ingin menghapus item "' + name + '"?');
}
</script>
</head>
<body>
<div class="wrapper">
    <header class="main-header">
        <div class="header-content">
            <h1 class="logo">Gudang Beras</h1>
            <nav class="user-nav">
                <span>Halo, **<?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>**</span>
                <a href="logout.php" class="btn-logout" title="Logout">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>
    </header>
    
    <main class="container">
        <div class="controls-bar">
            <form method="get" class="search-form">
                <input type="text" name="q" placeholder="Cari Nama atau Deskripsi Beras..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-search" title="Cari">
                    <i class="fa fa-search"></i>
                </button>
                <?php if ($search !== ''): ?>
                    <button type="button" class="btn btn-reset" onclick="window.location.href='index.php'" title="Reset Pencarian">
                        <i class="fa fa-times"></i> Reset
                    </button>
                <?php endif; ?>
            </form>

            <a href="create.php" class="btn btn-primary btn-add">
                <i class="fa fa-plus"></i> Tambah Data Baru
            </a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Beras</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Qty (kg)</th>
                        <th class="text-right">Harga/1kg</th>
                        <th class="text-center">Pengaturan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($items) === 0): ?>
                        <tr><td colspan="6" class="text-center">Tidak ada data yang ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach($items as $it): ?>
                            <tr>
                                <td><?= (int)$it['id'] ?></td>
                                <td class="item-name"><?= htmlspecialchars($it['name']) ?></td>
                                <td><?= htmlspecialchars(substr($it['description'], 0, 100)) . (strlen($it['description']) > 100 ? '...' : '') ?></td>
                                <td class="text-center"><?= (int)$it['quantity'] ?></td>
                                <td class="text-right">Rp <?= number_format($it['price'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?= $it['id'] ?>" class="btn-action btn-edit" title="Edit">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                        <a href="delete.php?id=<?= $it['id'] ?>"
                                           class="btn-action btn-delete"
                                           title="Hapus"
                                           onclick="return confirmDelete('<?= addslashes(htmlspecialchars($it['name'])) ?>')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>