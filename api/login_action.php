<?php
// api/login_action.php — Kullanıcı giriş API'si (JSON).
// GÜNCELLEME: CSRF Koruması ve 5651 Sayılı Kanun için Loglama eklendi.

header('Content-Type: application/json');
require_once '../includes/db.php'; // $pdo

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// --- CSRF KONTROLÜ ---
if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'Güvenlik hatası (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.']);
    exit;
}
// ---------------------

function get_client_ip() {
    $keys = ['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','HTTP_CLIENT_IP','REMOTE_ADDR'];
    foreach ($keys as $k) { if (!empty($_SERVER[$k])) { $ip = trim(explode(',', $_SERVER[$k])[0]); return $ip; } }
    return null;
}

try {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($username === '' || $password === '') {
        echo json_encode(['success'=>false, 'message'=>'Kullanıcı adı ve şifre gerekli.']); exit;
    }

    // Kullanıcıyı çek
    // GÜNCELLEME: 'ban_until', 'ban_reason' sütunlarını da çekiyoruz
    $st = $pdo->prepare("SELECT id, username, password, role, is_banned, ban_until, ban_reason, remember_token, token_expiry FROM users WHERE username = ? LIMIT 1");
    $st->execute([$username]);
    $user = $st->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Ban kontrolleri — önce süreli banı kontrol et (daha açıklayıcı mesaj)
        $now = new DateTime('now');
        $until = !empty($user['ban_until']) ? new DateTime($user['ban_until']) : null;

        if ($until && $until > $now) {
            $when = $until->format('Y-m-d H:i');
            $reason = !empty($user['ban_reason']) ? (' Sebep: '.$user['ban_reason']) : '';
            echo json_encode(['success'=>false, 'message'=>"Hesabınız $when tarihine kadar engellenmiştir.$reason"]); exit;
        }
        if ((int)$user['is_banned'] === 1) {
            $reason = !empty($user['ban_reason']) ? (' Sebep: '.$user['ban_reason']) : '';
            echo json_encode(['success'=>false, 'message'=>"Hesabınız engellenmiş durumda.$reason"]); exit;
        }

        // Oturum
        session_regenerate_id(true); // Oturum sabitleme saldırılarına karşı ID yenile
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = ($user['role'] === 'admin');

        // Remember me
        if ($remember) {
            $token = bin2hex(random_bytes(32)); // Orijinal token (Cookie'ye gidecek)
            $hashed_token = password_hash($token, PASSWORD_DEFAULT); // Hash'lenmiş token (DB'ye gidecek)
            $expiry = (new DateTime('now'))->modify('+30 days')->format('Y-m-d H:i:s');
            
            // DÜZELTME: Veritabanına $token yerine $hashed_token kaydedilir.
            $upd = $pdo->prepare("UPDATE users SET remember_token = ?, token_expiry = ? WHERE id = ?");
            $upd->execute([$hashed_token, $expiry, (int)$user['id']]);
            
            $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
            
            // DÜZELTME: Cookie'ye $token'ın kendisi (hash'lenmemiş hali) kaydedilir.
            setcookie('remember_me', $user['id'] . ':' . $token, [
                'expires'  => time() + 60*60*24*30,
                'path'     => '/',
                'secure'   => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        // 5651 LOGLAMA VE IP GÜNCELLEME
        $ip = get_client_ip();
        if ($ip) {
            // 1. Kullanıcı tablosundaki son IP'yi güncelle (Hızlı erişim için)
            $pdo->prepare("UPDATE users SET last_ip = ? WHERE id = ?")->execute([$ip, (int)$user['id']]);
            
            // 2. YENİ: Access Logs tablosuna kayıt at (Yasal uyumluluk için tarihçe)
            try {
                $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
                // action_type 'login' olarak kaydedilir
                $logStmt = $pdo->prepare("INSERT INTO access_logs (user_id, action_type, ip_address, user_agent) VALUES (?, 'login', ?, ?)");
                $logStmt->execute([(int)$user['id'], $ip, $userAgent]);
            } catch (Exception $e) {
                // Loglama hatası oturumu engellememeli, sadece logla
                error_log("Login Log Insert Error: " . $e->getMessage());
            }
        }

        echo json_encode(['success'=>true]); exit;
    } else {
        echo json_encode(['success'=>false, 'message'=>'Kullanıcı adı veya şifre hatalı.']); exit;
    }
} catch (Throwable $e) {
    error_log('login_action error: ' . $e->getMessage());
    echo json_encode(['success'=>false, 'message'=>'Sunucu hatası. Lütfen tekrar deneyin.']); exit;
}
?>