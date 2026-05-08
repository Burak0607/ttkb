<?php
$dsn = 'mysql:dbname=ttkb;host=127.0.0.1;charset=utf8'; // localhost yerine IP ve karakter seti
$user = 'root';
$password = '';

try {
    $baglan = new PDO($dsn, $user, $password);
    // Hata raporlamayı aç (hız testi için önemli)
    $baglan->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Verileri her seferinde daha hızlı getirmesi için:
    $baglan->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'Bağlantı hatası: ' . $e->getMessage();
}
?>
