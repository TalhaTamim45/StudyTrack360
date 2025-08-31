<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'studytrack360');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to create tables if they don't exist
function createTables($pdo) {
    // Users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('student', 'admin') DEFAULT 'student',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);

    // Student profiles table
    $sql = "CREATE TABLE IF NOT EXISTS student_profiles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        university VARCHAR(100),
        program VARCHAR(100),
        graduation_year INT,
        cgpa DECIMAL(3,2),
        ielts_score DECIMAL(3,1),
        admission_test_score DECIMAL(5,2),
        target_country VARCHAR(50),
        academic_goal TEXT,
        test_prep_status ENUM('not_started', 'in_progress', 'completed') DEFAULT 'not_started',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);

    // CGPA records table
    $sql = "CREATE TABLE IF NOT EXISTS cgpa_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        semester VARCHAR(20) NOT NULL,
        cgpa DECIMAL(3,2) NOT NULL,
        recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);

    // Countries table
    $sql = "CREATE TABLE IF NOT EXISTS countries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        min_cgpa DECIMAL(3,2),
        min_ielts DECIMAL(3,1),
        requirements TEXT,
        costs TEXT,
        deadlines TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);

    // Scholarships table
    $sql = "CREATE TABLE IF NOT EXISTS scholarships (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        country VARCHAR(100) NOT NULL,
        min_cgpa DECIMAL(3,2),
        min_ielts DECIMAL(3,1),
        amount VARCHAR(100),
        deadline DATE,
        requirements TEXT,
        application_link TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);

    // MOI templates table
    $sql = "CREATE TABLE IF NOT EXISTS moi_templates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        content TEXT NOT NULL,
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql);

    // Rejected applications table
    $sql = "CREATE TABLE IF NOT EXISTS rejected_applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        university VARCHAR(100) NOT NULL,
        program VARCHAR(100) NOT NULL,
        country VARCHAR(100) NOT NULL,
        reason TEXT,
        rejection_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);

    // IELTS practice questions table
    $sql = "CREATE TABLE IF NOT EXISTS ielts_questions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        question_type ENUM('reading', 'listening', 'writing', 'speaking') NOT NULL,
        question TEXT NOT NULL,
        options JSON,
        correct_answer TEXT,
        explanation TEXT,
        difficulty ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);

    // Chatbot FAQ table
    $sql = "CREATE TABLE IF NOT EXISTS chatbot_faq (
        id INT AUTO_INCREMENT PRIMARY KEY,
        question TEXT NOT NULL,
        answer TEXT NOT NULL,
        category VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);

    // Insert sample data
    insertSampleData($pdo);
}

