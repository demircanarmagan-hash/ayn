<?php
// api/delete_account.php
// GÜNCELLEME: Hesap silinmeden önce içerikler 'deleted_content_log' tablosuna arşivlenir.
// GÜNCELLEME: 'delete_account' eylemi 'access_logs' tablosuna işlenir.

header('Content-Type: application/json');
require_once '../includes/init.php';

if (!$user_is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'Oturum açmanız gerekiyor.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$password = $data['password'] ?? '';

if (empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Güvenlik için şifrenizi girmelisiniz.']);
    exit;
}

try {
    // 1. Şifre Doğrulama
    $stmt = $pdo->prepare("SELECT username, password FROM users WHERE id = ?");
    $stmt->execute([$current_user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Şifre yanlış.']);
        exit;
    }
    
    $username = $user['username'];

    $pdo->beginTransaction();

    // --- A. İÇERİK ARŞİVLEME (YENİ) ---
    // Kullanıcı silinmeden önce, ne yazmış ne çizmiş hepsini arşiv tablosuna kopyala.
    
    // 1. İtirafları Arşivle
    $stmtConf = $pdo->prepare("SELECT content, created_at FROM confessions WHERE user_id = ?");
    $stmtConf->execute([$current_user_id]);
    $confessions = $stmtConf->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($confessions)) {
        $archiveStmt = $pdo->prepare("INSERT INTO deleted_content_log (original_user_id, username, content_type, content, original_created_at) VALUES (?, ?, 'confession', ?, ?)");
        foreach ($confessions as $conf) {
            $archiveStmt->execute([$current_user_id, $username, $conf['content'], $conf['created_at']]);
        }
    }

    // 2. Yorumları Arşivle
    $stmtComm = $pdo->prepare("SELECT content, created_at FROM comments WHERE user_id = ?");
    $stmtComm->execute([$current_user_id]);
    $comments = $stmtComm->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($comments)) {
        $archiveStmt = $pdo->prepare("INSERT INTO deleted_content_log (original_user_id, username, content_type, content, original_created_at) VALUES (?, ?, 'comment', ?, ?)");
        foreach ($comments as $comm) {
            $archiveStmt->execute([$current_user_id, $username, $comm['content'], $comm['created_at']]);
        }
    }
    // ----------------------------------

    // --- B. LOGLAMA (5651) ---
    try {
        $log_ip = '';
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) $log_ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) $log_ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        else $log_ip = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        // 'delete_account' eylemi olarak kaydet
        $logStmt = $pdo->prepare("INSERT INTO access_logs (user_id, action_type, ip_address, user_agent) VALUES (?, 'delete_account', ?, ?)");
        $logStmt->execute([(int)$current_user_id, $log_ip, $userAgent]);
    } catch (Exception $e) {
        // Log hatası işlemi durdurmasın
    }
    // -------------------------

    // --- C. TEMİZLİK VE SİLME ---
    
    // İlişkili verileri temizle
    $tables = ['confessions', 'comments', 'post_likes', 'user_inventory', 'support_tickets', 'ticket_replies'];
    foreach ($tables as $table) {
        $pdo->prepare("DELETE FROM $table WHERE user_id = ?")->execute([$current_user_id]);
    }
    
    // Bildirimleri temizle
    try {
         $pdo->prepare("DELETE FROM notifications WHERE user_id = ? OR actor_user_id = ?")->execute([$current_user_id, $current_user_id]);
    } catch (PDOException $e) {
         $pdo->prepare("DELETE FROM notifications WHERE user_id = ?")->execute([$current_user_id]);
    }

    // Access logları anonimleştir (Silme! user_id'yi NULL veya 0 yap)
    try {
        $pdo->prepare("UPDATE access_logs SET user_id = NULL WHERE user_id = ?")->execute([$current_user_id]);
    } catch (Exception $e) {
        $pdo->prepare("UPDATE access_logs SET user_id = 0 WHERE user_id = ?")->execute([$current_user_id]);
    }

    // Ve son olarak kullanıcıyı sil
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$current_user_id]);

    $pdo->commit();

    // Çıkış yap
    session_destroy();
    if (isset($_SERVER['HTTP_COOKIE'])) {
        $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
        foreach($cookies as $cookie) {
            $parts = explode('=', $cookie);
            $name = trim($parts[0]);
            setcookie($name, '', time()-1000);
            setcookie($name, '', time()-1000, '/');
        }
    }

    echo json_encode(['success' => true, 'message' => 'Hesabınız silindi.']);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log("Hesap silme hatası: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Bir hata oluştu.']);
}
?>