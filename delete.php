<?php
require 'config.php';
require 'functions.php';

if (!is_logged_in()) redirect('login.php');

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

redirect('index.php');
?>