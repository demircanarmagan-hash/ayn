<?php
// api/get_deleted_content.php - Silinen hesapların içerik arşivini listeler.
header('Content-Type: application/json');
require_once '../includes/init.php';

if (!$user_is_logged_in || !$is_admin) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

try {
    $stmt = $pdo->query("SELECT * FROM deleted_content_log ORDER BY deleted_at DESC LIMIT 100");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($items as &$item) {
        $item['deleted_date_formatted'] = date('d.m.Y H:i', strtotime($item['deleted_at']));
        $item['original_date_formatted'] = date('d.m.Y', strtotime($item['original_created_at']));
    }

    echo json_encode(['success' => true, 'items' => $items]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Hata: ' . $e->getMessage()]);
}
?>