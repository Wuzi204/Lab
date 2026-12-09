<?php
error_reporting(0);
ini_set('display_errors', 0);
?>
<?php
if (isset($_GET["debug"])) die(highlight_file(__FILE__));

$dir = 'upload/';
if (!file_exists($dir)) {
    mkdir($dir);
}

if (isset($_FILES["file"])) {
    $error = '';
    $success = '';

    try {
        $filename = $_FILES["file"]["name"];
        $extension = end(explode(".", $filename));

        if (in_array($extension, ["php", "phtml", "phar"])) {
            die("Hack detected");
        }

        $file = $dir . $filename;

        move_uploaded_file($_FILES["file"]["tmp_name"], $file);

        $success = 'Successfully uploaded file at: <a href="/' . $file . '">/' . $file . '</a><br>';
        $success .= 'View all uploaded file at: <a href="/upload/">/upload/</a>';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Challenge 5</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }
        input[type="file"] {
            display: block;
            margin-bottom: 15px;
            padding: 8px;
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .success {
            background-color: #dff0d8;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #3c763d;
        }
        .success a {
            color: #3c763d;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Challenge 5</h1>
        <a href="/?debug">Debug source</a>
        <form method="post" enctype="multipart/form-data">
            Select file to upload:
            <input type="file" name="file" id="file">
            <br />
            <input type="submit">
        </form>
        <span style="color:red"><?php echo $error; ?></span>
        <span style="color:green"><?php echo $success; ?></span>
    </div>
</body>
</html>
