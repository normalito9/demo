<?php
session_start();
require_once 'db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || !isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php');
    exit();
}

// Изменение статуса заявки
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_status'])) {
    $request_id = (int)$_POST['request_id'];
    $new_status = $con->real_escape_string($_POST['new_status']);
    $admin_comment = $con->real_escape_string($_POST['admin_comment'] ?? '');
    
    $con->query("UPDATE request SET status = '$new_status', admin_comment = '$admin_comment' WHERE id = $request_id");
    header('Location: admin.php');
    exit();
}

// Получение всех заявок
$requests = $con->query("
    SELECT r.*, u.fullname, u.login, u.phone, u.email 
    FROM request r 
    JOIN users u ON r.user_id = u.id 
    ORDER BY r.start_datetime DESC
");

// Выход
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Админ-панель — Конференции.РФ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #F5F7FA;
            padding-bottom: 40px;
        }

        .header {
            background: #343A40;
            padding: 16px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 20px;
            font-weight: 700;
            color: #28A745;
            text-decoration: none;
        }

        .nav-buttons {
            display: flex;
            gap: 12px;
        }

        .btn-exit {
            background: #dc3545;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            color: #343A40;
            margin-bottom: 8px;
        }

        .admin-badge {
            background: #FFC107;
            color: #343A40;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .stats {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            padding: 16px 24px;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            font-size: 14px;
            color: #6c757d;
        }

        .stat-card .number {
            font-size: 28px;
            font-weight: 700;
            color: #28A745;
        }

        .requests-table {
            background: white;
            border-radius: 16px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th, td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #CED4DA;
        }

        th {
            background: #343A40;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        td {
            font-size: 14px;
            color: #343A40;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .status-new { background: #FFC107; color: #343A40; }
        .status-assigned { background: #28A745; color: white; }
        .status-completed { background: #17A2B8; color: white; }

        .status-form {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .status-form select {
            padding: 6px 10px;
            border: 1px solid #CED4DA;
            border-radius: 8px;
            font-size: 12px;
        }

        .status-form button {
            background: #28A745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
        }

.comment-cell {
    max-width: 200px;
    font-size: 12px;
    color: #6c757d;
}

.review-cell {
    max-width: 150px;
    font-size: 12px;
}

@media (max-width: 768px) {
    .container { padding: 16px; }
    th, td { padding: 8px 12px; }
}
</style>
</head>
<body>

<div class="header">
<div class="nav">
<a href="index.php" class="logo">🏛️ Конференции.РФ | Админ-панель</a>
<div class="nav-buttons">
    <a href="?logout=1" class="btn-exit">Выход</a>
</div>
</div>
</div>

<div class="container">
<h1>Управление заявками</h1>
<div class="admin-badge">👑 Вы вошли как администратор (Admin26)</div>

<?php 
// Подсчёт статистики
$total = $con->query("SELECT COUNT(*) as count FROM request")->fetch_assoc()['count'];
$new = $con->query("SELECT COUNT(*) as count FROM request WHERE status = 'Новая'")->fetch_assoc()['count'];
$assigned = $con->query("SELECT COUNT(*) as count FROM request WHERE status = 'Мероприятие назначено'")->fetch_assoc()['count'];
$completed = $con->query("SELECT COUNT(*) as count FROM request WHERE status = 'Мероприятие завершено'")->fetch_assoc()['count'];
?>

<div class="stats">
<div class="stat-card"><h3>Всего заявок</h3><div class="number"><?= $total ?></div></div>
<div class="stat-card"><h3>🟡 Новые</h3><div class="number"><?= $new ?></div></div>
<div class="stat-card"><h3>🟢 Назначено</h3><div class="number"><?= $assigned ?></div></div>
<div class="stat-card"><h3>🔵 Завершено</h3><div class="number"><?= $completed ?></div></div>
</div>

<div class="requests-table">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Помещение</th>
            <th>Дата и время</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Отзыв</th>
            <th>Комментарий админа</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($requests && $requests->num_rows > 0): ?>
            <?php while ($row = $requests->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['fullname']) ?><br><small><?= htmlspecialchars($row['login']) ?></small></td>
                    <td><?= htmlspecialchars($row['room_type']) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($row['start_datetime'])) ?></td>
                    <td><?= htmlspecialchars($row['payment']) ?></td>
                    <td>
                        <span class="status-badge status-<?= 
                            $row['status'] == 'Новая' ? 'new' : 
                            ($row['status'] == 'Мероприятие назначено' ? 'assigned' : 'completed') 
                        ?>"><?= htmlspecialchars($row['status']) ?></span>
                    </td>
                    <td class="review-cell">
                        <?php if (!empty($row['user_review'])): ?>
                            <?= htmlspecialchars(mb_substr($row['user_review'], 0, 50)) ?>
                        <?php else: ?>
                            <span style="color:#CED4DA">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="comment-cell">
                        <?php if (!empty($row['admin_comment'])): ?>
                            <?= htmlspecialchars(mb_substr($row['admin_comment'], 0, 50)) ?>
                        <?php else: ?>
                            <span style="color:#CED4DA">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" class="status-form">
                            <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                            <select name="new_status">
                                <option value="Новая" <?= $row['status'] == 'Новая' ? 'selected' : '' ?>>🟡 Новая</option>
                                <option value="Мероприятие назначено" <?= $row['status'] == 'Мероприятие назначено' ? 'selected' : '' ?>>🟢 Мероприятие назначено</option>
                                <option value="Мероприятие завершено" <?= $row['status'] == 'Мероприятие завершено' ? 'selected' : '' ?>>🔵 Мероприятие завершено</option>
                            </select>
                            <input type="text" name="admin_comment" placeholder="Комментарий" style="padding: 6px; width: 100px; font-size: 11px;">
                            <button type="submit" name="change_status">✓</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align: center; padding: 40px;">Нет заявок для отображения</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
</div>

</body>
</html>