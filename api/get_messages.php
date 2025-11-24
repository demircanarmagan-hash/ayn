<?php
require_once '../includes/init.php';

header('Content-Type: application/json');

if (!$user_is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$receiver_id = isset($_GET['receiver_id']) ? (int)$_GET['receiver_id'] : 0;
$sender_id = $current_user_id;

if ($receiver_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid receiver ID.']);
    exit;
}

try {
    $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?")
        ->execute([$receiver_id, $sender_id]);

    $stmt = $pdo->prepare("
        SELECT * FROM messages
        WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
        ORDER BY created_at ASC
    ");
    $stmt->execute([$sender_id, $receiver_id, $receiver_id, $sender_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'messages' => $messages]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to retrieve messages.']);
}
?>