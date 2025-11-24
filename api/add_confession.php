<?php
// api/add_confession.php - Yeni itiraf ekleme + Arka Plan AI Kategorizasyon
// GÜNCELLEME: Detaylı Hata Ayıklama (Logging) Eklendi.

// 1. Adım: Çıktı tamponlamasını en başta başlat
ob_start();

header('Content-Type: application/json');
require_once '../includes/init.php'; // Oturum ve $pdo
require_once '../includes/functions.php'; // check_for_banned_words() ve verify_recaptcha()
require_once '../includes/tags.php'; // Etiket işleyici

// Debug Fonksiyonu
function log_debug($message) {
    $logFile = __DIR__ . '/ai_debug_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message" . PHP_EOL, FILE_APPEND);
}

// init.php'den gelen $user_is_logged_in değişkenini kontrol et.
if (!$user_is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'İtiraf göndermek için giriş yapmalısınız.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$content = isset($data['confession']) ? trim($data['confession']) : '';
$is_anonymous = isset($data['is_anonymous']) ? (bool)$data['is_anonymous'] : false;
$recaptcha_token = $data['recaptcha_token'] ?? ''; 

if (empty($content)) {
    echo json_encode(['success' => false, 'message' => 'İtiraf içeriği boş olamaz.']);
    exit;
}

// --- RECAPTCHA KONTROLÜ ---
if (function_exists('verify_recaptcha')) {
    $recaptcha_result = verify_recaptcha($recaptcha_token, 'submit_confession');
    if ($recaptcha_result !== true) {
        echo json_encode(['success' => false, 'message' => 'Güvenlik hatası: ' . $recaptcha_result]);
        exit;
    }
}
// ---------------------------------

// Anonim seçilmişse "Anonim", değilse oturumdaki kullanıcının adını kullan.
$username_to_post = $is_anonymous ? 'Anonim' : $current_username;

// --- MODERASYON KONTROLÜ ---
$is_banned = check_for_banned_words($content, $pdo);
$status = $is_banned ? 'pending' : 'approved';
// ----------------------------------

$json_response = null; 
$lastId = null; 
$karma_to_add = 0;

try {
    // 2. Adım: İtirafı veritabanına kaydet
    $stmt = $pdo->prepare(
        "INSERT INTO confessions (user_id, username, content, is_anonymous, status) VALUES (:user_id, :username, :content, :is_anonymous, :status)"
    );
    $stmt->execute([
        'user_id' => $current_user_id,
        'username' => $username_to_post,
        'content' => $content,
        'is_anonymous' => (int)$is_anonymous,
        'status' => $status
    ]);
    
    $lastId = $pdo->lastInsertId();
    log_debug("Yeni itiraf eklendi. ID: $lastId. İçerik uzunluğu: " . strlen($content));
    
    // --- 5651 LOGLAMA ---
    try {
        $log_ip = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $logStmt = $pdo->prepare("INSERT INTO access_logs (user_id, action_type, ip_address, user_agent) VALUES (?, 'post_confession', ?, ?)");
        $logStmt->execute([(int)$current_user_id, $log_ip, $userAgent]);
    } catch (Exception $e) {
        // Loglama hatası önemsiz
    }
    
    // 3. Adım: Yanıt hazırlama
    if ($status === 'pending') {
        $json_response = json_encode([
            'success' => true, 
            'id' => $lastId, 
            'status' => 'pending', 
            'message' => 'İtirafın alındı ve yönetici onayı için bekliyor.',
            'karma_earned' => 0 
        ]);
    } else {
        $karma_to_add = 5; 
        try {
            $karmaStmt = $pdo->prepare("UPDATE users SET karma = karma + :karma WHERE id = :user_id");
            $karmaStmt->execute([
                'karma' => $karma_to_add,
                'user_id' => $current_user_id
            ]);
        } catch (PDOException $e) {
            $karma_to_add = 0;
        }

        $json_response = json_encode([
            'success' => true, 
            'id' => $lastId, 
            'status' => 'approved',
            'message' => 'İtirafın başarıyla paylaşıldı!',
            'karma_earned' => $karma_to_add 
        ]);
    }

} catch (PDOException $e) {
    log_debug("DB Hatası: " . $e->getMessage());
    $json_response = json_encode(['success' => false, 'message' => 'Veritabanına kayıt sırasında bir hata oluştu.']);
}

// 4. Adım: Kullanıcıya yanıtı HEMEN gönder ve bağlantıyı kapat
if ($json_response) {
    echo $json_response;
    header('Content-Length: ' . ob_get_length());
    header('Connection: close');
    ob_end_flush();
    flush();
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    }
}

