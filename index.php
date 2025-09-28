<?php
require 'config.php';
require 'functions.php';

if (!is_logged_in()) redirect('login.php');

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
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
<html>
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<link rel="stylesheet" href="assets\css\style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>
function confirmDelete(name) {
  return confirm('Hapus item "' + name + '"?');
}
</script>
</head>
<body>
<div class="container">
  <header>
    <h2>Gudang Beras</h2>
    <div class="nav">
      <span>Hai, <?= htmlspecialchars($_SESSION['username']) ?></span> |
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <div class="controls">
  <form method="get" style="display:inline-block;">
    <input type="text" name="q" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
    <button type="button" onclick="window.location.href='index.php'">Reset</button>
  </form>
  <a href="create.php" class="btn btn-primary">
    <i class="fa fa-plus"></i> Tambah Data Baru
</a>
</div>

  <table>
    <thead>
      <tr><th>ID</th><th>Nama Beras</th><th>Deskripsi</th><th>Qty (kg)</th><th>Harga/1kg</th><th>Pengaturan</th></tr>
    </thead>
    <tbody>
      <?php if (count($items) === 0): ?>
        <tr><td colspan="6">Belum ada data.</td></tr>
      <?php else: ?>
        <?php foreach($items as $it): ?>
          <tr>
            <td><?= $it['id'] ?></td>
            <td><?= htmlspecialchars($it['name']) ?></td>
            <td><?= htmlspecialchars($it['description']) ?></td>
            <td><?= (int)$it['quantity'] ?></td>
            <td><?= number_format($it['price'], 2) ?></td>
           <td>
  <div class="action-buttons">
    <a href="edit.php?id=<?= $it['id'] ?>" class="btn btn-edit" title="Edit">
      <i class="fa fa-pen"></i>
    </a>
    <a href="delete.php?id=<?= $it['id'] ?>"
       class="btn btn-delete"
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
</body>
</html>