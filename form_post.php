<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form POST - Đăng ký</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        form {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .result {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #4CAF50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form Đăng Ký (POST)</h1>
        
        <form method="POST" action="">
            <label for="username">Tên đăng nhập:</label>
            <input type="text" id="username" name="username" 
                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password">
            
            <input type="submit" value="Đăng ký">
        </form>
        
        <?php
        // Xử lý dữ liệu form POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lấy dữ liệu từ form
            $username = isset($_POST['username']) ? htmlspecialchars(trim($_POST['username'])) : '';
            $password = isset($_POST['password']) ? '******' : ''; // Không hiển thị mật khẩu thật
            
            if (!empty($username)) {
                echo '<div class="result">';
                echo '<h3>Thông tin đã nhận:</h3>';
                echo '<p>Đã nhận thông tin của: <strong>' . $username . '</strong></p>';
                echo '<p>Mật khẩu: <strong>' . $password . '</strong> (đã được ẩn bảo mật)</p>';
                
                // Hiển thị URL hiện tại
                echo '<p><strong>URL hiện tại:</strong> ' . htmlspecialchars($_SERVER['REQUEST_URI']) . '</p>';
                echo '<p><em>Nhận xét: Dữ liệu mật khẩu KHÔNG xuất hiện trong URL, bảo mật hơn phương thức GET.</em></p>';
                echo '</div>';
            } else {
                echo '<div style="background-color: #ffe6e6; padding: 15px; border-radius: 5px; color: #cc0000;">';
                echo '<p>Vui lòng nhập tên đăng nhập!</p>';
                echo '</div>';
            }
        }
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #fff3cd; border-radius: 5px;">
            <h3>Quan sát URL:</h3>
            <p>Khi submit form, quan sát URL trên trình duyệt. URL sẽ KHÔNG chứa thông tin mật khẩu.</p>
            <p><strong>Kết luận:</strong> Phương thức POST ẩn dữ liệu trong HTTP Request Body, bảo mật hơn cho thông tin nhạy cảm.</p>
        </div>
    </div>
</body>
</html>