<?php
$hashed_password = '';
if (isset($_POST['password']) && !empty($_POST['password'])) {
    // Hash the password using the default algorithm (BCRYPT)
    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Hash Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 600px; }
        .hash-output { 
            word-wrap: break-word; 
            background-color: #e9ecef; 
            padding: 10px; 
            border-radius: 5px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card p-4">
            <h1 class="mb-4 text-center">Alat Bantu Hash Password</h1>
            <p>Gunakan alat ini untuk membuat hash password yang aman untuk database Anda. Ganti hash MD5 yang lama dengan hash baru yang dihasilkan di bawah ini.</p>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="password" class="form-label">Masukkan Password Baru:</label>
                    <input type="text" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Buat Hash</button>
            </form>

            <?php if ($hashed_password): ?>
                <div class="mt-4">
                    <h3 class="text-success">Hash Berhasil Dibuat:</h3>
                    <p>Salin teks di bawah ini dan tempelkan ke kolom 'password' di database Anda (misalnya, di tabel 'admin' atau 'teknisi').</p>
                    <div class="hash-output">
                        <?php echo htmlspecialchars($hashed_password); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
