<?php
// Complete Admin System Setup Script for StudyTrack360
// This script creates all necessary tables for the admin system to work properly

require_once 'config/database.php';

echo "<h1>StudyTrack360 Complete Admin System Setup</h1>";
echo "<p>Setting up all required admin database tables and demo user...</p>";

try {
    // First, check if admins table exists and drop it if it has issues
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>⚠️ admins table already exists. Dropping and recreating to fix constraints...</p>";
        $pdo->exec("DROP TABLE IF EXISTS `admins`");
        echo "<p style='color: green;'>✅ Old admins table dropped successfully!</p>";
    }
    
    // Check if admin_logs table exists and drop it if it has issues
    $stmt = $pdo->query("SHOW TABLES LIKE 'admin_logs'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>⚠️ admin_logs table already exists. Dropping and recreating...</p>";
        $pdo->exec("DROP TABLE IF EXISTS `admin_logs`");
        echo "<p style='color: green;'>✅ Old admin_logs table dropped successfully!</p>";
    }
    
    // Create admins table with proper structure
    $sql = "CREATE TABLE `admins` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL,
        `password` varchar(255) NOT NULL,
        `email` varchar(100) NOT NULL,
        `role` enum('super_admin', 'admin', 'moderator') NOT NULL DEFAULT 'admin',
        `full_name` varchar(100) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        `last_login` timestamp NULL,
        `is_active` tinyint(1) NOT NULL DEFAULT 1,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ admins table created successfully!</p>";
    
    // Add unique constraints separately to avoid conflicts
    try {
        $pdo->exec("ALTER TABLE `admins` ADD UNIQUE KEY `username` (`username`)");
        echo "<p style='color: green;'>✅ Username unique constraint added!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Username constraint already exists: " . $e->getMessage() . "</p>";
    }
    
    try {
        $pdo->exec("ALTER TABLE `admins` ADD UNIQUE KEY `email` (`email`)");
        echo "<p style='color: green;'>✅ Email unique constraint added!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Email constraint already exists: " . $e->getMessage() . "</p>";
    }
    
    // Create admin_logs table
    $sql = "CREATE TABLE `admin_logs` (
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
    
    // Create countries table if it doesn't exist
    $stmt = $pdo->query("SHOW TABLES LIKE 'countries'");
    if ($stmt->rowCount() == 0) {
        $sql = "CREATE TABLE `countries` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(100) NOT NULL,
            `min_cgpa` decimal(3,2) DEFAULT NULL,
            `min_ielts` decimal(3,1) DEFAULT NULL,
            `requirements` text,
            `deadlines` text,
            `costs` text,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `name` (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "<p style='color: green;'>✅ countries table created successfully!</p>";
        
        // Add some sample countries
        $sample_countries = [
            ['Germany', 3.5, 6.5, 'Bachelor degree, Language certificate, Financial proof', 'Winter: July 15, Summer: January 15', 'No tuition fees, Living costs: €850/month'],
            ['USA', 3.0, 6.5, 'Bachelor degree, GRE scores, Letters of recommendation', 'Fall: December 1, Spring: October 1', 'Tuition: $20,000-50,000/year, Living: $15,000-25,000/year'],
            ['UK', 3.2, 6.5, 'Bachelor degree, Personal statement, References', 'Fall: January 15, Spring: October 1', 'Tuition: £15,000-30,000/year, Living: £12,000-18,000/year'],
            ['Canada', 3.0, 6.5, 'Bachelor degree, Language proficiency, Financial support', 'Fall: March 1, Winter: September 1', 'Tuition: CAD 20,000-40,000/year, Living: CAD 15,000-25,000/year'],
            ['Australia', 3.0, 6.5, 'Bachelor degree, English proficiency, Health insurance', 'Semester 1: November 30, Semester 2: May 31', 'Tuition: AUD 25,000-45,000/year, Living: AUD 20,000-30,000/year']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO countries (name, min_cgpa, min_ielts, requirements, deadlines, costs) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($sample_countries as $country) {
            $stmt->execute($country);
        }
        echo "<p style='color: green;'>✅ Sample countries added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>ℹ️ countries table already exists</p>";
    }
    
    // Create scholarships table if it doesn't exist
    $stmt = $pdo->query("SHOW TABLES LIKE 'scholarships'");
    if ($stmt->rowCount() == 0) {
        $sql = "CREATE TABLE `scholarships` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(200) NOT NULL,
            `country` varchar(100) DEFAULT NULL,
            `min_cgpa` decimal(3,2) DEFAULT NULL,
            `min_ielts` decimal(3,1) DEFAULT NULL,
            `amount` text,
            `deadline` text,
            `eligibility` text,
            `description` text,
            `website` varchar(500) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `country` (`country`),
            KEY `min_cgpa` (`min_cgpa`),
            KEY `min_ielts` (`min_ielts`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "<p style='color: green;'>✅ scholarships table created successfully!</p>";
        
        // Add some sample scholarships
        $sample_scholarships = [
            ['Chevening Scholarship', 'UK', 3.5, 6.5, 'Full tuition + £1,100/month', 'November 2, 2024', 'Leadership potential, Academic excellence', 'Fully-funded master\'s degree in the UK', 'https://www.chevening.org'],
            ['DAAD Scholarship', 'Germany', 3.5, 6.5, '€850/month + health insurance', 'October 15, 2024', 'German language skills, Research proposal', 'Master\'s and PhD studies in Germany', 'https://www.daad.de'],
            ['Fulbright Scholarship', 'USA', 3.0, 6.5, 'Full tuition + living allowance', 'October 15, 2024', 'Academic merit, Leadership qualities', 'Graduate study in the United States', 'https://fulbright.org'],
            ['Commonwealth Scholarship', 'UK', 3.2, 6.5, 'Full tuition + £1,200/month', 'December 1, 2024', 'Commonwealth citizen, Academic excellence', 'Master\'s and PhD in the UK', 'https://cscuk.fcdo.gov.uk'],
            ['Australia Awards', 'Australia', 3.0, 6.5, 'Full tuition + AUD 30,000/year', 'April 30, 2024', 'Leadership potential, Development focus', 'Undergraduate and postgraduate studies', 'https://www.australiaawards.gov.au']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO scholarships (name, country, min_cgpa, min_ielts, amount, deadline, eligibility, description, website) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_scholarships as $scholarship) {
            $stmt->execute($scholarship);
        }
        echo "<p style='color: green;'>✅ Sample scholarships added successfully!</p>";
    } else {
        echo "<p style='color: blue;'>ℹ️ scholarships table already exists</p>";
    }
    
    // Create demo admin user
    $demo_username = 'admin';
    $demo_password = 'admin123';
    $demo_email = 'admin@studytrack360.com';
    $demo_full_name = 'System Administrator';
    $demo_role = 'super_admin';
    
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
    
    // Add indexes for better performance
    try {
        $pdo->exec("CREATE INDEX idx_admin_username ON admins(username)");
        $pdo->exec("CREATE INDEX idx_admin_role ON admins(role)");
        $pdo->exec("CREATE INDEX idx_admin_active ON admins(is_active)");
        echo "<p style='color: green;'>✅ Performance indexes created successfully!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Some indexes already exist: " . $e->getMessage() . "</p>";
    }
    
    // Log the setup action
    try {
        $admin_id = $pdo->query("SELECT id FROM admins WHERE username = 'admin' LIMIT 1")->fetch()['id'];
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$admin_id, 'system_setup', 'Complete admin system setup completed', $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
        echo "<p style='color: green;'>✅ Setup action logged successfully!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Could not log setup action: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    echo "<p style='color: green; font-weight: bold;'>🎉 Complete admin system setup completed successfully!</p>";
    echo "<p>You can now:</p>";
    echo "<ul>";
    echo "<li><a href='admin-login.php' style='color: blue;'>Login to Admin Panel</a></li>";
    echo "<li><a href='admin/dashboard.php' style='color: blue;'>Go to Admin Dashboard</a></li>";
    echo "<li><a href='admin/students.php' style='color: blue;'>Manage Students</a></li>";
    echo "<li><a href='admin/countries.php' style='color: blue;'>Manage Countries</a></li>";
    echo "<li><a href='admin/scholarships.php' style='color: blue;'>Manage Scholarships</a></li>";
    echo "<li><a href='admin/reports.php' style='color: blue;'>View Reports</a></li>";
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
    
    echo "<div style='background: #f0fdf4; border: 1px solid #22c55e; padding: 15px; border-radius: 8px; margin-top: 20px;'>";
    echo "<h3 style='color: #15803d; margin-top: 0;'>✅ What Was Created</h3>";
    echo "<ul>";
    echo "<li><strong>admins</strong> table - Admin user management</li>";
    echo "<li><strong>admin_logs</strong> table - Admin activity tracking</li>";
    echo "<li><strong>countries</strong> table - Country guidelines (with sample data)</li>";
    echo "<li><strong>scholarships</strong> table - Scholarship database (with sample data)</li>";
    echo "<li><strong>Demo admin user</strong> - Username: admin, Password: admin123</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error setting up admin system: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
    
    // Show more detailed error information
    echo "<div style='background: #fef2f2; border: 1px solid #dc2626; padding: 15px; border-radius: 8px; margin-top: 20px;'>";
    echo "<h3 style='color: #dc2626; margin-top: 0;'>🔍 Debug Information</h3>";
    echo "<p><strong>Error Code:</strong> " . $e->getCode() . "</p>";
    echo "<p><strong>Error Message:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . "</p>";
    echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
    echo "</div>";
}
?>
