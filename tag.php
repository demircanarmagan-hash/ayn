<?php
// tag.php - Belirli bir etikete (#slug) ait itirafları listeler
require_once 'includes/init.php';
require_once 'includes/functions.php';

// 1. Etiketi URL'den al
$tag_slug = filter_input(INPUT_GET, 'slug', FILTER_SANITIZE_STRING);

if (!$tag_slug) {
    header('Location: index.php'); // Slug yoksa ana sayfaya at
    exit;
}

// 2. Etiket bilgilerini ve o etikete ait itirafları çek
$tag_info = null;
$confessions = [];
$total_confessions = 0;

try {
    // A. Etiket adını bul
    $stmt_tag = $pdo->prepare("SELECT id, name FROM tags WHERE slug = :slug LIMIT 1");
    $stmt_tag->execute([':slug' => $tag_slug]);
    $tag_info = $stmt_tag->fetch(PDO::FETCH_ASSOC);

    if ($tag_info) {
        $tag_id = $tag_info['id'];
        
        // B. Bu etikete sahip onaylanmış itirafları çek (kategori.php'deki sorguya benzer)
        $sql = "
            SELECT c.*, u.username AS user_username, u.role AS user_role 
            FROM confessions c
            JOIN confession_tags ct ON c.id = ct.confession_id
            LEFT JOIN users u ON c.user_id = u.id
            WHERE 
                ct.tag_id = :tag_id AND c.status = 'approved' 
            ORDER BY c.created_at DESC
            LIMIT 50
        ";
        
        $stmt_conf = $pdo->prepare($sql);
        $stmt_conf->execute([':tag_id' => $tag_id]);
        $confessions = $stmt_conf->fetchAll(PDO::FETCH_ASSOC);
        $total_confessions = count($confessions);

        // C. Beğeni durumları ve time_ago ekle
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $current_user_id = $user_is_logged_in ? $current_user_id : null;

        foreach ($confessions as &$confession) {
            $confession['time_ago'] = time_ago($confession['created_at']);
            
            $like_check_sql = $user_is_logged_in
                ? "(user_id = :user_or_ip_value)"
                : "(user_id IS NULL AND ip_address = :user_or_ip_value)";
            $like_check_value = $user_is_logged_in ? $current_user_id : $ip_address;

            $likeStmt = $pdo->prepare("SELECT 1 FROM post_likes WHERE confession_id = :conf_id AND $like_check_sql LIMIT 1");
            $likeStmt->execute(['conf_id' => $confession['id'], 'user_or_ip_value' => $like_check_value]);
            $confession['is_liked'] = $likeStmt->fetch() ? 1 : 0;
            
            $confession['username'] = ($confession['is_anonymous'] == 1 || empty($confession['user_username'])) 
                                        ? 'Anonim' 
                                        : $confession['user_username'];
        }
        unset($confession);
        
    } else {
        // Etiket bulunamadı, 404
        http_response_code(404);
    }

} catch (PDOException $e) {
    error_log("Etiket sayfası veritabanı hatası: " . $e->getMessage());
}

// 3. Sayfa Başlığı ve SEO
if ($tag_info) {
    $kategori_adi_safe = htmlspecialchars($tag_info['name']);
    $page_title = "#" . $kategori_adi_safe . " Etiketi - Aynenn.com";
    $meta_description = "#" . $kategori_adi_safe . " etiketi ile ilgili paylaşılan tüm anonim itiraflar.";
    $canonical_url = ($base_url ?? '') . '/tag.php?slug=' . urlencode($tag_slug);
} else {
    $page_title = "Etiket Bulunamadı - Aynenn.com";
    $meta_description = "Aradığınız etiket bulunamadı.";
    $meta_robots = "noindex";
}

include 'templates/header.php';
include 'templates/main_header.php';

// Avatar fonksiyonu (kategori.php'den kopyalandı)
if (!function_exists('getAvatarStyle')) {
    $avatarStyles = ['pixel-art', 'adventurer', 'miniavs', 'notionists', 'fun-emoji', 'identicon'];
    function getAvatarStyle($username) {
        global $avatarStyles;
        if (!$username || strtolower($username) === 'anonim') return 'pixel-art';
        $hash = 0; for ($i = 0; $i < strlen($username); $i++) { $char = ord($username[$i]); $hash = (($hash << 5) - $hash) + $char; $hash = $hash & $hash; }
        $index = abs($hash % (count($avatarStyles) - 1)) + 1;
        return $avatarStyles[$index];
    }
}
?>

