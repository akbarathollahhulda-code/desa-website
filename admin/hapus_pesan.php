<?php
include '../includes/config.php';
$id = $_GET['id'];
$conn->query("DELETE FROM admin_pesan WHERE id=$id");
header("Location: pesan.php");
