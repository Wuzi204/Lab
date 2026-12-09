<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xem Hình Ảnh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <h1>Challenge 1</h1>
    </div>

    <div class="container">
        <div class="gallery-wrapper">
            <div class="row" id="gallery"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tải danh sách ảnh từ loadImage.php
        fetch('/loadImage.php?list=1')
            .then(response => response.json())
            .then(images => {
                const gallery = document.getElementById('gallery');
                images.forEach(fileName => {
                    const imageUrl = '/loadImage.php?file_name=' + encodeURIComponent(fileName);
                    const col = document.createElement('div');
                    col.className = 'col-md-4 col-sm-6 col-12 mb-4';
                    col.innerHTML = `
                        <a href="${imageUrl}" class="gallery-link">
                            <img 
                                src="${imageUrl}" 
                                alt="${fileName}" 
                                class="gallery-item" 
                                role="button"
                            >
                        </a>
                    `;
                    gallery.appendChild(col);
                });
            });
    </script>
</body>
</html>
