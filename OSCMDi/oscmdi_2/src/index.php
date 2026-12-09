<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Command Challenge 2</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .result {
            margin-top: 30px;
            background: #f5f5f5;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 5px;
        }
        
        .result pre {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            max-height: 400px;
            overflow-y: auto;
            font-size: 12px;
            color: #333;
        }
        
        .error {
            color: #d32f2f;
            padding: 12px;
            background: #ffebee;
            border-radius: 5px;
            border-left: 4px solid #d32f2f;
        }
        
        .success {
            color: #388e3c;
            padding: 12px;
            background: #e8f5e9;
            border-radius: 5px;
            border-left: 4px solid #388e3c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Command Challenge 2</h1>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="target">PING:</label>
                <input 
                    type="text" 
                    id="target" 
                    name="target" 
                    required
                >
            </div>
            
            <button type="submit">Ping</button>
        </form>
        
        <?php
if(isset($_POST['target'])){
    $target = $_POST['target'];

    if(!empty($target)){

      
        $blacklist = ['/', '`', '>', '<', "\n",'-',' ','+','(',')'];

        $dangerous = ['cat', 'bash', 'sh', 'nc', 'wget', 'curl','echo', 'id', 'whoami','la','ls'];
        foreach($blacklist as $char){
            if(strpos($target, $char) !== false){
                die("Blocked!");
            }
        }
        foreach($dangerous as $cmd){
            if(stripos($target, $cmd) !== false){
                die("Command blocked!");
            }
        }
        $output = shell_exec("bash -c 'ping -c 4 " . $target . "'"); 

        echo '<div class="result success">';
        echo '<strong>Kết quả:</strong>';
        echo "<pre>$output</pre>";
        echo '</div>';

    } else {
        echo '<div class="result error">Vui lòng nhập địa chỉ mục tiêu.</div>';
    }
}
?>
    </div>
</body>
</html>
