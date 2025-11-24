<?php
require_once '../includes/init.php';

header('Content-Type: application/json');

if (!$user_is_logged_in) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$user_id = $current_user_id;

try {
    $stmt = $pdo->prepare("
        SELECT
            u.id AS user_id,
            u.username,
            m.message AS last_message,
            m.created_at AS last_message_date,
            (SELECT COUNT(*) FROM messages WHERE sender_id = u.id AND receiver_id = :user_id AND is_read = 0) AS unread_count
        FROM
            users u
        JOIN
            messages m ON m.id = (
                SELECT MAX(id)
                FROM messages
                WHERE (sender_id = :user_id AND receiver_id = u.id) OR (sender_id = u.id AND receiver_id = :user_id)
            )
        WHERE
            u.id != :user_id
        GROUP BY
            u.id
        ORDER BY
            m.created_at DESC
    ");
    $stmt->execute(['user_id' => $user_id]);
    $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'conversations' => $conversations]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to retrieve conversations.']);
}
?>