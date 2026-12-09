<?php
$upload_dir = 'upload/';
$message = '';
$error = '';


if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = $_FILES['image'];
    
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        
        

       
        $max_size = 5 * 1024 * 1024;
        if ($file['size'] > $max_size) {
            $error = '❌ Tệp quá lớn. Kích thước tối đa là 5MB';
        } else {
         
            $filename = uniqid() . '_' . time() . '.png';
            $filepath = $upload_dir . $filename;
            
        
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $message = '✅ File đã được tải lên thành công!';
            } else {
                $error = '❌ Lỗi khi lưu tệp. Vui lòng thử lại.';
            }
        }
    } else {
        $error = '❌ Lỗi upload tệp. Vui lòng thử lại.';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tải ảnh lên</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Tải ảnh lên</h1>
            <a href="index.php" class="btn-back">Quay lại thư viện</a>
        </div>

        <div class="upload-section">
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="upload-form">
                <div class="form-group">
                    <label for="image" class="file-label">
                        <div class="file-input-wrapper">
                            <span class="file-icon">📁</span>
                            <span class="file-text">Chọn ảnh để tải lên</span>
                        </div>
                        <input 
                            type="file" 
                            name="image" 
                            id="image" 
                            required
                            class="file-input"
                        >
                    </label>
                    <p class="file-hint">Tối đa: 5MB</p>
                </div>

                <div id="preview-container" class="preview-container" style="display: none;">
                    <p class="preview-label">Xem trước:</p>
                    <img id="preview-image" src="" alt="Xem trước ảnh" class="preview-image">
                </div>

                <button type="submit" class="btn-submit">Tải lên</button>
            </form>
        </div>
    </div>

    <script>
     
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImage.src = event.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>
