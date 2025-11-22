<?php
// Cần session_start() để sử dụng $_SESSION['message']
session_start();
require_once __DIR__ . '/../db/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $id = $_POST['id'] ?? null;
    $task = $_POST['task'] ?? '';
    $dueDate = $_POST['due_date'] ?? null;

    if ($id !== null && trim($task) !== '') {
        // SQL: Cập nhật task và due_date
        $stmt = $pdo->prepare("UPDATE todos SET task = :task, due_date = :due_date WHERE id = :id");
        
        // Cần xử lý giá trị rỗng của due_date thành NULL cho CSDL
        $due_date_value = ($dueDate !== '' && $dueDate !== null) ? $dueDate : null;

        $stmt->execute([
            'task' => trim($task),
            'due_date' => $due_date_value,
            'id' => $id
        ]);
        
        // Thông báo thành công
        $_SESSION['message'] = "タスクが正常に更新されました (Đã cập nhật nhiệm vụ thành công).";

    } elseif (trim($task) === '') {
        // Thông báo lỗi nếu nội dung trống
        $_SESSION['message'] = "タスク内容が空欄です (Nội dung nhiệm vụ không được để trống).";
    }
    
    // Chuyển hướng về trang chính (/), phù hợp với cấu hình router
    header('Location: /');
    exit;
    
} else {
    // Xử lý khi phương thức không phải POST
    http_response_code(405);
    header('Location: /'); // Chuyển hướng về trang chính thay vì hiển thị lỗi
    exit;
}