<?php
// includes/init.php - TEMEL AYAR DOSYASI
// Hem kullanıcı oturumunu yönetir, "Beni Hatırla"yı kontrol eder, hem de SEO için temel değişkenleri ayarlar.
// GÜNCELLEME: Çevrimiçi kullanıcı sistemini beslemek için "last_seen" (son görülme) güncelleyici eklendi.
// GÜNCELLEME 2: CSRF Koruması eklendi.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- CSRF Koruması (Güvenlik) ---
// Oturum başlatıldıktan hemen sonra token yoksa oluşturuyoruz.
if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        // random_bytes hatası durumunda (eski PHP sürümleri için fallback)
        $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
    }
}

try {
    require_once __DIR__ . '/db.php'; // Veritabanı bağlantısı ($pdo)
} catch (Exception $e) {
    die("Veritabanı yüklenirken kritik bir hata oluştu: " . $e->getMessage());
}

// --- Sitenizin Ana Adresi (SEO için Gerekli) ---
$base_url = getenv('BASE_URL') ?: 'https://www.aynenn.com';

// --- Varsayılan SEO Ayarları ---
$page_title_default = 'Aynenn - İçini Dök, Rahatla!';
$meta_description_default = 'Anonim olarak itiraflarını paylaş, diğer insanların sırlarını keşfet. Aynenn, Türkiye\'nin en dürüst itiraf platformu.';

// --- Kullanıcı ve Admin Kontrolü (Başlangıç Değerleri) ---
$user_is_logged_in = false;
$current_user_id = null;
$current_username = null;
$is_admin = false;

// --- 1. ADIM: Normal Oturum (Session) Kontrolü ---
if (isset($_SESSION['user_id'])) {
    try {
        // GÜNCELLEME: Ban kontrolü için gerekli sütunları da çekiyoruz
        $stmt = $pdo->prepare("SELECT id, username, role, is_banned, ban_until FROM users WHERE id = :id");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // --- BAN KONTROLÜ (Session için) ---
            $is_banned = false;
            
            // 1. Kalıcı ban kontrolü
            if ((int)$user['is_banned'] === 1) {
                $is_banned = true;
            }
            // 2. Süreli ban kontrolü
            if (!empty($user['ban_until'])) {
                $now = new DateTime('now');
                $until = new DateTime($user['ban_until']);
                if ($until > $now) {
                    $is_banned = true;
                }
            }

            if ($is_banned) {
                // Kullanıcı yasaklıysa oturumu kapat ve yönlendir
                session_unset();
                session_destroy();
                header("Location: login.php?banned=1");
                exit;
            } 
            
            // Yasaklı değilse giriş yapmış say
            $user_is_logged_in = true;
            $current_user_id = $user['id'];
            $current_username = $user['username'];
            $is_admin = ($user['role'] === 'admin');
            
        } else {
            // Veritabanında kullanıcı bulunamazsa oturumu temizle.
            session_unset();
            session_destroy();
            // Ve "Beni Hatırla" çerezini de temizle (varsa)
            setcookie('remember_me', '', time() - 3600, "/", "", isset($_SERVER['HTTPS']), true);
        }
    } catch (PDOException $e) {
        error_log("init.php Session User Check Error: " . $e->getMessage());
        // Hata durumunda güvenli tarafta kal, çıkış yapmış say
        session_unset();
        session_destroy();
        setcookie('remember_me', '', time() - 3600, "/", "", isset($_SERVER['HTTPS']), true);
    }
}

