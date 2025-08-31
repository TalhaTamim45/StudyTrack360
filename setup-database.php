<?php
// Database Setup Script for StudyTrack360
// Run this file once to create the required tables

require_once 'config/database.php';

echo "<h1>StudyTrack360 Database Setup</h1>";
echo "<p>Setting up required database tables...</p>";

try {
    // Create english_course_scores table
    $sql = "CREATE TABLE IF NOT EXISTS `english_course_scores` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) NOT NULL,
        `course_name` varchar(20) NOT NULL,
        `score` decimal(5,2) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `user_course_unique` (`user_id`, `course_name`),
        KEY `user_id` (`user_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ english_course_scores table created successfully!</p>";
    
    // Check if users table exists to add foreign key
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        try {
            $pdo->exec("ALTER TABLE `english_course_scores` 
                       ADD CONSTRAINT `english_course_scores_ibfk_1` 
                       FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE");
            echo "<p style='color: green;'>✅ Foreign key constraint added successfully!</p>";
        } catch (PDOException $e) {
            echo "<p style='color: orange;'>⚠️ Foreign key constraint already exists or couldn't be added: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ Users table not found. Foreign key constraint skipped.</p>";
    }
    
    // Add indexes for better performance
    try {
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_user_id ON english_course_scores(user_id)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_course_name ON english_course_scores(course_name)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_score ON english_course_scores(score)");
        echo "<p style='color: green;'>✅ Performance indexes created successfully!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: orange;'>⚠️ Some indexes already exist: " . $e->getMessage() . "</p>";
    }
    
    echo "<hr>";
    echo "<p style='color: green; font-weight: bold;'>🎉 Database setup completed successfully!</p>";
    echo "<p>You can now:</p>";
    echo "<ul>";
    echo "<li><a href='eligibility.php'>Go to Eligibility Score page</a></li>";
    echo "<li><a href='dashboard.php'>Return to Dashboard</a></li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error setting up database: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}
?>
