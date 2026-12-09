<?php
$upload_dir = '../upload/';
$images = [];


if (isset($_GET['file'])) {
    $file = $_GET['file'];
    $filepath = $upload_dir . $file;
    
   
    if (file_exists($filepath) && is_file($filepath)) {
        
        ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết tệp</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📄 Chi tiết tệp</h1>
            <a href="index.php" class="btn-back">← Quay lại</a>
        </div>
        <div class="file-info">
            <p><strong>Tên tệp:</strong> <?php echo htmlspecialchars($file); ?></p>
            <p><strong>Đường dẫn:</strong> <?php echo htmlspecialchars($filepath); ?></p>
            <p><strong>Kích thước:</strong> <?php echo number_format(filesize($filepath)); ?> byte</p>
            <p><strong>Thời gian sửa đổi:</strong> <?php echo date('d/m/Y H:i:s', filemtime($filepath)); ?></p>
        </div>
    </div>
</body>
</html>
        <?php
        exit;
    }
}


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Challenge 3</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Challenge 3</h1>
            <p> Chiếm quyền điều khiển server và đọc một tập tin bí mật ở thư mục gốc</p>
        </div>
        <div class="header">
            <a href="info.php?images=gallery.html" class="btn-upload">Xem ảnh</a>
            <a href="profile.php" class="btn-upload"> Tải ảnh lên</a>
        </div>
    </div>
</body>
</html>
