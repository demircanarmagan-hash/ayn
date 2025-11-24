<?php
// api/add_comment.php - Yeni bir yorumu veritabanına ekler.
// GÜNCELLEME: Moderasyon sistemi eklendi.
// GÜNCELLEME 2: Onaylanan yorumlar için itiraf sahibine 'notifications' tablosuna kayıt ekler.
// GÜNCELLEME 3: 5651 Sayılı Kanun gereği işlem loglaması (access_logs) eklendi.
// GÜNCELLEME 4: SPAM KORUMASI EKLENDİ (Aynı yorumu tekrar tekrar göndermeyi engeller).

header('Content-Type: application/json');
require_once '../includes/init.php'; // Oturum ve $pdo
require_once '../includes/functions.php'; // check_for_banned_words()

if (!$user_is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'Yorum yapmak için giriş yapmalısınız.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$confession_id = isset($data['confession_id']) ? (int)$data['confession_id'] : 0;
$content = isset($data['comment']) ? trim($data['comment']) : '';
$is_anonymous = isset($data['is_anonymous']) && $data['is_anonymous'] === true;

if (empty($confession_id) || empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Eksik bilgi.']);
    exit;
}

// --- SPAM KORUMASI (YENİ) ---
// Kullanıcı son 60 saniye içinde AYNI itirafa AYNI yorumu göndermiş mi?
try {
    $spamStmt = $pdo->prepare("
        SELECT id 
        FROM comments 
        WHERE user_id = :user_id 
          AND confession_id = :confession_id 
          AND content = :content 
          AND created_at > (NOW() - INTERVAL 60 SECOND)
        LIMIT 1
    ");
    $spamStmt->execute([
        'user_id' => $current_user_id,
        'confession_id' => $confession_id,
        'content' => $content
    ]);
    
    if ($spamStmt->fetch()) {
        // Zaten eklenmiş, spam yapma!
        echo json_encode(['success' => false, 'message' => 'Bu yorumu az önce gönderdiniz. Lütfen bekleyin.']);
        exit;
    }
} catch (Exception $e) {
    // Spam kontrolü hatası işlemi durdurmasın, devam et.
}
// ----------------------------

$username_to_post = $is_anonymous ? 'Anonim' : $current_username;

// --- MODERASYON KONTROLÜ ---
$is_banned = check_for_banned_words($content, $pdo);
$status = $is_banned ? 'pending' : 'approved';
// ----------------------------------

$confession_author_id = null; // Bildirim göndermek için itiraf sahibinin ID'si

try {
    $pdo->beginTransaction();

    // Yorumu ekle
    $stmt_insert = $pdo->prepare(
        "INSERT INTO comments (confession_id, user_id, username, content, status) VALUES (:confession_id, :user_id, :username, :content, :status)"
    );
    $stmt_insert->execute([
        'confession_id' => $confession_id,
        'user_id' => $current_user_id,
        'username' => $username_to_post,
        'content' => $content,
        'status' => $status
    ]);
    $last_comment_id = $pdo->lastInsertId();

    // Sadece onaylanan yorumlarda sayacı artır
    if ($status === 'approved') {
        $stmt_update = $pdo->prepare("UPDATE confessions SET comments = comments + 1 WHERE id = :confession_id");
        $stmt_update->execute(['confession_id' => $confession_id]);
    }
    
    // --- 5651 LOGLAMA ---
    try {
        // IP adresini al
        $log_ip = '';
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) $log_ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) $log_ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        else $log_ip = $_SERVER['REMOTE_ADDR'];

        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        $logStmt = $pdo->prepare("INSERT INTO access_logs (user_id, action_type, ip_address, user_agent) VALUES (?, 'post_comment', ?, ?)");
        $logStmt->execute([(int)$current_user_id, $log_ip, $userAgent]);
    } catch (Exception $e) {
        error_log("Comment Log Insert Error: " . $e->getMessage());
    }
    // ---------------------------

    $pdo->commit();
    
    // Geriye gönderilecek yorum bilgisini hazırla
    $new_comment_data = [
        'username' => htmlspecialchars($username_to_post),
        'content' => nl2br(htmlspecialchars($content)),
        'time_ago' => 'az önce'
    ];

    if ($status === 'pending') {
        echo json_encode([
            'success' => true, 
            'status' => 'pending', 
            'message' => 'Yorumun alındı ve yönetici onayı için bekliyor.'
        ]);
    } else {
         echo json_encode([
            'success' => true, 
            'status' => 'approved',
            'comment' => $new_comment_data,
            'message' => 'Yorumun başarıyla eklendi!'
        ]);
    }
    
    // === BİLDİRİM SİSTEMİ TETİKLEYİCİSİ ===
    if ($status === 'approved') {
        try {
            // 1. İtirafın sahibini bul
            $authorStmt = $pdo->prepare("SELECT user_id FROM confessions WHERE id = :cid LIMIT 1");
            $authorStmt->execute(['cid' => $confession_id]);
            $confession_author_id = $authorStmt->fetchColumn();

            // 2. Kendi kendine yorum yapmıyorsa bildirim gönder
            if ($confession_author_id && $confession_author_id != $current_user_id) {
                
                $notification_message = htmlspecialchars($username_to_post) . ", itirafına yorum yaptı.";
                $notification_link = "view_confession.php?id=" . $confession_id . "#comment-" . $last_comment_id;

                $notifyStmt = $pdo->prepare(
                    "INSERT INTO notifications (user_id, type, message, link) VALUES (:user_id, 'comment', :message, :link)"
                );
                $notifyStmt->execute([
                    'user_id' => $confession_author_id,
                    'message' => $notification_message,
                    'link' => $notification_link
                ]);
            }

        } catch (Exception $e) {
            error_log("Bildirim oluşturma hatası (add_comment.php): " . $e->getMessage());
        }
    }
    // === BİLDİRİM SİSTEMİ SONU ===


} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası.']);
}
?>