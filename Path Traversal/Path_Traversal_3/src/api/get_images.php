<?php
header('Content-Type: application/json; charset=utf-8');

$upload_dir = '../upload/';
$images = [];


if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
          
            if (strpos($file, '..') !== false || strpos($file, '/') !== false || strpos($file, '\\') !== false) {
                continue; 
            }
            
            $file_path = $upload_dir . $file;
            
          
            if (is_file($file_path)) {
                $file_size = filesize($file_path);
                
              
                if ($file_size < 1024) {
                    $size_formatted = $file_size . ' B';
                } elseif ($file_size < 1024 * 1024) {
                    $size_formatted = round($file_size / 1024, 2) . ' KB';
                } else {
                    $size_formatted = round($file_size / (1024 * 1024), 2) . ' MB';
                }
                
              
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
                $is_image = in_array($ext, $image_extensions);
                
                $images[] = [
                    'name' => $file,
                    'size' => $size_formatted,
                    'size_bytes' => $file_size,
                    'date' => date('d/m/Y H:i:s', filemtime($file_path)),
                    'ext' => $ext,
                    'isImage' => $is_image
                ];
            }
        }
    }
    

    usort($images, function($a, $b) {
        return filemtime($upload_dir . $b['name']) - filemtime($upload_dir . $a['name']);
    });
}


echo json_encode([
    'success' => true,
    'count' => count($images),
    'images' => $images
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
