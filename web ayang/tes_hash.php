<?php
$pw_asli = "akuganteng"; // ganti dengan password yang kamu inginkan
$hash_baru = password_hash($pw_asli, PASSWORD_DEFAULT);

echo "Password asli: " . $pw_asli . "<br>";
echo "Hash baru: " . $hash_baru . "<br>";
echo "Panjang karakter: " . strlen($hash_baru) . "<br>";
echo "Cocok?: " . (password_verify($pw_asli, $hash_baru) ? "YA" : "TIDAK");