<?php
// api/get_users.php
// Yönetim paneli için tüm kullanıcıları çeker.
// GÜNCELLEME: 'karma' sütunu sorguya eklendi.

header('Content-Type: application/json');
require_once '../includes/init.php'; // $pdo, $is_admin

// Sadece adminlerin erişebilmesini sağla
if (!$user_is_logged_in || !$is_admin) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

try {
    // DÜZELTME: 'status' ve 'email' kaldırıldı, 'is_banned', 'ban_until', 'last_ip' ve 'karma' seçildi
    $stmt = $pdo->prepare("
        SELECT id, username, role, is_banned, ban_until, created_at, last_ip, karma 
        FROM users 
        WHERE id != :admin_id
        ORDER BY created_at DESC
    ");
    $stmt->execute(['admin_id' => $current_user_id]); // Kendi kendini banlama diye
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Sayaçları da bu API'de hesaplayalım (daha verimli)
    $pending_conf_count = $pdo->query("SELECT COUNT(id) FROM confessions WHERE status = 'pending'")->fetchColumn();
    $pending_comm_count = $pdo->query("SELECT COUNT(id) FROM comments WHERE status = 'pending'")->fetchColumn();
    $counts['pending'] = (int)$pending_conf_count + (int)$pending_comm_count;
    
    // DÜZELTME: Rapor sayacı eklendi
    $reported_count = $pdo->query("SELECT COUNT(id) FROM reports")->fetchColumn();
    $counts['reported'] = (int)$reported_count;
    
    $counts['users'] = $pdo->query("SELECT COUNT(id) FROM users")->fetchColumn();

    echo json_encode(['success' => true, 'users' => $users, 'counts' => $counts]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>