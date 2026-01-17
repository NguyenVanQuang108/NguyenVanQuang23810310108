<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form GET - Tìm kiếm</title>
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
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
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
        <h1>Form Tìm Kiếm (GET)</h1>
        
        <form method="GET" action="">
            <label for="keyword">Từ khóa tìm kiếm:</label>
            <input type="text" id="keyword" name="keyword" 
                   value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            <input type="submit" value="Tìm kiếm">
        </form>
        
        <?php
        // Xử lý dữ liệu form GET
        if (isset($_GET['keyword']) && !empty(trim($_GET['keyword']))) {
            $keyword = htmlspecialchars($_GET['keyword']);
            echo '<div class="result">';
            echo '<h3>Kết quả tìm kiếm:</h3>';
            echo '<p>Bạn đang tìm kiếm từ khóa: <strong>' . $keyword . '</strong></p>';
            
            // Hiển thị URL hiện tại
            echo '<p><strong>URL hiện tại:</strong> ' . htmlspecialchars($_SERVER['REQUEST_URI']) . '</p>';
            echo '<p><em>Nhận xét: Dữ liệu từ khóa xuất hiện trong URL, không bảo mật cho thông tin nhạy cảm.</em></p>';
            echo '</div>';
        }
        ?>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #fff3cd; border-radius: 5px;">
            <h3>Quan sát URL:</h3>
            <p>Khi submit form, quan sát URL trên trình duyệt. Bạn sẽ thấy URL có dạng:</p>
            <p><code>form_get.php?keyword=[giá_trị_nhập]</code></p>
            <p><strong>Kết luận:</strong> Phương thức GET hiển thị dữ liệu trên URL, không phù hợp cho thông tin nhạy cảm.</p>
        </div>
    </div>
</body>
</html>