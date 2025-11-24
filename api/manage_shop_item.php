<?php
// api/manage_shop_item.php
// Adminin mağaza ürünlerini (CRUD) yönetmesini sağlar.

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

if (!$action) {
    echo json_encode(['success' => false, 'message' => 'Eylem (action) eksik.']);
    exit;
}

try {
    $pdo->beginTransaction();

    switch ($action) {
        case 'create':
            if (empty($data['name']) || empty($data['type']) || !isset($data['price']) || !isset($data['karma_value'])) {
                throw new Exception("İsim, Tip, Fiyat ve Karma Değeri zorunlu alanlardır.");
            }
            $stmt = $pdo->prepare("
                INSERT INTO shop_items (name, description, price, type, icon_svg, karma_value) 
                VALUES (:name, :description, :price, :type, :icon_svg, :karma_value)
            ");
            $stmt->execute([
                ':name' => $data['name'],
                ':description' => $data['description'] ?? '',
                ':price' => (int)$data['price'],
                ':type' => $data['type'],
                ':icon_svg' => $data['icon_svg'] ?? '🎁',
                ':karma_value' => (int)$data['karma_value']
            ]);
            break;

        case 'update':
            if (empty($data['id']) || empty($data['name']) || empty($data['type']) || !isset($data['price']) || !isset($data['karma_value'])) {
                throw new Exception("ID, İsim, Tip, Fiyat ve Karma Değeri zorunlu alanlardır.");
            }
            $stmt = $pdo->prepare("
                UPDATE shop_items SET
                    name = :name,
                    description = :description,
                    price = :price,
                    type = :type,
                    icon_svg = :icon_svg,
                    karma_value = :karma_value
                WHERE id = :id
            ");
            $stmt->execute([
                ':id' => $data['id'],
                ':name' => $data['name'],
                ':description' => $data['description'] ?? '',
                ':price' => (int)$data['price'],
                ':type' => $data['type'],
                ':icon_svg' => $data['icon_svg'] ?? '🎁',
                ':karma_value' => (int)$data['karma_value']
            ]);
            break;

        case 'delete':
            if (empty($data['id'])) {
                throw new Exception("Ürün ID eksik.");
            }
            // Not: Bu ürüne sahip kullanıcıların envanterini (user_inventory) temizlemiyoruz.
            // Bu, 'ON DELETE SET NULL' gibi bir veritabanı kuralıyla çözülebilir.
            // Şimdilik sadece ürünü siliyoruz.
            $stmt = $pdo->prepare("DELETE FROM shop_items WHERE id = :id");
            $stmt->execute([':id' => $data['id']]);
            break;
            
        default:
            throw new Exception('Geçersiz eylem.');
    }
    
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'İşlem başarılı.']);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>