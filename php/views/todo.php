<?php
// Bật session nếu chưa được bật ở index.php, để hiển thị $_SESSION['message']
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Lấy các tham số lọc/sắp xếp hiện tại để giữ lại chúng khi chuyển hướng
$current_params = http_build_query($_GET);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>TODOアプリ</title>
    <style>
        body {
            font-family: "Segoe UI", "Helvetica Neue", sans-serif;
            background-image: url("https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdHAyNDQtYmcxLTAxXzEuanBn.jpg"); 
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            padding: 40px;
            max-width: 800px;
            margin: auto;
            transition: background-color 0.3s, color 0.3s; /* Thêm transition cho theme */
        }

        .header {
            background-color: #0077cc;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: background-color 0.3s;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
        }

        h2 {
            color: #333;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
            transition: color 0.3s;
        }

        form {
            margin-bottom: 20px;
        }

        /* FIX CSS: Đảm bảo Input và Button có cùng chiều cao (38px) */
        input[type="text"], input[type="date"] {
            padding: 8px;
            /* margin-right: 10px; */ /* Đã xóa, thay bằng gap trong flex */
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 250px;
            height: 38px; /* Đặt chiều cao cố định */
            box-sizing: border-box; /* Tính padding và border vào height */
            transition: background-color 0.3s, border-color 0.3s, color 0.3s;
        }
        
        button {
            padding: 8px 16px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            
            display: flex; 
            align-items: center; 
            justify-content: center;
            line-height: normal;
            height: 38px; 
            
            min-width: 80px; /* Đảm bảo nút không bị nhỏ hơn 80px */
            white-space: nowrap; /* Ngăn không cho chữ xuống dòng */
            flex-shrink: 0; /* Quan trọng: Ngăn nút co lại */
            transition: background-color 0.3s, color 0.3s;
        }

        button:hover {
            background-color: #005fa3;
        }
        
        /* 📌 CSS CHO DARK MODE */
        .dark-mode {
            background-color: #1e1e1e;
            color: #d4d4d4;
            background-image: none; /* Xóa ảnh nền */
        }
        
        .dark-mode h1, .dark-mode h2 {
            color: #f1f1f1;
        }
        .dark-mode input[type="text"], .dark-mode input[type="date"] {
            background-color: #3a3a3a;
            color: #d4d4d4;
            border-color: #555;
        }

        .dark-mode li {
            background-color: #2c2c2c;
            border: 1px solid #444;
        }

        .dark-mode .header {
            background-color: #009688; /* Màu xanh teal làm điểm nhấn */
            box-shadow: 0 2px 6px rgba(200,200,200,0.1);
        }
        
        .dark-mode .countdown {
            background-color: #3e2723; /* Màu tối hơn cho countdown */
            color: #ffccbc;
        }
        
        .dark-mode .actions button {
            background-color: #3a3a3a;
            color: #ccc;
        }
        .dark-mode .actions button:hover {
            background-color: #4a4a4a;
        }
        .dark-mode .filters a {
            color: #80cbc4; /* Màu sáng hơn cho link */
        }
        .dark-mode .filters span {
            color: #aaa !important;
        }
        .dark-mode .sort-control select {
            background-color: #3a3a3a;
            color: #d4d4d4;
            border-color: #555;
        }
        /* End Dark Mode */


        .search-form input[type="text"] {
            width: 100%;
            height: 38px;
        }

        .filters {
            margin: 10px 0 20px;
            display: flex; /* Dùng flexbox cho lọc và sắp xếp */
            align-items: center;
            gap: 15px; 
        }

        .filters a {
            text-decoration: none;
            color: #0077cc;
            font-weight: bold;
        }

        .filters a:hover {
            text-decoration: underline;
        }
        
        /* Sắp xếp */
        .sort-control {
            margin-left: auto; /* Đẩy khối này sang phải */
        }
        .sort-control select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            height: 38px;
            box-sizing: border-box;
        }

        ul {
            list-style: none;
            padding-left: 0;
        }

        li {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 6px;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeIn 0.4s ease-out forwards;
            transition: background-color 0.3s, border-color 0.3s;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .completed {
            text-decoration: line-through;
            color: gray;
        }

        .due {
            font-size: 0.9em;
            margin-left: 10px;
            padding: 2px 6px;
            border-radius: 4px;
        }

        .due.overdue {
            background-color: #ffdddd;
            color: #cc0000;
        }

        .due.soon {
            background-color: #fff3cd;
            color: #996600;
        }

        .due.later {
            background-color: #e0f7fa;
            color: #007777;
        }
        
        /* CSS CHO BỘ ĐẾM NGƯỢC */
        .countdown {
            margin-left: 10px;
            font-size: 0.9em;
            color: #ff5722; 
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
            background-color: #ffe0b2;
            white-space: nowrap; 
        }
        
        /* FIX CSS CHO CÁC NÚT HÀNH ĐỘNG (HOÀN THÀNH, XÓA, SỬA) */
        .actions {
            margin-top: 8px;
            display: flex; 
            align-items: center; 
            gap: 5px; 
        }

        .actions form {
            display: inline-block; 
            margin: 0; 
        }

        .actions button {
            margin-right: 0px; 
            background-color: #eee;
            color: #333;
            padding: 4px 8px; 
            height: auto; 
            min-width: unset; /* Bỏ min-width để các nút nhỏ hơn */
        }

        .actions button:hover {
            background-color: #ddd;
        }

        @media (max-width: 600px) {
            input[type="text"], input[type="date"], button {
                width: 100%;
                margin-bottom: 8px;
            }
        }
        
        /* 📌 CSS CHO TOAST NOTIFICATION */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .toast {
            background-color: #333;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            transform: translateY(20px);
            margin-top: 10px;
            font-size: 1em;
            cursor: pointer; /* Cho phép click để đóng */
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        .toast.success {
            background-color: #4CAF50; /* Xanh lá cây cho thành công */
        }
        
        .toast.error {
            background-color: #F44336; /* Đỏ cho lỗi */
        }
    </style>
</head>
<body>
    <button id="theme-toggle" style="position: fixed; top: 20px; right: 20px; width: auto; height: auto; padding: 10px; border-radius: 50%; z-index: 100;">
        ☀️
    </button>
    
    <div class="header">
        <h1>TODOリスト</h1>
    </div>

    <form action="/add?<?= htmlspecialchars($current_params) ?>" method="POST" style="display: flex; gap: 10px; align-items: center;">
        <input type="text" name="task" placeholder="やることを入力" required style="flex-grow: 1; margin-right: 0;">
        <input type="date" name="due_date" style="width: 150px; margin-right: 0;">
        <button type="submit">追加</button>
    </form>
    
    <h2>やること一覧</h2>
    <p>現在のTODO数：<?= count($todos) ?> 件</p>
    
    <div class="filters">
        <form action="/" method="GET" class="search-form" style="display: flex; flex-grow: 1; margin-bottom: 0; gap: 10px; align-items: center;">
            <?php foreach ($_GET as $key => $value): ?>
                <?php if ($key !== 'search' && $key !== 'sort_by'): ?>
                    <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            
            <input type="text" name="search" placeholder="キーワードで検索 " 
                   style="flex-grow: 1; margin-right: 0;" 
                   value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">🔍 検索</button>
        </form>

        <div class="sort-control">
             <form action="/" method="GET" id="sort-form">
                <?php foreach ($_GET as $key => $value): ?>
                    <?php if ($key !== 'sort_by' && $key !== 'search'): ?>
                        <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <select name="sort_by" onchange="document.getElementById('sort-form').submit()">
                    <option value="created_desc" <?= (($_GET['sort_by'] ?? 'created_desc') === 'created_desc') ? 'selected' : '' ?>>並べ替え: 作成日 (新しい順)</option>
                    <option value="deadline_asc" <?= (($_GET['sort_by'] ?? '') === 'deadline_asc') ? 'selected' : '' ?>>並べ替え: 期限 (近い順)</option>
                </select>
             </form>
        </div>
    </div>


    <div class="filters" style="margin-top: 5px; margin-bottom: 30px;">
        <a href="/?filter=all&sort_by=<?= htmlspecialchars($_GET['sort_by'] ?? 'created_desc') ?>">すべて</a>
        <a href="/?filter=active&sort_by=<?= htmlspecialchars($_GET['sort_by'] ?? 'created_desc') ?>">未完了</a>
        <a href="/?filter=completed&sort_by=<?= htmlspecialchars($_GET['sort_by'] ?? 'created_desc') ?>">完了済み</a>
        
        <span style="margin-left: 20px; color: #555;">| 期限:</span>
        <a href="/?time_filter=today&filter=active&sort_by=deadline_asc">今日</a>
        <a href="/?time_filter=week&filter=active&sort_by=deadline_asc">今週</a>
        <a href="/?time_filter=overdue&filter=active&sort_by=deadline_asc">期限切れ</a>
    </div>

    <ul>
        <?php foreach ($todos as $todo): ?>
            <?php
                $dueClass = '';
                if ($todo['due_date']) {
                    $today = date('Y-m-d');
                    $dueDate = $todo['due_date'];
                    $diff = (strtotime($dueDate) - strtotime($today)) / 86400;

                    if ($diff < 0) {
                        $dueClass = 'overdue';
                    } elseif ($diff <= 2) {
                        $dueClass = 'soon';
                    } else {
                        $dueClass = 'later';
                    }
                }
            ?>
            <li class="<?= $todo['is_completed'] ? 'completed' : '' ?>">
                <?= htmlspecialchars($todo['task'], ENT_QUOTES, 'UTF-8') ?>
                
                <?php if ($todo['due_date']): ?>
                    
                    <?php if (!$todo['is_completed']): ?>
                        <span class="due <?= $dueClass ?>">期限：<?= htmlspecialchars($todo['due_date'], ENT_QUOTES, 'UTF-8') ?></span>
                        
                        <span class="countdown" 
                              data-duedate="<?= htmlspecialchars($todo['due_date'], ENT_QUOTES, 'UTF-8') ?>" 
                              data-taskid="<?= $todo['id'] ?>"></span>
                        <?php else: ?>
                        <span class="due <?= $dueClass ?>">期限：<?= htmlspecialchars($todo['due_date'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                    
                <?php endif; ?>

                <div class="actions">
                    <form action="/complete?<?= htmlspecialchars($current_params) ?>" method="POST">
                        <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                        <button type="submit"><?= $todo['is_completed'] ? '↩️ 未完了' : '✅ 完了' ?></button>
                    </form>

                    <form action="/delete?<?= htmlspecialchars($current_params) ?>" method="POST">
                        <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                        <button type="submit">🗑️ 削除</button>
                    </form>

                    <form action="/edit" method="GET">
                        <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                        <button type="submit">✏️ 編集</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    
    <footer style="text-align:center; margin-top: 50px;">
        <p style="font-size: 1.2em; color: #005fa3; font-weight: bold;">
            「TODOは、夢を現実に変えるための地図。」
        </p>
    </footer>

    <div id="toast-container" class="toast-container"></div>

    <script>
        // ===================================
        // 1. SCRIPT CHO TÍNH NĂNG ĐẾM NGƯỢC
        // ===================================
        function formatCountdown(targetDate) {
            const now = new Date().getTime();
            const target = new Date(targetDate).getTime();
            
            // Thêm 1 ngày (86400000ms) để đếm đến hết ngày deadline (00:00 ngày hôm sau)
            const deadline = target + 86400000; 

            const distance = deadline - now;

            if (distance < 0) {
                return "期限切れ !";
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            let output = "残り: ";
            if (days > 0) {
                output += days + "日, ";
            }
            output += hours + "時間, " + minutes + "分, " + seconds + "秒";
            
            return output;
        }

        function updateCountdowns() {
            document.querySelectorAll('.countdown').forEach(element => {
                const dueDate = element.getAttribute('data-duedate');
                if (dueDate) {
                    element.textContent = formatCountdown(dueDate);
                }
            });
        }
        updateCountdowns();
        setInterval(updateCountdowns, 1000);

        // ===================================
        // 2. SCRIPT CHO TOAST NOTIFICATION
        // ===================================
        function showToast(message, type = 'success', duration = 3000) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            toast.classList.add('toast', type);
            toast.textContent = message;
            toast.onclick = () => { // Cho phép người dùng đóng thủ công
                toast.classList.remove('show');
                setTimeout(() => container.removeChild(toast), 300);
            };


            container.appendChild(toast);
            setTimeout(() => {
                toast.classList.add('show');
            }, 10); 

            // Tự động ẩn
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    if (container.contains(toast)) {
                        container.removeChild(toast);
                    }
                }, 300); 
            }, duration);
        }

        // Bắt thông báo từ PHP Session (Chỉ chạy một lần khi tải trang)
        <?php if (isset($_SESSION['message'])): ?>
            showToast('<?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>', 'success');
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>


        // ===================================
        // 3. SCRIPT CHO DARK MODE (THEME TOGGLE)
        // ===================================
        const body = document.body;
        const toggle = document.getElementById('theme-toggle');
        const darkModeKey = 'todo_dark_mode';

        // Tải trạng thái từ Local Storage khi trang tải
        const isDarkMode = localStorage.getItem(darkModeKey) === 'true';
        if (isDarkMode) {
            body.classList.add('dark-mode');
            toggle.textContent = '🌙';
        }

        // Xử lý sự kiện click
        toggle.addEventListener('click', () => {
            const isCurrentlyDark = body.classList.toggle('dark-mode');
            toggle.textContent = isCurrentlyDark ? '🌙' : '☀️';
            // Lưu trạng thái vào Local Storage
            localStorage.setItem(darkModeKey, isCurrentlyDark);
        });
    </script>
</body>
</html>