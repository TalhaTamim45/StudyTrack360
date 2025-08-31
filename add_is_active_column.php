<?php
require_once 'config/database.php';

echo "<h2>Adding is_active column to users table...</h2>";

try {
    // Check if is_active column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_active'");
    $column_exists = $stmt->rowCount() > 0;
    
    if (!$column_exists) {
        // Add is_active column
        $pdo->exec("ALTER TABLE users ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1");
        echo "✅ Successfully added 'is_active' column to users table<br>";
        
        // Update existing users to be active by default
        $pdo->exec("UPDATE users SET is_active = 1 WHERE is_active IS NULL");
        echo "✅ Updated existing users to be active by default<br>";
    } else {
        echo "✅ 'is_active' column already exists in users table<br>";
    }
    
    // Show current table structure
    echo "<h3>Current users table structure:</h3>";
    $stmt = $pdo->query("DESCRIBE users");
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><a href='admin/students.php'>Go to Admin Students Page</a>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
