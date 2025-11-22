<?php
// Bật session để hỗ trợ thông báo (nếu bạn có dùng $_SESSION['message'] ở views/todo.php)
session_start(); 
require_once __DIR__ . '/../db/db.php'; 

// ----------------------------------------------------
// 📌 初期設定とパラメータ取得 (Lấy Tham số Lọc, Sắp xếp và Tìm kiếm)
// ----------------------------------------------------

$sql_where_condition = "1=1"; // Điều kiện WHERE cơ bản (luôn đúng)
$params = []; // Mảng tham số binding cho Prepared Statement

// Lấy các tham số lọc từ URL
$current_status_filter = $_GET['filter'] ?? 'all';
$current_time_filter = $_GET['time_filter'] ?? '';
$search_keyword = $_GET['search'] ?? ''; 
$sort_by = $_GET['sort_by'] ?? 'created_desc'; 
$sql_order_by = "";

// ----------------------------------------------------
// 📌 フィルター処理 (Xây dựng điều kiện WHERE)
// ----------------------------------------------------

// 1. ステータスフィルター (Lọc theo Trạng thái)
if ($current_status_filter === 'active') {
    $sql_where_condition .= " AND is_completed = 0";
} elseif ($current_status_filter === 'completed') {
    $sql_where_condition .= " AND is_completed = 1";
}

// 2. 期限フィルター (Lọc theo Deadline)
if (!empty($current_time_filter)) {
    // Lọc deadline chỉ áp dụng cho nhiệm vụ chưa hoàn thành
    $sql_where_condition .= " AND is_completed = 0"; 
    
    switch ($current_time_filter) {
        case 'today':
            // 期限が今日の日付と一致
            $sql_where_condition .= " AND due_date = CURDATE()";
            break;
        case 'week':
            // 期限が今日から7日以内
            $sql_where_condition .= " AND due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
            break;
        case 'overdue':
            // 期限が既に過ぎている (かつ未完了)
            $sql_where_condition .= " AND due_date < CURDATE()";
            break;
    }
}

// 3. 検索キーワードによる絞り込み (Lọc theo từ khóa Tìm kiếm)
if (!empty($search_keyword)) {
    // Sử dụng LIKE và tham số binding để ngăn chặn SQL Injection
    $sql_where_condition .= " AND task LIKE :search_keyword";
    $params[':search_keyword'] = '%' . $search_keyword . '%';
}


// ----------------------------------------------------
// 📌 ソート処理 (Xây dựng điều kiện ORDER BY)
// ----------------------------------------------------

switch ($sort_by) {
    case 'deadline_asc':
        // 期限の近い順: Các giá trị NULL được đẩy xuống cuối
        $sql_order_by = "ORDER BY due_date IS NULL, due_date ASC, id DESC";
        break;
    case 'deadline_desc':
        // 期限の遠い順: Các giá trị NULL được đẩy xuống cuối
        $sql_order_by = "ORDER BY due_date IS NULL, due_date DESC, id DESC";
        break;
    case 'created_desc':
    default:
        // 作成日の新しい順 (Mặc định)
        $sql_order_by = "ORDER BY id DESC"; 
        break;
}

// ----------------------------------------------------
// 📌 最終的なクエリの構築と実行 (Thực thi Truy vấn Cuối cùng)
// ----------------------------------------------------

// Sử dụng tên bảng 'todos' như trong code gốc của bạn
$sql = "SELECT * FROM todos WHERE $sql_where_condition $sql_order_by";

$stmt = $pdo->prepare($sql);

// Bind tất cả các tham số (hiện tại chỉ có :search_keyword nếu có)
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value); 
}

$stmt->execute();
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../views/todo.php';