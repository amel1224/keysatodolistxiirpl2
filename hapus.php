<?php
include 'koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM tugas WHERE id=$id");
header("Location: tugas.php");
exit;
?>