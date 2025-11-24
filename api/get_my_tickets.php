<?php
// api/get_my_tickets.php
// Giriş yapmış kullanıcının tüm biletlerini ve yanıtlarını çeker.

header('Content-Type: application/json');
require_once '../includes/init.php'; // $pdo, $user_is_logged_in, $current_user_id

if (!$user_is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'Biletleri görmek için giriş yapmalısınız.']);
    exit;
}

try {
    // 1. Adım: Kullanıcıya ait tüm ana biletleri çek
    $stmt_tickets = $pdo->prepare("
        SELECT * FROM support_tickets 
        WHERE user_id = ? 
        ORDER BY updated_at DESC
    ");
    $stmt_tickets->execute([$current_user_id]);
    $tickets = $stmt_tickets->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($tickets)) {
        // Kullanıcının hiç bileti yoksa boş dizi döndür
        echo json_encode(['success' => true, 'tickets' => []]);
        exit;
    }

    // 2. Adım: Tüm bilet ID'lerini topla
    $ticket_ids = array_map(function($t) { return $t['id']; }, $tickets);
    
    // 3. Adım: Tüm bu biletlere ait TÜM yanıtları TEK BİR SORGUDAYla çek
    // '?' placeholder'larını hazırla (örn: ?,?,?)
    $placeholders = implode(',', array_fill(0, count($ticket_ids), '?'));
    
    $stmt_replies = $pdo->prepare("
        SELECT * FROM ticket_replies 
        WHERE ticket_id IN ($placeholders) 
        ORDER BY created_at ASC
    ");
    $stmt_replies->execute($ticket_ids);
    $all_replies = $stmt_replies->fetchAll(PDO::FETCH_ASSOC);
    
    // 4. Adım: Yanıtları bilet ID'lerine göre grupla
    $replies_by_ticket = [];
    foreach ($all_replies as $reply) {
        $replies_by_ticket[$reply['ticket_id']][] = $reply;
    }
    
    // 5. Adım: Yanıtları ana bilet dizisine ekle
    foreach ($tickets as &$ticket) {
        $ticket['replies'] = $replies_by_ticket[$ticket['id']] ?? [];
    }
    unset($ticket); // Referansı temizle

    echo json_encode(['success' => true, 'tickets' => $tickets]);

} catch (PDOException $e) {
    error_log("Biletleri getirme hatası (get_my_tickets.php): " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: Biletler yüklenemedi.']);
}
?>