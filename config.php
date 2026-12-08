<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kathiyawadi_restaurant');

function getDBConnection() {
    // Connect without selecting DB first
    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS);

    if ($conn->connect_error) {
        die("<h2 style='font-family:Arial;color:red'>MySQL connection failed: " . $conn->connect_error . "<br>Make sure Laragon is running.</h2>");
    }

    // Try to select the database
    if (!$conn->select_db(DB_NAME)) {
        $conn->close();
        // Redirect to installer if not already there
        $current = basename($_SERVER['PHP_SELF']);
        if ($current !== 'install.php') {
            header('Location: /Hotel/install.php');
            exit;
        }
        return null;
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}
?>