// ============================================================
// 5. ADIM: ARKA PLAN İŞLEMLERİ (Kullanıcıya yanıt gittikten sonra)
// ============================================================

// Zaman sınırını kaldır
ignore_user_abort(true);
set_time_limit(120); 

if ($lastId > 0 && !empty($content)) {
    
    log_debug("Arka plan işlemleri başladı. ID: $lastId");

    // A. Hashtag İşleme
    try {
        process_and_link_tags($pdo, $lastId, $content);
        log_debug("Hashtagler işlendi.");
    } catch (Exception $e) {
        log_debug("Hashtag hatası: " . $e->getMessage());
    }
    
    // B. AI Kategorizasyon
    try {
        $apiKey = "AIzaSyAgGklZHMwgcDM2o7OxGhzUBffwT5FPmJE"; // API Anahtarı
        
        // Kategori listesini netleştirelim
        $systemPrompt = "Sen bir içerik sınıflandırma asistanısın. Aşağıdaki metni oku ve şu kategorilerden EN UYGUN olan BİR tanesini seç: 'Aşk', 'Aile', 'İş Hayatı', 'Pişmanlık', 'Okul', 'Komik', 'Para', 'Sağlık', 'Dostluk', 'Diğer'. Cevap olarak sadece kategori ismini yaz. Başka hiçbir kelime veya noktalama işareti kullanma.";
        $prompt = "Metin: " . $content;

        if (!function_exists('callGeminiApi_Internal_Background')) {
            function callGeminiApi_Internal_Background($prompt, $systemInstruction, $apiKey) {
                $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key={$apiKey}";
                $payloadData = [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'systemInstruction' => ['parts' => [['text' => $systemInstruction]]]
                ];
                
                $payload = json_encode($payloadData);
                $ch = curl_init($apiUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                curl_setopt($ch, CURLOPT_TIMEOUT, 20); // 20 saniye zaman aşımı
                
                $response = curl_exec($ch);
                
                if (curl_errno($ch)) {
                    return 'Curl Hata: ' . curl_error($ch);
                }
                curl_close($ch);
                
                $result = json_decode($response, true);
                
                // Hata kontrolü
                if (isset($result['error'])) {
                    return 'API Hata: ' . $result['error']['message'];
                }

                $candidate = $result['candidates'][0] ?? null;
                $text = $candidate['content']['parts'][0]['text'] ?? null;
                
                if ($text) { 
                    return trim($text); 
                } else { 
                    return 'İçerik Yok'; 
                }
            }
        }

        log_debug("Gemini API çağrılıyor...");
        $category = callGeminiApi_Internal_Background($prompt, $systemPrompt, $apiKey);
        log_debug("Gemini Yanıtı: " . $category);

        // Geçerli bir kategori mi döndü?
        $valid_categories = ['Aşk', 'Aile', 'İş Hayatı', 'Pişmanlık', 'Okul', 'Komik', 'Para', 'Sağlık', 'Dostluk', 'Diğer'];
        
        // Yanıtın içinde geçerli kategorilerden biri var mı kontrol et (Büyük/küçük harf duyarsız)
        $matched_category = null;
        foreach ($valid_categories as $valid_cat) {
            if (mb_stripos($category, $valid_cat) !== false) {
                $matched_category = $valid_cat;
                break;
            }
        }

        if ($matched_category) {
            // PDO bağlantısını kontrol et, koptuysa yeniden bağlan (nadiren gerekir)
            try {
                $test = $pdo->query("SELECT 1");
            } catch (Exception $e) {
                require '../includes/db.php'; // Yeniden bağlan
            }

            $updateStmt = $pdo->prepare("UPDATE confessions SET ai_category = ? WHERE id = ?");
            $updateStmt->execute([$matched_category, $lastId]);
            log_debug("Kategori güncellendi: $matched_category");
        } else {
            log_debug("Geçersiz kategori veya hata: $category");
        }
        
    } catch (Exception $e) {
        log_debug("AI Genel Hata: " . $e->getMessage());
        error_log("Arka plan AI Hatası: " . $e->getMessage());
    }
} else {
    log_debug("İşlem yapılmadı. ID veya İçerik eksik.");
}
?>