<?php
// api/manage_user.php
// Adminin "Yasakla", "Admin Yap" gibi kullanıcı eylemlerini işler.
// GÜNCELLEME: 'update_karma' eylemi eklendi.

header('Content-Type: application/json');
require_once '../includes/init.php'; // $pdo, $is_admin

// Sadece adminlerin erişebilmesini sağla
if (!$user_is_logged_in || !$is_admin) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

// Sadece POST isteklerini kabul et
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek metodu.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$action = $data['action'] ?? null;
$user_id = $data['user_id'] ?? null;

if (!$action) {
    echo json_encode(['success' => false, 'message' => 'Eylem (action) eksik.']);
    exit;
}

try {
    // 'update_karma' eylemi $user_id gerektirir, ancak 'create' (ürün) gerektirmez.
    if (in_array($action, ['ban', 'unban', 'make_admin', 'remove_admin', 'delete', 'update_karma']) && !$user_id) {
        echo json_encode(['success' => false, 'message' => 'Kullanıcı ID (user_id) eksik.']);
        exit;
    }

    // Kendi kendini silmesini/yasaklamasını engelle
    if ($user_id && $user_id == $current_user_id) {
         echo json_encode(['success' => false, 'message' => 'Kendi üzerinizde işlem yapamazsınız.']);
        exit;
    }

    $pdo->beginTransaction();

    switch ($action) {
        case 'ban':
            $stmt = $pdo->prepare("UPDATE users SET is_banned = 1, ban_until = NULL WHERE id = :id");
            $stmt->execute(['id' => $user_id]);
            break;
        case 'unban':
            $stmt = $pdo->prepare("UPDATE users SET is_banned = 0, ban_until = NULL WHERE id = :id");
            $stmt->execute(['id' => $user_id]);
            break;
        case 'make_admin':
            $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = :id");
            $stmt->execute(['id' => $user_id]);
            break;
        case 'remove_admin':
            $stmt = $pdo->prepare("UPDATE users SET role = 'user' WHERE id = :id");
            $stmt->execute(['id' => $user_id]);
            break;
        case 'delete':
            // Kullanıcıyı silmek, ilişkili tüm içeriği (itiraflar, yorumlar) de siler
            $pdo->prepare("DELETE FROM confessions WHERE user_id = :id")->execute(['id' => $user_id]);
            $pdo->prepare("DELETE FROM comments WHERE user_id = :id")->execute(['id' => $user_id]);
            $pdo->prepare("DELETE FROM post_likes WHERE user_id = :id")->execute(['id' => $user_id]);
            //...
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute(['id' => $user_id]);
            break;
            
        // YENİ EYLEM: KARMA GÜNCELLEME
        case 'update_karma':
            if (!isset($data['karma']) || !is_numeric($data['karma'])) {
                throw new Exception("Geçersiz veya eksik 'karma' değeri.");
            }
            $new_karma = (int)$data['karma'];
            $stmt = $pdo->prepare("UPDATE users SET karma = :karma WHERE id = :id");
            $stmt->execute(['karma' => $new_karma, 'id' => $user_id]);
            break;
            
        default:
            throw new Exception('Geçersiz eylem.');
    }
    
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'İşlem başarılı.']);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Genel hata: ' . $e->getMessage()]);
}
?>