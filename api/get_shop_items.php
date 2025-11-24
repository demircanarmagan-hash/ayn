<?php
// api/get_shop_items.php
// Yönetim paneli için tüm mağaza ürünlerini çeker.

header('Content-Type: application/json');
require_once '../includes/init.php'; // $pdo, $is_admin

// Sadece adminlerin erişebilmesini sağla
if (!$user_is_logged_in || !$is_admin) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

try {
    // Tüm ürünleri çek
    $stmt = $pdo->prepare("
        SELECT id, name, description, price, type, icon_svg, karma_value 
        FROM shop_items 
        ORDER BY type, price
    ");
    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'items' => $items]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>