<?php 

if (isset($_GET['list'])) {
    header('Content-Type: application/json');
    $images_dir = __DIR__ . '/images/';
    $images = array();
    
    if (is_dir($images_dir)) {
        $files = scandir($images_dir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                if (preg_match('/\.(jpg|jpeg|png|gif|webp|bmp)$/i', $file)) {
                    $images[] = $file;
                }
            }
        }
    }
    
    echo json_encode($images);
    exit;
}



$file_name = $_GET['file_name'];
$file_path = '/var/www/html/images/' . $file_name; 
if (file_exists($file_path)) {
    header('Content-Type: image/png');
    readfile($file_path);
}
else { // Image file not found
    echo " 404 Not Found";
}