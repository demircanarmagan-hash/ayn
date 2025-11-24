<?php
// api/get_support_tickets_admin.php
// Yöneticinin tüm destek biletlerini listelemesini sağlar.

header('Content-Type: application/json');
require_once '../includes/init.php'; // $pdo, $is_admin

// Sadece adminler erişebilir
if (!$user_is_logged_in || !$is_admin) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

try {
    // Tüm biletleri çek (En son güncellenen en üstte)
    $stmt = $pdo->prepare("
        SELECT st.*, u.username 
        FROM support_tickets st
        LEFT JOIN users u ON st.user_id = u.id
        ORDER BY 
            CASE WHEN st.status = 'open' THEN 0 ELSE 1 END, -- Açık biletler en üstte
            st.updated_at DESC
    ");
    $stmt->execute();
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Bilet ID'lerini topla
    $ticket_ids = array_column($tickets, 'id');
    
    $replies_by_ticket = [];
    
    if (!empty($ticket_ids)) {
        // Tüm biletlere ait yanıtları çek
        $placeholders = implode(',', array_fill(0, count($ticket_ids), '?'));
        $stmt_replies = $pdo->prepare("
            SELECT tr.*, 
                   CASE WHEN tr.user_id = 0 THEN 'Destek Ekibi' ELSE u.username END as replier_name
            FROM ticket_replies tr
            LEFT JOIN users u ON tr.user_id = u.id
            WHERE tr.ticket_id IN ($placeholders)
            ORDER BY tr.created_at ASC
        ");
        $stmt_replies->execute($ticket_ids);
        $all_replies = $stmt_replies->fetchAll(PDO::FETCH_ASSOC);
        
        // Yanıtları grupla
        foreach ($all_replies as $reply) {
            $replies_by_ticket[$reply['ticket_id']][] = $reply;
        }
    }
    
    // Yanıtları biletlere ekle
    foreach ($tickets as &$ticket) {
        $ticket['replies'] = $replies_by_ticket[$ticket['id']] ?? [];
    }
    unset($ticket);

    echo json_encode(['success' => true, 'tickets' => $tickets]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>