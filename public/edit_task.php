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
    $id = (int)$_POST['id'];
    $title = trim($_POST['title']);
    if ($title !== '') {
        $stmt = $pdo->prepare("UPDATE tasks SET title = :title WHERE id = :id AND user_id = :uid");
        $stmt->execute([':title' => $title, ':id' => $id, ':uid' => $user['id']]);
    }
}
header('Location: index.php');
exit;
