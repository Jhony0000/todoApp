<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/db.php';

require_login();
$user = current_user();
$pdo  = getPDO();

// টাস্ক বের করো
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = :uid ORDER BY created_at DESC");
$stmt->execute([':uid' => $user['id']]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
$token = csrf_token();
?>

<!doctype html>
<html>
    <head>
       <meta charset="utf-8">
       <title>Your Tasks</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
       <link href="assets/css/style.css" rel="stylesheet">
    </head>
    <body class="p-4">
       <div class="container" style="max-width:900px;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Hi, <?= e($user['name']) ?> — Your Tasks</h3>
                <div>
                    <a class="btn btn-sm btn-secondary" href="logout.php">Logout</a>
                 </div>
           </div>

            <!-- Add new task -->
           <form method="post" action="add_task.php" class="mb-3">
               <input type="hidden" name="csrf" value="<?= e($token) ?>">
               <div class="input-group">
                   <input name="title" class="form-control" placeholder="New task title" required>
                   <button class="btn btn-primary">Add</button>
               </div>
           </form>

           <ul class="list-group">
               <?php foreach ($tasks as $t): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                   <input class="form-check-input me-2 task-toggle"
                       data-id="<?= (int)$t['id'] ?>"
                       type="checkbox"
                        <?= $t['completed'] ? 'checked' : '' ?>
                    >
                    <span class="<?= $t['completed'] ? 'text-decoration-line-through text-muted' : '' ?>">
                       <?= e($t['title']) ?>
                    </span>
                </div>

                <div class="d-flex">
               <!-- Edit form -->
               <form method="post" action="edit_task.php" class="me-1 d-flex">
                  <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                  <input type="hidden" name="csrf" value="<?= e($token) ?>">
                  <input type="text" name="title" class="form-control form-control-sm me-1" value="<?= e($t['title']) ?>">
                  <button class="btn btn-sm btn-success">Save</button>
               </form>

               <!-- Delete form -->
               <form method="post" action="delete_task.php">
                  <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                  <input type="hidden" name="csrf" value="<?= e($token) ?>">
                  <button class="btn btn-sm btn-danger">Delete</button>
               </form>
              </div>
           </li>
          <?php endforeach; ?>
       </ul>
    </div>

    <script> 
        document.querySelectorAll('.task-toggle').forEach(cb => {
           cb.addEventListener('change', () => {
               fetch('toggle_task.php', {
               method: 'POST',
               headers: {'Content-Type':'application/x-www-form-urlencoded'},
               body: 'id=' + cb.dataset.id + '&csrf=<?= e($token) ?>'
            });
        });
        });
    </script>
</body>
</html>
