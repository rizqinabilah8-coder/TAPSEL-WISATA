<?php
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "<h2>Hash untuk password: <code>$password</code></h2>";
echo "<p><strong>Salin ini ke phpMyAdmin:</strong></p>";
echo "<textarea rows='3' cols='80'>" . $hash . "</textarea>";
echo "<p>✅ Sekarang ganti password di tabel <code>users</code> dengan hash di atas.</p>";
?>