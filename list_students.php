<?php
// list_students.php - Bài 4: Danh sách sinh viên
require_once 'db_connect.php';

// Lấy dữ liệu từ database
$sql = "SELECT * FROM students ORDER BY id DESC";
$stmt = $pdo->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bài 4: Danh sách sinh viên</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .actions a { margin-right: 10px; padding: 3px 8px; text-decoration: none; }
        .edit { background: #4CAF50; color: white; }
        .delete { background: #f44336; color: white; }
        .empty { padding: 20px; background: #ffcccc; }
    </style>
</head>
<body>
    <h2>Danh sách sinh viên</h2>
    
    <p><a href="add_student.php">Thêm sinh viên mới</a></p>
    
    <?php if (count($students) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Mã SV</th>
                <th>Email</th>
                <th>Hành động</th>
            </tr>
            
            <?php foreach ($students as $student): ?>
            <tr>
                <td><?php echo $student['id']; ?></td>
                <td><?php echo htmlspecialchars($student['fullname']); ?></td>
                <td><?php echo htmlspecialchars($student['student_code']); ?></td>
                <td><?php echo htmlspecialchars($student['email']); ?></td>
                <td class="actions">
                    <a href="#" class="edit">Sửa</a>
                    <a href="#" class="delete">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <p>Tổng số: <?php echo count($students); ?> sinh viên</p>
        
    <?php else: ?>
        <div class="empty">
            <p>Chưa có sinh viên nào trong hệ thống!</p>
            <p><a href="add_student.php">Thêm sinh viên đầu tiên</a></p>
        </div>
    <?php endif; ?>
    
    <hr>
    <p>
        <a href="form_get.php">Bài 1 - GET</a> | 
        <a href="form_post.php">Bài 1 - POST</a> | 
        <a href="add_student.php">Bài 3 - Thêm SV</a>
    </p>
</body>
</html>