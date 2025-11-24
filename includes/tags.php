<?php
// includes/tags.php
// Metin içerisinden hashtag'leri ayrıştıran ve veritabanına işleyen fonksiyonlar

/**
 * URL dostu 'slug' oluşturur (Türkçe karakterleri destekler).
 * Örn: "İş Hayatı!" -> "is-hayati"
 * @param string $text
 * @return string
 */
function slugify_tag($text) {
    // 1. Türkçe karakterleri dönüştür
    $turkish = ['ı', 'İ', 'ş', 'Ş', 'ğ', 'Ğ', 'ü', 'Ü', 'ö', 'Ö', 'ç', 'Ç'];
    $english = ['i', 'i', 's', 's', 'g', 'g', 'u', 'u', 'o', 'o', 'c', 'c'];
    $text = str_replace($turkish, $english, $text);

    // 2. Küçük harfe çevir
    $text = strtolower($text);

    // 3. Sadece harf, rakam ve alt çizgiye izin ver (diğerlerini '-' ile değiştir)
    $text = preg_replace('/[^a-z0-9_]+/', '-', $text);

    // 4. Başta veya sonda olabilecek '-' leri temizle
    $text = trim($text, '-');

    return $text;
}

/**
 * Bir metin (itiraf içeriği) içerisindeki tüm hashtag'leri (#aşk, #Pişmanlık) bulur.
 * @param string $content
 * @return array Benzersiz, küçük harfe çevrilmiş etiket adları (örn: ['aşk', 'pişmanlık'])
 */
function parse_tags_from_content($content) {
    // \p{L} -> Unicode harflerini (Türkçe dahil) yakalar
    // \p{N} -> Rakamları yakalar
    preg_match_all('/#([\p{L}\p{N}_]+)/u', $content, $matches);
    
    if (empty($matches[1])) {
        return [];
    }
    
    // Etiketleri al, küçük harfe çevir ve benzersiz olanları döndür
    $tags = array_map('mb_strtolower', $matches[1]);
    return array_unique($tags);
}

/**
 * Etiket adlarını (örn: 'aşk') alır, veritabanında arar, yoksa oluşturur.
 * @param PDO $pdo
 * @param array $tag_names (örn: ['aşk', 'okul'])
 * @return array (örn: [1, 5])
 */
function get_or_create_tag_ids($pdo, $tag_names) {
    if (empty($tag_names)) {
        return [];
    }
    
    $tag_ids = [];
    $stmt_find = $pdo->prepare("SELECT id FROM tags WHERE slug = :slug");
    $stmt_insert = $pdo->prepare("INSERT INTO tags (name, slug) VALUES (:name, :slug)");

    foreach ($tag_names as $name) {
        $slug = slugify_tag($name);
        if (empty($slug)) continue;

        try {
            // 1. Slug'a göre etiketi ara
            $stmt_find->execute([':slug' => $slug]);
            $tag_id = $stmt_find->fetchColumn();

            if ($tag_id) {
                // 2. Etiket bulundu, ID'yi ekle
                $tag_ids[] = (int)$tag_id;
            } else {
                // 3. Etiket bulunamadı, yenisini oluştur
                $stmt_insert->execute([':name' => $name, ':slug' => $slug]);
                $tag_ids[] = (int)$pdo->lastInsertId();
            }
        } catch (PDOException $e) {
            // Çift kayıt (race condition) veya başka bir DB hatası olursa logla ve devam et
            error_log("Etiket işleme hatası (get_or_create_tag_ids) '$name': " . $e->getMessage());
        }
    }
    return $tag_ids;
}

/**
 * Bir itirafı, etiket ID'leri listesiyle ilişkilendirir.
 * @param PDO $pdo
 * @param int $confession_id
 * @param array $tag_ids (örn: [1, 5])
 */
function link_tags_to_confession($pdo, $confession_id, $tag_ids) {
    if (empty($tag_ids) || empty($confession_id)) {
        return;
    }

    try {
        // Önce eski ilişkileri (varsa) temizle (düzenleme için gelecekte faydalı)
        // $pdo->prepare("DELETE FROM confession_tags WHERE confession_id = ?")->execute([$confession_id]);
        
        // Yeni ilişkileri ekle
        $sql = "INSERT IGNORE INTO confession_tags (confession_id, tag_id) VALUES ";
        $params = [];
        $placeholders = [];
        
        foreach ($tag_ids as $tag_id) {
            $placeholders[] = "(?, ?)";
            $params[] = $confession_id;
            $params[] = (int)$tag_id;
        }
        
        $sql .= implode(', ', $placeholders);
        $stmt_link = $pdo->prepare($sql);
        $stmt_link->execute($params);

    } catch (PDOException $e) {
        error_log("Etiket ilişkilendirme hatası (confession_id: $confession_id): " . $e->getMessage());
    }
}

/**
 * Ana fonksiyon: Bir itirafı alır, etiketleri bulur, oluşturur ve ilişkilendirir.
 * @param PDO $pdo
 * @param int $confession_id
 * @param string $content
 */
function process_and_link_tags($pdo, $confession_id, $content) {
    // 1. Metinden etiket adlarını ayrıştır (örn: ['aşk', 'pişmanlık'])
    $tag_names = parse_tags_from_content($content);
    
    if (empty($tag_names)) {
        return; // Metinde etiket yok
    }

    // 2. Etiket adlarından ID'leri al veya oluştur (örn: [1, 5])
    $tag_ids = get_or_create_tag_ids($pdo, $tag_names);

    // 3. Etiket ID'lerini itiraf ID'sine bağla
    link_tags_to_confession($pdo, $confession_id, $tag_ids);
}

/**
 * YENİ EKLENDİ: `api/tags_trending.php` için gereken fonksiyon.
 * Son X saatte en çok kullanılan etiket ID'lerini ve sayılarını döndürür.
 * @param PDO $pdo
 * @param int $hours Kaç saat geriye bakılacağı (örn: 48)
 * @param int $min_count Minimum kaç kez kullanılmış olması gerektiği (örn: 3)
 * @param int $limit Kaç etiket döndürüleceği (örn: 50)
 * @return array [tag_id => count] formatında bir dizi
 */
function get_trending_tag_ids($pdo, $hours = 48, $min_count = 1, $limit = 50) { // <-- DÜZELTME: min_count 3'ten 1'e düşürüldü
    $sql = "
        SELECT 
            ct.tag_id, 
            COUNT(ct.tag_id) AS tag_count
        FROM confession_tags ct
        JOIN confessions c ON ct.confession_id = c.id
        WHERE 
            c.status = 'approved' AND 
            c.created_at >= NOW() - INTERVAL :hours HOUR
        GROUP BY 
            ct.tag_id
        HAVING 
            tag_count >= :min_count
        ORDER BY 
            tag_count DESC, ct.tag_id ASC
        LIMIT :limit
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':hours', (int)$hours, PDO::PARAM_INT);
    $stmt->bindValue(':min_count', (int)$min_count, PDO::PARAM_INT);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    
    // [tag_id => count] formatında bir dizi döndürür
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}

?>