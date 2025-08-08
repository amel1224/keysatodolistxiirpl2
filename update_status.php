<?php
include 'koneksi.php';
$id = $_POST['id'];
$status = isset($_POST['status']) ? 1 : 0;
$conn->query("UPDATE tugas SET status=$status WHERE id=$id");
header("Location: tugas.php");
exit;
?>