<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM tugas WHERE id=$id");
$tugas = $data->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $prioritas = $_POST['prioritas'];
    $tanggal = $_POST['tanggal'];

    $today = date("Y-m-d");
    if (strtotime($tanggal) <= strtotime($today)) {
        echo "<script>alert('Deadline harus lebih dari hari ini!');</script>";
    } else {
        $stmt = $conn->prepare("UPDATE tugas SET nama_tugas=?, deskripsi=?, prioritas=?, tanggal_deadline=? WHERE id=?");
        $stmt->bind_param("ssssi", $nama, $deskripsi, $prioritas, $tanggal, $id);
        $stmt->execute();
        header("Location: tugas.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: white;">
<div class="container mt-5">
    <h3 class="mb-4">Edit Tugas</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Tugas</label>
            <input type="text" name="nama" class="form-control" value="<?= $tugas['nama_tugas'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"><?= $tugas['deskripsi'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>Prioritas</label>
            <select name="prioritas" class="form-control" required>
                <option <?= $tugas['prioritas'] == 'Penting Mendesak' ? 'selected' : '' ?>>Penting Mendesak</option>
                <option <?= $tugas['prioritas'] == 'Penting Tidak Mendesak' ? 'selected' : '' ?>>Penting Tidak Mendesak</option>
                <option <?= $tugas['prioritas'] == 'Tidak Penting Mendesak' ? 'selected' : '' ?>>Tidak Penting Mendesak</option>
                <option <?= $tugas['prioritas'] == 'Tidak Penting Tidak Mendesak' ? 'selected' : '' ?>>Tidak Penting Tidak Mendesak</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Deadline Tugas</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $tugas['tanggal_deadline'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="tugas.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>