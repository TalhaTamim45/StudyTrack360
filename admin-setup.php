<?php
// Admin System Setup Script for StudyTrack360
// Run this file once to create the required admin tables and demo user

require_once 'config/database.php';

echo "<h1>StudyTrack360 Admin System Setup</h1>";
echo "<p>Setting up required admin database tables and demo user...</p>";

try {
    // Create admins table
    $sql = "CREATE TABLE IF NOT EXISTS `admins` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL UNIQUE,
        `password` varchar(255) NOT NULL,
        `email` varchar(100) NOT NULL,
        `role` enum('super_admin', 'admin', 'moderator') NOT NULL DEFAULT 'admin',
        `full_name` varchar(100) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        `last_login` timestamp NULL,
        `is_active` tinyint(1) NOT NULL DEFAULT 1,
        PRIMARY KEY (`id`),
        UNIQUE KEY `username` (`username`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ admins table created successfully!</p>";
    
    // Create demo admin user
    $demo_username = 'admin';
    $demo_password = 'admin123';
    $demo_email = 'admin@studytrack360.com';
    $demo_full_name = 'System Administrator';
    $demo_role = 'super_admin';
    
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt->execute([$demo_username]);
    
    if ($stmt->rowCount() == 0) {
        // Create demo admin user
        $hashed_password = password_hash($demo_password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO admins (username, password, email, role, full_name) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$demo_username, $hashed_password, $demo_email, $demo_role, $demo_full_name]);
        
        echo "<p style='color: green;'>✅ Demo admin user created successfully!</p>";
        echo "<p style='color: blue;'>📋 Demo Admin Credentials:</p>";
        echo "<ul style='color: blue;'>";
        echo "<li><strong>Username:</strong> {$demo_username}</li>";
        echo "<li><strong>Password:</strong> {$demo_password}</li>";
        echo "<li><strong>Role:</strong> {$demo_role}</li>";
        echo "<li><strong>Email:</strong> {$demo_email}</li>";
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>⚠️ Demo admin user already exists</p>";
    }
    
    // Create admin_logs table for tracking admin activities
    $sql = "CREATE TABLE IF NOT EXISTS `admin_logs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `admin_id` int(11) NOT NULL,
        `action` varchar(100) NOT NULL,
        `description` text,
        `ip_address` varchar(45),
        `user_agent` text,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `admin_id` (`admin_id`),
        KEY `action` (`action`),
        KEY `created_at` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ admin_logs table created successfully!</p>";
    
    // Add indexes for better performance
    try {
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_admin_username ON admins(username)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_admin_role ON admins(role)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_admin_active ON admins(is_active)");
        echo "<p style='color: green;'>✅ Performance indexes created successfully!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Some indexes already exist: " . $e->getMessage() . "</p>";
    }
    
    // Log the setup action
    try {
        $admin_id = $pdo->query("SELECT id FROM admins WHERE username = 'admin' LIMIT 1")->fetch()['id'];
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$admin_id, 'system_setup', 'Admin system setup completed', $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
        echo "<p style='color: green;'>✅ Setup action logged successfully!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Could not log setup action: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    echo "<p style='color: green; font-weight: bold;'>🎉 Admin system setup completed successfully!</p>";
    echo "<p>You can now:</p>";
    echo "<ul>";
    echo "<li><a href='admin-login.php' style='color: blue;'>Login to Admin Panel</a></li>";
    echo "<li><a href='admin/dashboard.php' style='color: blue;'>Go to Admin Dashboard</a></li>";
    echo "<li><a href='index.php' style='color: blue;'>Return to Main Site</a></li>";
    echo "</ul>";
    
    echo "<div style='background: #f0f9ff; border: 1px solid #3b82f6; padding: 15px; border-radius: 8px; margin-top: 20px;'>";
    echo "<h3 style='color: #1e40af; margin-top: 0;'>🔐 Admin Access Information</h3>";
    echo "<p><strong>Admin Login URL:</strong> <code>admin-login.php</code></p>";
    echo "<p><strong>Demo Username:</strong> <code>admin</code></p>";
    echo "<p><strong>Demo Password:</strong> <code>admin123</code></p>";
    echo "<p><strong>Admin Dashboard:</strong> <code>admin/dashboard.php</code></p>";
    echo "<p style='color: #dc2626; font-weight: bold;'>⚠️ IMPORTANT: Change the default password after first login!</p>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error setting up admin system: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}
?>