function insertSampleData($pdo) {
    // Insert sample countries
    $countries = [
        ['Germany', 3.5, 6.5, 'Bachelor degree, German language proficiency, financial proof', '€10,000-15,000/year', 'Winter: July 15, Summer: January 15'],
        ['UK', 3.0, 6.0, 'Bachelor degree, English proficiency, financial proof', '£15,000-25,000/year', 'January 15 for September intake'],
        ['Canada', 3.0, 6.5, 'Bachelor degree, English/French proficiency, financial proof', 'CAD 20,000-30,000/year', 'January 15 for September intake'],
        ['Australia', 3.0, 6.5, 'Bachelor degree, English proficiency, financial proof', 'AUD 25,000-35,000/year', 'November 30 for February intake'],
        ['USA', 3.0, 6.5, 'Bachelor degree, GRE/GMAT scores, financial proof', 'USD 30,000-50,000/year', 'December 1 for Fall intake']
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO countries (name, min_cgpa, min_ielts, requirements, costs, deadlines) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($countries as $country) {
        $stmt->execute($country);
    }

    // Insert sample scholarships
    $scholarships = [
        ['DAAD Scholarship', 'Germany', 3.5, 6.5, '€850/month', '2024-10-15', 'Excellent academic record, research proposal', 'https://www.daad.de'],
        ['Chevening Scholarship', 'UK', 3.0, 6.5, 'Full tuition + living', '2024-11-02', 'Leadership potential, academic excellence', 'https://www.chevening.org'],
        ['Commonwealth Scholarship', 'UK', 3.0, 6.5, 'Full tuition + living', '2024-12-01', 'Commonwealth citizen, academic merit', 'https://cscuk.fcdo.gov.uk'],
        ['Gates Cambridge', 'UK', 3.5, 7.0, 'Full tuition + living', '2024-12-05', 'Outstanding academic achievement', 'https://www.gatescambridge.org'],
        ['Vanier CGS', 'Canada', 3.5, 6.5, 'CAD 50,000/year', '2024-11-06', 'Research excellence, leadership', 'https://vanier.gc.ca']
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO scholarships (name, country, min_cgpa, min_ielts, amount, deadline, requirements, application_link) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($scholarships as $scholarship) {
        $stmt->execute($scholarship);
    }

    // Insert sample MOI templates
    $templates = [
        ['Computer Science Master\'s', 'I am writing to express my strong interest in pursuing a Master\'s degree in Computer Science at [University Name]. With my strong academic background in [Your Field] and passion for [Specific Interest], I believe this program aligns perfectly with my career goals.'],
        ['Business Administration', 'I am excited to apply for the Master of Business Administration program at [University Name]. My experience in [Your Experience] and academic achievements demonstrate my readiness for this challenging program.'],
        ['Engineering Master\'s', 'I am applying for the Master\'s program in [Engineering Field] at [University Name]. My technical background and research interests in [Specific Area] make me an ideal candidate for this program.']
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO moi_templates (title, content) VALUES (?, ?)");
    foreach ($templates as $template) {
        $stmt->execute($template);
    }

    // Insert sample IELTS questions
    $questions = [
        ['reading', 'What is the main idea of the passage?', '["Option A", "Option B", "Option C", "Option D"]', 'Option A', 'The main idea is typically found in the first paragraph and reinforced throughout the text.'],
        ['listening', 'What does the speaker recommend?', '["Study harder", "Take breaks", "Ask questions", "Practice more"]', 'Take breaks', 'The speaker emphasizes the importance of regular breaks for effective learning.'],
        ['writing', 'Write an essay on the advantages and disadvantages of studying abroad.', '[]', 'Essay should discuss both pros and cons with examples', 'Structure: Introduction, 2-3 advantages, 2-3 disadvantages, conclusion.'],
        ['speaking', 'Describe your hometown.', '[]', 'Should include location, population, notable features, personal opinion', 'Use descriptive language and personal experiences.']
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO ielts_questions (question_type, question, options, correct_answer, explanation) VALUES (?, ?, ?, ?, ?)");
    foreach ($questions as $question) {
        $stmt->execute($question);
    }

    // Insert sample chatbot FAQ
    $faqs = [
        ['What are the minimum requirements for studying in Germany?', 'Germany typically requires a minimum CGPA of 3.5, IELTS 6.5, and German language proficiency (B1/B2 level).', 'requirements'],
        ['When should I apply for scholarships?', 'Most scholarships have deadlines 6-12 months before the academic year starts. Popular ones like Chevening close in November.', 'scholarships'],
        ['How much does it cost to study abroad?', 'Costs vary by country: Germany €10,000-15,000/year, UK £15,000-25,000/year, USA $30,000-50,000/year.', 'costs'],
        ['What documents do I need for visa application?', 'Typically: passport, acceptance letter, financial proof, IELTS scores, health insurance, and bank statements.', 'visa'],
        ['How can I improve my chances of acceptance?', 'Focus on maintaining high CGPA (3.5+), strong IELTS scores (7.0+), relevant experience, and compelling personal statement.', 'tips']
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO chatbot_faq (question, answer, category) VALUES (?, ?, ?)");
    foreach ($faqs as $faq) {
        $stmt->execute($faq);
    }
}

// Create tables when this file is included
createTables($pdo);
?>
