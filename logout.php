<?php
// logout.php - Kullanıcı oturumunu sonlandırır.
session_start();
session_unset();
session_destroy();

// === GÜNCELLEME: Çıkış yaparken "Beni Hatırla" çerezini de temizle ===
$secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
setcookie('remember_me', '', [
    'expires'  => time() - 3600, // Geçmiş bir tarih vererek çerezi sil
    'path'     => '/',
    'secure'   => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
// === GÜNCELLEME SONU ===

header('Location: login.php');
exit;
?>