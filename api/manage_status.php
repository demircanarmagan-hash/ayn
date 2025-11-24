<?php
// api/manage_status.php
// Adminin sistem durumunu ve olayları yönetmesini sağlar.

header('Content-Type: application/json');
require_once '../includes/init.php'; // $pdo, $is_admin

if (!$user_is_logged_in || !$is_admin) {
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

try {
    if ($action === 'get_all') {
        // Verileri çek
        $stmtC = $pdo->query("SELECT * FROM system_components ORDER BY id ASC");
        $components = $stmtC->fetchAll(PDO::FETCH_ASSOC);
        
        $stmtI = $pdo->query("SELECT * FROM system_incidents WHERE status != 'resolved' ORDER BY created_at DESC");
        $incidents = $stmtI->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'components' => $components, 'active_incidents' => $incidents]);
    
    } elseif ($action === 'update_component') {
        // Bileşen durumunu güncelle
        $id = $data['id'];
        $status = $data['status'];
        
        $stmt = $pdo->prepare("UPDATE system_components SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        echo json_encode(['success' => true, 'message' => 'Bileşen güncellendi.']);
        
    } elseif ($action === 'create_incident') {
        // Yeni olay oluştur
        $title = $data['title'];
        $status = $data['status']; // investigating, identified...
        $message = $data['message'];
        
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO system_incidents (title, status) VALUES (?, ?)");
        $stmt->execute([$title, $status]);
        $incidentId = $pdo->lastInsertId();
        
        $stmtUp = $pdo->prepare("INSERT INTO incident_updates (incident_id, message, status) VALUES (?, ?, ?)");
        $stmtUp->execute([$incidentId, $message, $status]);
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Olay oluşturuldu.']);
        
    } elseif ($action === 'update_incident') {
        // Olaya güncelleme ekle
        $incidentId = $data['incident_id'];
        $status = $data['status'];
        $message = $data['message'];
        
        $pdo->beginTransaction();
        
        // Ana olay durumunu güncelle
        $stmt = $pdo->prepare("UPDATE system_incidents SET status = ? WHERE id = ?");
        $stmt->execute([$status, $incidentId]);
        
        // Güncelleme mesajı ekle
        $stmtUp = $pdo->prepare("INSERT INTO incident_updates (incident_id, message, status) VALUES (?, ?, ?)");
        $stmtUp->execute([$incidentId, $message, $status]);
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Olay güncellendi.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Geçersiz işlem.']);
    }

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>