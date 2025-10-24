<?php
// Azure App Service Configuration - SQLite Version
// Simplified version to fix login issues

// Disable error display
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Use SQLite database in persistent storage
$DB_PATH = '/home/data/todo_app.db';
$dataDir = dirname($DB_PATH);

// Create directory if needed
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0777, true);
}

try {
  $pdo = new PDO("sqlite:$DB_PATH", null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
  
  // Also set $db for compatibility
  $db = $pdo;
  
  // Check if users table has 'name' column, if not recreate tables
  try {
    $stmt = $pdo->query("PRAGMA table_info(users)");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);
    
    if (!in_array('name', $columns)) {
      // Old schema detected - drop and recreate
      $pdo->exec("DROP TABLE IF EXISTS tasks");
      $pdo->exec("DROP TABLE IF EXISTS users");
    }
  } catch (PDOException $e) {
    // Table doesn't exist yet, that's fine
  }
  
  // Create tables if they don't exist
  $pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  )");
  
  $pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    title VARCHAR(255) NOT NULL,
    is_done INTEGER NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
  )");
  
} catch (PDOException $e) {
  error_log('Database error: ' . $e->getMessage());
  http_response_code(500);
  die('Database connection failed');
}

// Session configuration
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'domain' => '',
  'secure' => $secure,
  'httponly' => true,
  'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; font-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:; connect-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none';");
?>
