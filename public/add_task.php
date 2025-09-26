<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/db.php';

require_login();
$user = current_user();
$pdo  = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf($_POST['csrf']);
    $title = trim($_POST['title']);
    if ($title !== '') {
        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, completed, created_at) VALUES (:uid, :title, 0, NOW())");
        $stmt->execute([
            ':uid' => $user['id'],
            ':title' => $title
        ]);
    }
}
header('Location: index.php');
exit;
