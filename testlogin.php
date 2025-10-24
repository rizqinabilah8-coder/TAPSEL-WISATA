<?php
include 'includes/db.php';

// Cek koneksi
echo "✅ Koneksi database berhasil!<br>";

// Cek data user
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();
if ($users) {
    echo "✅ Ada " . count($users) . " akun admin:<br>";
    foreach ($users as $u) {
        echo "- " . $u['username'] . "<br>";
    }
} else {
    echo "❌ Tidak ada akun di tabel users!";
}
?>