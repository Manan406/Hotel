<?php
require_once __DIR__ . '/config.php';

$errors = [];
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    $conn->set_charset('utf8mb4');

    $sql = file_get_contents(__DIR__ . '/database.sql');
    if ($sql === false) {
        throw new RuntimeException('Could not read database.sql.');
    }

    $conn->multi_query($sql);
    do {
        $result = $conn->store_result();
        if ($result instanceof mysqli_result) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    $conn->close();
} catch (RuntimeException $error) {
    $errors[] = $error->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Install</title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Jost',sans-serif; background:#0e0618; color:#f5f0e8; display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .box { background:#1e1030; padding:3rem; border-radius:16px; max-width:550px; width:100%; border:1px solid rgba(201,168,76,0.2); }
        h1 { color:#c9a84c; margin-bottom:1.5rem; font-weight:400; }
        p { color:#a89bc2; margin-bottom:1rem; line-height:1.7; }
        ul { color:#ff6b6b; margin:1rem 0 1rem 1.5rem; }
        li { margin-bottom:0.5rem; font-size:0.85rem; }
        .success { color:#6ee7b7; font-size:1.1rem; margin-bottom:1.5rem; }
        .warning { background:rgba(201,168,76,0.1); border:1px solid rgba(201,168,76,0.3); padding:1rem; border-radius:8px; color:#e8c97a; font-size:0.9rem; margin-top:1.5rem; }
        .btn { display:inline-block; background:#c9a84c; color:#0e0618; padding:0.9rem 2rem; text-decoration:none; border-radius:50px; font-weight:500; margin-top:1.5rem; }
        .btn:hover { background:#e8c97a; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Database Installation</h1>
        <?php if(empty($errors)): ?>
            <p class="success">✓ Installation complete!</p>
            <p>Database created for <strong>Ladli Kathiyavadi</strong> with all tables and sample data.</p>
            <a href="index.php" class="btn">Go to Website →</a>
            <div class="warning">⚠ Delete <strong>install.php</strong> after setup for security.</div>
        <?php else: ?>
            <p style="color:#ff6b6b">✗ Some errors occurred:</p>
            <ul>
                <?php foreach($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
            <p>Check that Laragon MySQL is running and your credentials in <strong>config.php</strong> are correct.</p>
        <?php endif; ?>
    </div>
</body>
</html>
