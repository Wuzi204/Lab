<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['zipfile'])) {
    header('Content-Type: application/json');
    
    $uploadDir = __DIR__ . '/upload/';
    $response = array('success' => false, 'message' => '', 'files' => array());
    
  
    if (!is_dir($uploadDir)) {
       mkdir($uploadDir);
    }
    
    $file = $_FILES['zipfile'];
    
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $response['message'] = 'Upload error: ' . $file['error'];
        echo json_encode($response);
        exit;
    }
    
    $filename = basename($file['name']);
    $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    $isZipFile = ($fileExt === 'zip');
    
    if ($isZipFile) {
       
        $zip = new ZipArchive();
        if ($zip->open($file['tmp_name']) !== true) {
            $response['message'] = 'Failed to open ZIP file';
            echo json_encode($response);
            exit;
        }
        
        $processedFiles = array();
        
     
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $zipFilename = $zip->getNameIndex($i);
            
         
            if (substr($zipFilename, -1) === '/') {
                continue;
            }
            
         
            $fileContent = $zip->getFromIndex($i);
            $outputPath = $uploadDir . $zipFilename;
            
       
            if (file_exists(dirname($outputPath))) { 
    file_put_contents($outputPath, $fileContent);
    $processedFiles[] = $zipFilename;
}
        }
        
        $zip->close();
        
        if (!empty($processedFiles)) {
            $response['success'] = true;
            $response['message'] = 'ZIP file extracted successfully';
            $response['files'] = $processedFiles;
        } else {
            $response['message'] = 'No valid files found in ZIP';
        }
    } else {
      
        $outputPath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $outputPath)) {
            $response['success'] = true;
            $response['message'] = 'File uploaded successfully';
            $response['files'] = array($filename);
        } else {
            $response['message'] = 'Failed to upload file';
        }
    }
    
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>File Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .upload-container {
            background: #1a1a2e;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
        }
        .upload-container h1 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }
        .form-control {
            background-color: #2a2a3e;
            border: 2px solid #333;
            color: white;
            padding: 12px;
        }
        .form-control:focus {
            background-color: #333;
            border-color: #667eea;
            color: white;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .form-label {
            color: #fff;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .btn-upload {
            background-color: #10b981;
            border-color: #10b981;
            color: white;
            font-weight: 600;
            padding: 12px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-upload:hover {
            background-color: #059669;
            border-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);
        }
        .btn-upload:disabled {
            background-color: #6b7280;
            opacity: 0.7;
        }
        #message {
            margin-top: 20px;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        .file-list {
            margin-top: 10px;
            font-size: 14px;
        }
        .file-list ul {
            margin: 10px 0 0 20px;
            padding: 0;
        }
        .file-list li {
            color: #fff;
            margin: 5px 0;
        }
        small {
            color: #999;
            display: block;
            margin-top: 6px;
        }
    </style>
</head>
<body>
    <div class="upload-container">
        <h1>Challenge 4</h1>
        <p style="color: white;">hint: sử dụng evilarc.py</p>
        <form id="uploadForm" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="zipFile" class="form-label">Select File</label>
                <input type="file" class="form-control" id="zipFile" name="zipfile" required>
                <small>ZIP files will be extracted. Maximum size: 50MB</small>
            </div>

            <button type="submit" class="btn btn-upload">
                <span class="spinner-border spinner-border-sm d-none" id="spinner" role="status" aria-hidden="true" style="margin-right: 8px;"></span>
                Upload
            </button>
        </form>
        
        <div id="message"></div>
    </div>

    <script>
        document.getElementById('uploadForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const fileInput = document.getElementById('zipFile');
            const spinner = document.getElementById('spinner');
            const messageDiv = document.getElementById('message');
            const submitBtn = document.querySelector('.btn-upload');
            
            if (!fileInput.files[0]) {
                messageDiv.innerHTML = '<div class="alert alert-warning">Please select a file</div>';
                return;
            }

            if (fileInput.files[0].size > 50 * 1024 * 1024) {
                messageDiv.innerHTML = '<div class="alert alert-danger">File size exceeds 50MB</div>';
                return;
            }

            spinner.classList.remove('d-none');
            submitBtn.disabled = true;
            messageDiv.innerHTML = '<div class="alert alert-info">⏳ Uploading...</div>';

            try {
                const formData = new FormData(this);
                const response = await fetch(window.location.pathname, {
                    method: 'POST',
                    body: formData
                });

                const text = await response.text();
                try {
                    const result = JSON.parse(text);

                    if (result.success) {
                        let filesHtml = '<ul style="margin: 10px 0; padding-left: 20px;">';
                        result.files.forEach(file => {
                            filesHtml += `<li>${file}</li>`;
                        });
                        filesHtml += '</ul>';

                        messageDiv.innerHTML = `
                            <div class="alert alert-success">
                                ✓ ${result.message}
                                <div class="file-list">${filesHtml}</div>
                            </div>
                        `;
                        fileInput.value = '';
                    } else {
                        messageDiv.innerHTML = `<div class="alert alert-danger">✗ ${result.message}</div>`;
                    }
                } catch (parseError) {
                    messageDiv.innerHTML = `<div class="alert alert-danger">✗ Server Error: ${text.substring(0, 200)}</div>`;
                }
            } catch (error) {
                messageDiv.innerHTML = `<div class="alert alert-danger">✗ Error: ${error.message}</div>`;
            } finally {
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>