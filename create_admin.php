<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    // Connect to database
    $host = $_ENV['DB_HOST'] ?? 'mysql';
    $port = $_ENV['DB_PORT'] ?? '3306';
    $database = $_ENV['DB_DATABASE'] ?? 'show_do_milhao';
    $username = $_ENV['DB_USERNAME'] ?? 'user';
    $password_db = $_ENV['DB_PASSWORD'] ?? 'password';

    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    
    $pdo = new PDO($dsn, $username, $password_db, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);
    
    // Delete existing admin user
    $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
    $stmt->execute(['admin@example.com']);
    
    // Create new admin user with password 'admin123'
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, role, created_at, updated_at) 
        VALUES (?, ?, ?, ?, NOW(), NOW())
    ");
    
    $stmt->execute(['Admin', 'admin@example.com', $password, 'admin']);
    
    echo "✅ Admin user created successfully!\n";
    echo "Email: admin@example.com\n";
    echo "Password: admin123\n";
    echo "Password Hash: $password\n";
    
    // Verify the user was created
    $stmt = $pdo->prepare("SELECT id, name, email, role, password FROM users WHERE email = ?");
    $stmt->execute(['admin@example.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "\n✅ User verified in database:\n";
        echo "ID: {$user['id']}\n";
        echo "Name: {$user['name']}\n";
        echo "Email: {$user['email']}\n";
        echo "Role: {$user['role']}\n";
        echo "Password Hash in DB: {$user['password']}\n";
        
        // Test password verification
        if (password_verify('admin123', $user['password'])) {
            echo "\n✅ Password verification test: PASSED\n";
        } else {
            echo "\n❌ Password verification test: FAILED\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
