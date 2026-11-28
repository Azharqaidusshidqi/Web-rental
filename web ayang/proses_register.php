<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = 'user';

    if ($nama === '' || $email === '' || $password === '') {
        echo "<script>alert('Semua kolom wajib diisi!'); window.location.href='register.php';</script>";
        exit;
    }

    // Cek apakah email sudah terdaftar
    $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($cek, "s", $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        mysqli_stmt_close($cek);
        echo "<script>alert('Email sudah terdaftar, silakan gunakan email lain atau login.'); window.location.href='register.php';</script>";
        exit;
    }
    mysqli_stmt_close($cek);

    // Hash password sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hashed_password, $role);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='login.html';</script>";
    } else {
        echo "Gagal mendaftar: " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt);
}
?>