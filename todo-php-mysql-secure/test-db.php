<?php
// Test database connection
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

$DB_PATH = '/home/data/todo_app.db';
echo "<p>DB Path: $DB_PATH</p>";

$dataDir = dirname($DB_PATH);
echo "<p>Data Dir: $dataDir</p>";
echo "<p>Data Dir Exists: " . (is_dir($dataDir) ? 'YES' : 'NO') . "</p>";
echo "<p>Data Dir Writable: " . (is_writable($dataDir) ? 'YES' : 'NO') . "</p>";

if (!is_dir($dataDir)) {
    echo "<p>Creating directory...</p>";
    mkdir($dataDir, 0777, true);
    chmod($dataDir, 0777);
}

try {
    echo "<p>Attempting PDO connection...</p>";
    $pdo = new PDO("sqlite:$DB_PATH");
    echo "<p style='color: green;'><strong>✓ SUCCESS!</strong> Database connected!</p>";
    
    // Try to create a table
    $pdo->exec("CREATE TABLE IF NOT EXISTS test (id INTEGER PRIMARY KEY, name TEXT)");
    echo "<p style='color: green;'>✓ Table created successfully!</p>";
    
    // Try to insert data
    $pdo->exec("INSERT INTO test (name) VALUES ('test')");
    echo "<p style='color: green;'>✓ Data inserted successfully!</p>";
    
    // Try to read data
    $stmt = $pdo->query("SELECT * FROM test");
    $rows = $stmt->fetchAll();
    echo "<p style='color: green;'>✓ Data read successfully! Found " . count($rows) . " rows</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'><strong>✗ ERROR:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>Back to Login</a></p>";
?>
