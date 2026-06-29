<?php
echo "<h1>Checking PHPMailer Files</h1>";

$files = [
    'phpmailer/src/Exception.php',
    'phpmailer/src/PHPMailer.php', 
    'phpmailer/src/SMTP.php'
];

$allExist = true;
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p style='color:green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color:red;'>✗ $file MISSING</p>";
        $allExist = false;
    }
}

if (!$allExist) {
    echo "<h2>PHPMailer not properly installed!</h2>";
    echo "<p>Download from: <a href='https://github.com/PHPMailer/PHPMailer'>https://github.com/PHPMailer/PHPMailer</a></p>";
    echo "<p>Or copy from: C:/xampp/htdocs/tran/phpmailer/</p>";
    
    // Show current directory
    echo "<h3>Current directory listing:</h3>";
    echo "<pre>";
    print_r(scandir(__DIR__));
    echo "</pre>";
}
?>