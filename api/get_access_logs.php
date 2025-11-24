<?php
// api/get_access_logs.php - 5651 Loglarını listeler (Sadece Admin)

header('Content-Type: application/json');
require_once '../includes/init.php';
require_once '../includes/functions.php';

// Sadece admin erişebilir
if (!$user_is_logged_in || !$is_admin) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

try {
    // Logları çek (Kullanıcı adıyla birleştirerek)
    // Son 100 logu getiriyoruz (Performans için limitli)
    $stmt = $pdo->prepare("
        SELECT 
            al.id, 
            al.action_type, 
            al.ip_address, 
            al.user_agent, 
            al.created_at,
            u.username
        FROM access_logs al
        LEFT JOIN users u ON al.user_id = u.id
        ORDER BY al.created_at DESC
        LIMIT 100
    ");
    $stmt->execute();
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Tarih formatını düzenle
    foreach ($logs as &$log) {
        $log['time_ago'] = time_ago($log['created_at']);
        $log['formatted_date'] = date('d.m.Y H:i:s', strtotime($log['created_at']));
        
        // İşlem tiplerini Türkçeleştir
        switch ($log['action_type']) {
            case 'login': $log['action_label'] = 'Giriş Yapıldı'; break;
            case 'post_confession': $log['action_label'] = 'İtiraf Paylaşıldı'; break;
            case 'post_comment': $log['action_label'] = 'Yorum Yapıldı'; break;
            default: $log['action_label'] = $log['action_type'];
        }
    }

    echo json_encode(['success' => true, 'logs' => $logs]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>