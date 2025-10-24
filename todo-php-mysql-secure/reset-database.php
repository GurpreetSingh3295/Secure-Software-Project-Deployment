<?php
// Reset Database - Delete old database and recreate with new schema
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Reset Database</title></head><body>";
echo "<h1>🔄 Database Reset</h1>";

$DB_PATH = '/home/data/todo_app.db';

// Step 1: Check if database exists
if (file_exists($DB_PATH)) {
    echo "<p>✅ Found database at: $DB_PATH</p>";
    
    // Step 2: Delete the old database
    if (unlink($DB_PATH)) {
        echo "<p>✅ Old database deleted successfully!</p>";
    } else {
        echo "<p>❌ Failed to delete database</p>";
    }
} else {
    echo "<p>ℹ️ No existing database found at: $DB_PATH</p>";
}

// Step 3: Create new database with correct schema
try {
    $pdo = new PDO("sqlite:$DB_PATH", null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    echo "<p>✅ New database created!</p>";
    
    // Drop old tables if they exist
    $pdo->exec("DROP TABLE IF EXISTS tasks");
    $pdo->exec("DROP TABLE IF EXISTS users");
    echo "<p>✅ Old tables dropped!</p>";
    
    // Create users table with name column
    $pdo->exec("CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email VARCHAR(255) NOT NULL UNIQUE,
        name VARCHAR(255) NOT NULL DEFAULT '',
        password_hash VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    echo "<p>✅ Users table created with columns: id, email, <strong>name</strong>, password_hash, created_at</p>";
    
    // Create tasks table
    $pdo->exec("CREATE TABLE tasks (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        title VARCHAR(255) NOT NULL,
        is_done INTEGER NOT NULL DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    
    echo "<p>✅ Tasks table created!</p>";
    
    // Verify schema
    $stmt = $pdo->query("PRAGMA table_info(users)");
    $columns = $stmt->fetchAll();
    
    echo "<h2>✅ Verified Users Table Schema:</h2><ul>";
    foreach ($columns as $col) {
        echo "<li><strong>{$col['name']}</strong>: {$col['type']}</li>";
    }
    echo "</ul>";
    
    echo "<h2>🎉 Database Reset Complete!</h2>";
    echo "<p><strong>Note:</strong> All previous user data has been deleted. You'll need to register again.</p>";
    echo "<p><a href='login-debug.php'>Test Login Debug</a> | <a href='register.php'>Register New Account</a></p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error creating database: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>
