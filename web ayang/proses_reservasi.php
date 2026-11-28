<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['nama'] ?? '');
    $rental_date   = trim($_POST['tanggal_sewa'] ?? '');
    $dress_piece   = trim($_POST['item_name'] ?? '');
    $instagram     = trim($_POST['instagram'] ?? '');

    if ($customer_name === '' || $rental_date === '' || $dress_piece === '' || $instagram === '') {
        echo "<script>alert('Mohon lengkapi semua data reservasi terlebih dahulu.'); window.location.href='index.php#visit-atelier';</script>";
        exit;
    }

    // Format tanggal aman & hitung estimasi kembali (+3 hari)
    $timestamp  = strtotime($rental_date);
    if ($timestamp === false) {
        echo "<script>alert('Format tanggal sewa tidak valid.'); window.location.href='index.php#visit-atelier';</script>";
        exit;
    }

    $rental_start = date('Y-m-d', $timestamp);
    $rental_end   = date('Y-m-d', strtotime('+3 days', $timestamp));
    $client_tag   = isset($_SESSION['user_id']) ? 'Member Inquiry' : 'Web Inquiry';

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO reservations (customer_name, client_tag, instagram, dress_piece, rental_start, rental_end, rental_note, status)
         VALUES (?, ?, ?, ?, ?, ?, '3 Days Minimum Rental', 'Pending')"
    );

    if (!$stmt) {
        die("Query gagal disiapkan: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param($stmt, "ssssss", $customer_name, $client_tag, $instagram, $dress_piece, $rental_start, $rental_end);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Reservasi berhasil tersimpan! Tim Nemora Atelier akan segera menghubungi Anda.'); window.location.href='index.php#visit-atelier';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan reservasi ke database.'); window.location.href='index.php#visit-atelier';</script>";
    }

    mysqli_stmt_close($stmt);
} else {
    header("Location: index.php#visit-atelier");
    exit;
}