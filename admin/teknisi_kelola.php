<?php
session_start();
if (!isset($_SESSION['admin'])) {
   header('location:login.php');
   exit;
}

include '../koneksi.php';

$query = "SELECT * FROM teknisi ORDER BY id_teknisi DESC";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Teknisi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Kelola Teknisi</h1>
            <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>

        <div class="mb-3">
            <a href="teknisi_tambah.php" class="btn btn-primary">+ Tambah Teknisi Baru</a>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Teknisi</th>
                            <th>Username</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['id_teknisi'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_teknisi']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td>";
                                echo "<a href='teknisi_edit.php?id=" . $row['id_teknisi'] . "' class='btn btn-warning btn-sm'>Edit</a> ";
                                echo "<a href='teknisi_hapus.php?id=" . $row['id_teknisi'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Menghapus teknisi juga akan menghapus data booking terkait. Lanjutkan?\")'>Hapus</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>Belum ada data teknisi.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
