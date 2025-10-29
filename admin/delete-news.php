<?php
session_start();
include '../includes/config.php'; // ✅ perbaikan path include

if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}

// pastikan id valid
$id = intval($_GET['id']);
if ($id <= 0) {
  die("ID tidak valid!");
}

// jalankan query hapus
if ($conn->query("DELETE FROM news WHERE id=$id")) {
  header("Location: dashboard.php?msg=deleted");
  exit;
} else {
  echo "Error saat menghapus: " . $conn->error;
}
?>