// --- 2. ADIM: "Beni Hatırla" Çerez (Cookie) Kontrolü ---
// Eğer kullanıcı normal oturumla giriş yapmamışsa VE "Beni Hatırla" çerezi varsa:
if (!$user_is_logged_in && isset($_COOKIE['remember_me'])) {
    list($user_id_from_cookie, $token_from_cookie) = explode(':', $_COOKIE['remember_me'], 2);

    if ($user_id_from_cookie && $token_from_cookie) {
        try {
            // Çerezdeki ID'ye sahip kullanıcıyı ve token bilgilerini veritabanından çek
            // BAN DURUMUNU DA KONTROL ET (is_banned, ban_until)
            $stmt = $pdo->prepare("SELECT id, username, role, remember_token, token_expiry, is_banned, ban_until FROM users WHERE id = :id");
            $stmt->execute(['id' => $user_id_from_cookie]);
            $user_from_db = $stmt->fetch(PDO::FETCH_ASSOC);

            // Kullanıcı bulunduysa, token'ı varsa ve süresi dolmadıysa VE token eşleşiyorsa
            if ($user_from_db &&
                !empty($user_from_db['remember_token']) &&
                !empty($user_from_db['token_expiry']) &&
                strtotime($user_from_db['token_expiry']) > time() &&
                password_verify($token_from_cookie, $user_from_db['remember_token']) // Hashlenmiş token ile karşılaştır
            ) {
                
                // --- BAN KONTROLÜ (Cookie için) ---
                $is_banned = false;
                // 1. Kalıcı ban kontrolü
                if ((int)$user_from_db['is_banned'] === 1) {
                    $is_banned = true;
                }
                // 2. Süreli ban kontrolü
                if (!empty($user_from_db['ban_until'])) {
                    $now = new DateTime('now');
                    $until = new DateTime($user_from_db['ban_until']);
                    if ($until > $now) {
                        $is_banned = true;
                    }
                }

                if ($is_banned) {
                    // Kullanıcı yasaklıysa çerezi sil, oturum açma
                    setcookie('remember_me', '', time() - 3600, "/", "", isset($_SERVER['HTTPS']), true);
                } else {
                    // --- Başarılı Otomatik Giriş ---
                    session_regenerate_id(true); // Yeni oturum ID'si oluştur
                    $_SESSION['user_id'] = $user_from_db['id'];
                    $_SESSION['username'] = $user_from_db['username'];
                    $_SESSION['is_admin'] = ($user_from_db['role'] === 'admin');

                    // Bu scriptin geri kalanının kullanıcıyı giriş yapmış görmesi için değişkenleri güncelle
                    $user_is_logged_in = true;
                    $current_user_id = $user_from_db['id'];
                    $current_username = $user_from_db['username'];
                    $is_admin = ($user_from_db['role'] === 'admin');
                }

            } else {
                // Geçersiz veya süresi dolmuş token durumu
                // Tarayıcıdaki çerezi temizle
                setcookie('remember_me', '', time() - 3600, "/", "", isset($_SERVER['HTTPS']), true);
                // Veritabanındaki token'ı temizle (eğer kullanıcı hala varsa)
                if ($user_from_db) {
                    $updateStmt = $pdo->prepare("UPDATE users SET remember_token = NULL, token_expiry = NULL WHERE id = :id");
                    $updateStmt->execute(['id' => $user_id_from_cookie]);
                }
            }
        } catch (PDOException $e) {
            error_log("init.php Remember Me Check Error: " . $e->getMessage());
            // Hata durumunda çerezi temizle
            setcookie('remember_me', '', time() - 3600, "/", "", isset($_SERVER['HTTPS']), true);
        }
    } else {
        // Çerez formatı bozuksa temizle
        setcookie('remember_me', '', time() - 3600, "/", "", isset($_SERVER['HTTPS']), true);
    }
}


// === YENİ: ÇEVRİMİÇİ KULLANICI İZLEYİCİ ===
//
// Bu blok, giriş yapmış her kullanıcının 'last_seen' zaman damgasını
// her sayfa yüklemesinde günceller.
//
if ($user_is_logged_in && isset($current_user_id) && $pdo) {
    try {
        // Kullanıcının son görülme zamanını 'ŞİMDİ' olarak güncelle
        $stmt = $pdo->prepare("UPDATE users SET last_seen = NOW() WHERE id = ?");
        $stmt->execute([$current_user_id]);
    } catch (PDOException $e) {
        // Hata olursa sessiz kal, sayfanın çökmesini engelle
        // error_log("Failed to update last_seen for user $current_user_id: " . $e->getMessage());
    }
}
// === İZLEYİCİ SONU ===


// --- Aktif Sayfa Adı (footer.php'deki menü için) ---
// Bu kod artık kullanıcı giriş yapmış olsa da olmasa da doğru çalışacak
$page_name = basename($_SERVER['PHP_SELF']);
?>