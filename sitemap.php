<?php
// sitemap.php - Gelişmiş Dinamik Site Haritası
// İYİLEŞTİRMELER:
// 1. Eksik sayfalar (Rehber, Kategoriler, Mağaza, Status) eklendi.
// 2. Dinamik Kategori sayfaları (kategori.php?ad=...) eklendi.
// 3. Dinamik Etiket sayfaları (tag.php?slug=...) eklendi.
// 4. İtiraflar ve Blog yazıları için 'lastmod' (son değişiklik/oluşturma tarihi) eklendi.
// 5. Öncelik (priority) ve Değişim Sıklığı (changefreq) optimize edildi.

// 1. Adım: Çıktı tamponlamasını başlat
ob_start();

// 2. Adım: Gerekli dosyaları çağır
require_once 'includes/init.php';

// 3. Adım: Tampon temizliği (Olası boşluk hatalarını önler)
ob_clean();

// 4. Adım: Header ayarı
header('Content-Type: application/xml; charset=utf-8');

// 5. Adım: XML Başlangıcı
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$base_url_slash = rtrim($base_url, '/') . '/';

// --- A. STATİK SAYFALAR ---
// Tüm ana sayfaları bir dizi içinde tanımlayıp döngüyle basmak daha temiz ve yönetilebilir.
$pages = [
    ''                  => ['priority' => '1.0', 'freq' => 'daily'],   // Ana Sayfa
    'kesfet.php'        => ['priority' => '0.8', 'freq' => 'daily'],
    'duello.php'        => ['priority' => '0.8', 'freq' => 'daily'],   // Günlük değişiyor
    'kategoriler.php'   => ['priority' => '0.7', 'freq' => 'weekly'],
    'blog.php'          => ['priority' => '0.7', 'freq' => 'weekly'],
    'magaza.php'        => ['priority' => '0.6', 'freq' => 'weekly'],
    'rehber.php'        => ['priority' => '0.6', 'freq' => 'monthly'],
    'destek.php'        => ['priority' => '0.5', 'freq' => 'monthly'],
    'status.php'        => ['priority' => '0.3', 'freq' => 'daily'],   // Sistem durumu
    
    // Yasal Sayfalar (Daha düşük öncelik)
    'gizlilik-politikasi.php'  => ['priority' => '0.2', 'freq' => 'yearly'],
    'kullanim-kosullari.php'   => ['priority' => '0.2', 'freq' => 'yearly'],
    'kvkk-aydinlatma-metni.php'=> ['priority' => '0.2', 'freq' => 'yearly'],
    'cerez-politikasi.php'     => ['priority' => '0.2', 'freq' => 'yearly'],
    'icerik-kaldirma.php'      => ['priority' => '0.2', 'freq' => 'yearly'],
    'kunye.php'                => ['priority' => '0.2', 'freq' => 'yearly'],
];

foreach ($pages as $file => $meta) {
    echo "<url>\n";
    echo "    <loc>" . htmlspecialchars($base_url_slash . $file) . "</loc>\n";
    echo "    <priority>" . $meta['priority'] . "</priority>\n";
    echo "    <changefreq>" . $meta['freq'] . "</changefreq>\n";
    echo "</url>\n";
}

// --- B. DİNAMİK KATEGORİ SAYFALARI (YENİ) ---
// Veritabanında en az 1 onaylanmış itirafı olan kategorileri listeler.
try {
    $stmtCat = $pdo->query("
        SELECT DISTINCT ai_category 
        FROM confessions 
        WHERE status = 'approved' AND ai_category IS NOT NULL AND ai_category != ''
    ");
    while ($row = $stmtCat->fetch(PDO::FETCH_ASSOC)) {
        echo "<url>\n";
        echo "    <loc>" . htmlspecialchars($base_url_slash . "kategori.php?ad=" . urlencode($row['ai_category'])) . "</loc>\n";
        echo "    <priority>0.6</priority>\n";
        echo "    <changefreq>daily</changefreq>\n";
        echo "</url>\n";
    }
} catch (Exception $e) { /* Hata bastır */ }

// --- C. DİNAMİK ETİKET (HASHTAG) SAYFALARI (YENİ) ---
// Tags tablosundaki tüm etiketleri listeler.
try {
    $stmtTags = $pdo->query("SELECT slug FROM tags");
    while ($row = $stmtTags->fetch(PDO::FETCH_ASSOC)) {
        echo "<url>\n";
        echo "    <loc>" . htmlspecialchars($base_url_slash . "tag.php?slug=" . $row['slug']) . "</loc>\n";
        echo "    <priority>0.5</priority>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "</url>\n";
    }
} catch (Exception $e) { /* Hata bastır */ }

// --- D. İTİRAF DETAY SAYFALARI ---
// lastmod (tarih) bilgisi eklendi.
try {
    $stmtConf = $pdo->query("SELECT id, created_at FROM confessions WHERE status = 'approved' ORDER BY id DESC");
    while ($row = $stmtConf->fetch(PDO::FETCH_ASSOC)) {
        echo "<url>\n";
        echo "    <loc>" . htmlspecialchars($base_url_slash . "view_confession.php?id=" . $row['id']) . "</loc>\n";
        // Tarihi W3C formatına çevir (Google için uygun format)
        $dateW3C = date('Y-m-d\TH:i:sP', strtotime($row['created_at']));
        echo "    <lastmod>" . $dateW3C . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n"; 
        echo "    <priority>0.7</priority>\n";
        echo "</url>\n";
    }
} catch (Exception $e) { /* Hata bastır */ }

// --- E. BLOG YAZILARI ---
try {
    $stmtBlog = $pdo->query("SELECT id, created_at FROM blog_posts ORDER BY id DESC");
    while ($row = $stmtBlog->fetch(PDO::FETCH_ASSOC)) {
        echo "<url>\n";
        echo "    <loc>" . htmlspecialchars($base_url_slash . "blog_post.php?id=" . $row['id']) . "</loc>\n";
        $dateW3C = date('Y-m-d\TH:i:sP', strtotime($row['created_at']));
        echo "    <lastmod>" . $dateW3C . "</lastmod>\n";
        echo "    <changefreq>never</changefreq>\n"; // Blog yazıları genelde değişmez
        echo "    <priority>0.8</priority>\n";
        echo "</url>\n";
    }
} catch (Exception $e) { /* Hata bastır */ }

echo '</urlset>';

// 6. Adım: Tamponu gönder
ob_end_flush();
?>