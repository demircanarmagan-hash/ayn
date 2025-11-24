<?php
// api/mark_helpful.php - Yorumları "Faydalı" olarak işaretleme/kaldırma
header('Content-Type: application/json');
require_once '../includes/init.php';

// 1. Giriş Kontrolü
if (!$user_is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'Oy vermek için giriş yapmalısınız.']);
    exit;
}

// 2. Veriyi Al
$data = json_decode(file_get_contents('php://input'), true);
$comment_id = isset($data['comment_id']) ? (int)$data['comment_id'] : 0;

if (!$comment_id) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz yorum ID.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 3. Daha önce oy vermiş mi kontrol et
    $stmtCheck = $pdo->prepare("SELECT id FROM comment_helpful_votes WHERE user_id = ? AND comment_id = ?");
    $stmtCheck->execute([$current_user_id, $comment_id]);
    $existingVote = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    $isHelpful = false; // Son durum (Faydalı mı, değil mi?)
    $delta = 0; // Puan değişimi (+1 veya -1)

    if ($existingVote) {
        // Zaten oy vermiş -> Oyu Kaldır (Toggle mantığı)
        $stmtDel = $pdo->prepare("DELETE FROM comment_helpful_votes WHERE id = ?");
        $stmtDel->execute([$existingVote['id']]);
        $delta = -1;
        $isHelpful = false;
    } else {
        // Hiç oy vermemiş -> Oy Ekle
        $stmtAdd = $pdo->prepare("INSERT INTO comment_helpful_votes (user_id, comment_id) VALUES (?, ?)");
        $stmtAdd->execute([$current_user_id, $comment_id]);
        $delta = 1;
        $isHelpful = true;
        
        // İsterseniz burada yorum sahibine bildirim veya karma puanı gönderebilirsiniz
        // Örn: Yorum sahibine +1 Karma (Kendi yorumu değilse)
        // ...
    }

    // 4. Yorumun toplam puanını güncelle
    // helpful_count asla 0'ın altına düşmemeli (GREATEST)
    if ($delta == 1) {
        $stmtUpdate = $pdo->prepare("UPDATE comments SET helpful_count = helpful_count + 1 WHERE id = ?");
    } else {
        $stmtUpdate = $pdo->prepare("UPDATE comments SET helpful_count = GREATEST(helpful_count - 1, 0) WHERE id = ?");
    }
    $stmtUpdate->execute([$comment_id]);

    // 5. Yeni güncel sayıyı al (Frontend'i güncellemek için)
    $stmtCount = $pdo->prepare("SELECT helpful_count FROM comments WHERE id = ?");
    $stmtCount->execute([$comment_id]);
    $newCount = $stmtCount->fetchColumn();

    $pdo->commit();

    echo json_encode([
        'success' => true, 
        'is_helpful' => $isHelpful, 
        'new_count' => $newCount
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log("Faydalı yorum hatası: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Bir hata oluştu.']);
}
?>