<!-- === ANA İÇERİK BAŞLANGICI === -->
<main class="container mx-auto px-4 py-8 max-w-4xl">

    <?php if ($tag_info): ?>
        <!-- Kategori Başlığı (Hero) -->
        <div class="mb-8 p-6 sm:p-8 bg-gradient-to-r from-cyan-500 to-sky-600 text-white rounded-2xl shadow-xl">
            <div class="flex items-center space-x-3">
                <span class="bg-white/20 p-2 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path></svg>
                </span>
                <h1 class="text-3xl sm:text-4xl font-bold">
                    #<?php echo $kategori_adi_safe; ?>
                </h1>
            </div>
            <p class="text-lg text-sky-100 mt-4">"<?php echo $kategori_adi_safe; ?>" etiketi ile ilgili paylaşılanlar.</p>
            <p class="text-sm text-sky-200 mt-4 pt-4 border-t border-white/20">
                Bu etikette toplam <strong><?php echo $total_confessions; ?></strong> onaylanmış itiraf bulundu.
            </p>
        </div>
        
        <!-- İtiraf Listesi -->
        <div id="confession-grid" class="space-y-4 md:space-y-6">
            <?php if (empty($confessions)): ?>
                <div id="no-results-message" class="text-center py-10">
                    <h3 class="mt-4 text-xl font-bold text-slate-700">Sonuç Bulunamadı</h3>
                    <p class="text-slate-500 mt-1">Bu etikette henüz ('onaylanmış') bir itiraf bulunamadı.</p>
                </div>
            <?php else: ?>
                <?php foreach ($confessions as $confession): ?>
                    <?php
                    $username = $confession['username'];
                    $avatarStyle = getAvatarStyle($username);
                    $usernameClass = 'font-semibold text-slate-800';
                    if ($username === 'Anonim') {
                        $usernameClass = 'font-medium text-slate-500 italic';
                    } elseif (isset($confession['user_role']) && $confession['user_role'] === 'admin') {
                        $usernameClass = 'font-bold text-blue-600';
                    }
                    $likeIconClass = ($confession['is_liked'] == '1') ? 'liked' : '';
                    ?>
                    <!-- İtiraf Kartı -->
                    <div class="flow-card bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden transition-all duration-300 hover:shadow-xl">
                        <div class="flex justify-between items-start p-5">
                            <div class="flex items-center space-x-3 group">
                                <img src="https://api.dicebear.com/8.x/<?php echo $avatarStyle; ?>/svg?seed=<?php echo urlencode($username); ?>" alt="avatar" class="w-10 h-10 rounded-full bg-emerald-100 flex-shrink-0">
                                <div>
                                    <p class="<?php echo $usernameClass; ?> flex items-center">
                                        <?php echo htmlspecialchars($username); ?>
                                        <?php if (isset($confession['user_role']) && $confession['user_role'] === 'admin' && $username !== 'Anonim'): ?>
                                            <span class="ml-2 text-xs font-bold uppercase px-2 py-0.5 rounded-full bg-blue-100 text-blue-800" title="Yönetici">Yönetici</span>
                                        <?php endif; ?>
                                    </p>
                                    <p class="text-sm text-slate-400"><?php echo htmlspecialchars($confession['time_ago']); ?></p>
                                </div>
                            </div>
                            <div class="relative">
                                <button class="options-btn p-2 text-slate-400 hover:text-slate-600 rounded-full transition-colors opacity-0 group-hover:opacity-100" data-id="<?php echo $confession['id']; ?>" data-type="confession">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg>
                                </button>
                                <div class="options-menu">
                                    <button class="report-btn block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" data-type="confession" data-id="<?php echo $confession['id']; ?>">Bildir</button>
                                </div>
                            </div>
                        </div>
                        <a href="view_confession.php?id=<?php echo $confession['id']; ?>" class="block px-5 pb-5 group">
                            <p class="text-slate-700 leading-relaxed whitespace-pre-wrap break-words">
                                <?php echo htmlspecialchars($confession['content']); ?>
                            </p>
                        </a>
                        <div class="bg-slate-50 border-t border-slate-100 px-5 py-3 flex justify-end items-center">
                            <div class="flex items-center space-x-5 text-slate-500">
                                <button class="like-btn flex items-center space-x-1.5 hover:text-pink-500 transition-colors group <?php echo $likeIconClass; ?>" data-id="<?php echo $confession['id']; ?>">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    <span class="text-sm font-medium"><?php echo $confession['likes']; ?></span>
                                </button>
                                <a href="view_confession.php?id=<?php echo $confession['id']; ?>#comments-section" class="flex items-center space-x-1.5 hover:text-emerald-500 transition-colors group">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 5.523-4.477 10-10 10S1 17.523 1 12 5.477 2 11 2s10 4.477 10 10z"></path></svg>
                                    <span class="text-sm font-medium"><?php echo $confession['comments']; ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- İtiraf Kartı Sonu -->
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
    <?php else: ?>
        <!-- Etiket bulunamadıysa -->
        <div class="text-center py-20">
            <h1 class="text-2xl font-bold text-slate-700 mb-2">Etiket Bulunamadı</h1>
            <p class="text-slate-500">Aradığınız "#<?php echo htmlspecialchars($tag_slug); ?>" etiketi mevcut değil.</p>
            <a href="index.php" class="mt-6 inline-block bg-emerald-500 text-white px-5 py-2 rounded-lg font-semibold hover:bg-emerald-600 transition-colors">Ana Sayfaya Dön</a>
        </div>
    <?php endif; ?>

</main>
<!-- === ANA İÇERİK BİTİŞİ === -->

<?php 
require_once 'templates/footer.php'; 
?>