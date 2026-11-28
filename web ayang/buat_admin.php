<?php
include 'koneksi.php';

$nama     = "Admin Nemora";
$email    = "admin@nemora.com"; // ganti jika ingin email lain
$password = "akuganteng";         // ganti dengan password pilihanmu
$role     = "admin";

$hash = password_hash($password, PASSWORD_DEFAULT);

// Hapus jika email admin sudah sempat ada agar tidak duplikat
$del = mysqli_prepare($koneksi, "DELETE FROM users WHERE email = ?");
mysqli_stmt_bind_param($del, "s", $email);
mysqli_stmt_execute($del);
mysqli_stmt_close($del);

$stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hash, $role);

if (mysqli_stmt_execute($stmt)) {
    echo "BERHASIL! Silakan login dengan Email: <b>$email</b> dan Password: <b>$password</b>";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
mysqli_stmt_close($stmt);