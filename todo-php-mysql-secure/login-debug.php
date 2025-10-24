<?php
// DEBUG VERSION - Shows ALL errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<!DOCTYPE html><html><head><title>Login Debug</title></head><body>";
echo "<h1>🔍 DEBUG MODE ENABLED</h1>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";

// Test 1: Check if config.php exists
echo "<h2>Test 1: Config File</h2>";
$config_path = __DIR__ . '/config.php';
if (file_exists($config_path)) {
    echo "✅ config.php exists at: $config_path<br>";
} else {
    echo "❌ config.php NOT FOUND at: $config_path<br>";
}

// Test 2: Try to require config.php
echo "<h2>Test 2: Load Config</h2>";
try {
    require $config_path;
    echo "✅ config.php loaded successfully<br>";
    
    // Test 3: Check database connection
    echo "<h2>Test 3: Database Connection</h2>";
    if (isset($db) && $db instanceof PDO) {
        echo "✅ Database object exists<br>";
        
        // Test 4: Query users table
        echo "<h2>Test 4: Query Users</h2>";
        $stmt = $db->query("SELECT id, email, name, created_at FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "✅ Found " . count($users) . " user(s):<br>";
        echo "<pre>";
        foreach ($users as $user) {
            echo "  - Email: {$user['email']}, Name: {$user['name']}, Created: {$user['created_at']}\n";
        }
        echo "</pre>";
    } else {
        echo "❌ Database connection not available<br>";
    }
} catch (Exception $e) {
    echo "❌ ERROR loading config.php: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Test 5: Check if POST data received
echo "<h2>Test 5: POST Data</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "✅ POST request received<br>";
    echo "Email: " . (isset($_POST['email']) ? htmlspecialchars($_POST['email']) : 'NOT SET') . "<br>";
    echo "Password: " . (isset($_POST['password']) ? '***' : 'NOT SET') . "<br>";
    
    if (isset($_POST['email']) && isset($_POST['password'])) {
        // Test 6: Attempt login
        echo "<h2>Test 6: Login Attempt</h2>";
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        try {
            $stmt = $db->prepare("SELECT id, email, name, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                echo "✅ User found: {$user['email']}<br>";
                echo "Password hash in DB: " . substr($user['password'], 0, 20) . "...<br>";
                
                if (password_verify($password, $user['password'])) {
                    echo "✅ Password matches!<br>";
                    echo "🎉 LOGIN SUCCESSFUL!<br>";
                } else {
                    echo "❌ Password does NOT match<br>";
                }
            } else {
                echo "❌ No user found with email: $email<br>";
            }
        } catch (Exception $e) {
            echo "❌ Database error: " . $e->getMessage() . "<br>";
        }
    }
} else {
    echo "No POST data (page loaded with GET)<br>";
}

// Show login form
echo "<h2>Test Login Form</h2>";
echo '<form method="POST" action="">
    <label>Email: <input type="email" name="email" value="secure@softwwwware.com" required></label><br><br>
    <label>Password: <input type="password" name="password" required></label><br><br>
    <button type="submit">🔐 Test Login</button>
</form>';

echo "</body></html>";
?>
