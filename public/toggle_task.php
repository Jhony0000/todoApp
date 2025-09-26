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

    $stmt = $pdo->prepare("SELECT completed FROM tasks WHERE id = :id AND user_id = :uid");
    $stmt->execute([':id' => $id, ':uid' => $user['id']]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($task) {
        $new = $task['completed'] ? 0 : 1;
        $stmt = $pdo->prepare("UPDATE tasks SET completed = :c WHERE id = :id AND user_id = :uid");
        $stmt->execute([':c' => $new, ':id' => $id, ':uid' => $user['id']]);
        echo 'ok';
    }
}
