<?php
// add_student.php - Bài 3: Thêm sinh viên
require_once 'db_connect.php';

$message = '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bài 3: Thêm sinh viên</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { margin: 20px 0; padding: 15px; background: #f0f0f0; width: 300px; }
        input { padding: 5px; margin: 5px 0; width: 95%; }
        .success { color: green; background: #ccffcc; padding: 10px; }
        .error { color: red; background: #ffcccc; padding: 10px; }
    </style>
</head>
<body>
    <h2>Thêm sinh viên mới</h2>
    
    <?php
    // Xử lý khi form được submit
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $fullname = $_POST['fullname'] ?? '';
        $student_code = $_POST['student_code'] ?? '';
        $email = $_POST['email'] ?? '';
        
        // Kiểm tra dữ liệu
        if (empty($fullname) || empty($student_code) || empty($email)) {
            $message = "<div class='error'>Vui lòng điền đầy đủ thông tin!</div>";
        } else {
            try {
                // Sử dụng Prepared Statement để tránh SQL Injection
                $sql = "INSERT INTO students (fullname, student_code, email) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                
                // Thực thi với dữ liệu từ form
                $stmt->execute([$fullname, $student_code, $email]);
                
                $message = "<div class='success'>Thêm sinh viên thành công!</div>";
                
            } catch (PDOException $e) {
                $message = "<div class='error'>Lỗi: " . $e->getMessage() . "</div>";
            }
        }
    }
    
    // Hiển thị thông báo
    echo $message;
    ?>
    
    <form method="POST" action="">
        <label>Họ tên:</label><br>
        <input type="text" name="fullname" required><br>
        
        <label>Mã SV:</label><br>
        <input type="text" name="student_code" required><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <input type="submit" value="Thêm mới">
    </form>
    
    <p><a href="list_students.php">Xem danh sách sinh viên</a></p>
    
    <div style="margin-top: 30px; padding: 10px; background: #ffffcc;">
        <h3>Test SQL Injection:</h3>
        <p>Thử nhập: <code>Nguyễn Văn ' A</code> vào ô Họ tên</p>
        <p>Nếu không bị lỗi → Prepared Statement hoạt động tốt</p>
    </div>
</body>
</html>