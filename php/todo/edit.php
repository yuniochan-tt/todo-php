<?php
// Bật session để hỗ trợ thông báo lỗi/thành công và các logic khác nếu cần
session_start();
require_once __DIR__ . '/../db/db.php';

$id = $_GET['id'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

// Chuyển hướng về trang chủ nếu không có ID hoặc không phải GET request
if ($method !== 'GET' || $id === null) {
    header("Location: /");
    exit;
}

// ----------------------------------------------------
// 📌 XỬ LÝ GET REQUEST (Lấy dữ liệu TODO cần chỉnh sửa)
// ----------------------------------------------------

$stmt = $pdo->prepare("SELECT * FROM todos WHERE id = :id");
$stmt->execute(['id' => $id]);
$todo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$todo) {
    // Nếu không tìm thấy TODO, đặt thông báo và chuyển hướng về trang chủ
    $_SESSION['message'] = "TODOが見つかりませんでした (Không tìm thấy nhiệm vụ).";
    header("Location: /");
    exit;
}

// ----------------------------------------------------
// 📌 HTML FORM (Hiển thị form chỉnh sửa)
// ----------------------------------------------------
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>TODO編集</title>
    <style>
        body {
            font-family: "Segoe UI", "Helvetica Neue", sans-serif;
            padding: 40px;
            max-width: 600px;
            margin: auto;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0077cc;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            padding: 10px 20px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        button:hover {
            background-color: #005fa3;
        }
        .back-link {
            text-decoration: none;
            padding: 10px 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            color: #333;
            background-color: #eee;
        }
        .back-link:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>TODO編集</h1>
        
        <form action="/update" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($todo['id']) ?>">
            
            <label for="task">内容 :</label>
            <input type="text" id="task" name="task" value="<?= htmlspecialchars($todo['task']) ?>" required>
            
            <label for="due_date">期限 (Deadline):</label>
            <input type="date" id="due_date" name="due_date" value="<?= htmlspecialchars($todo['due_date'] ?? '') ?>">
            
            <button type="submit">更新 </button>
            <a href="/" class="back-link">キャンセル </a>
        </form>
    </div>
</body>
</html>