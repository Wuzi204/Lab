<?php
$upload_dir = 'upload/';


if (isset($_GET['images']) && $_GET['images'] === 'gallery.html') {

    $files = [];
    if (is_dir($upload_dir)) {
        $dir_files = scandir($upload_dir);
        foreach ($dir_files as $file) {
            if ($file !== '.' && $file !== '..') {
               
                if (strpos($file, '..') !== false || strpos($file, '/') !== false || strpos($file, '\\') !== false) {
                    continue;
                }
                
                $file_path = $upload_dir . $file;
                if (is_file($file_path)) {
                    $file_size = filesize($file_path);
                    $file_mtime = filemtime($file_path);
                    
                  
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
                    
                    $files[] = [
                        'name' => $file,
                        'size' => $size_formatted,
                        'size_bytes' => $file_size,
                        'date' => date('d/m/Y H:i:s', $file_mtime),
                        'mtime' => $file_mtime,
                        'ext' => $ext,
                        'isImage' => $is_image
                    ];
                }
            }
        }
        
      
        usort($files, function($a, $b) {
            return $b['mtime'] - $a['mtime'];
        });
    }
    
  
    include 'view/gallery.html';
    exit;
}


if (isset($_GET['images'])) {
    $page = $_GET['images'];
    $file_path = 'view/' . $page;
    
    if (file_exists($file_path)) {
        include $file_path;
        exit;
    }
}


header('Location: index.php');
exit;
?>
