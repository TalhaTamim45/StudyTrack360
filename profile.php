<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success = '';
$error = '';

// Get current user profile
try {
    $stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $profile = $stmt->fetch();
    
    if (!$profile) {
        // Create profile if it doesn't exist
        $stmt = $pdo->prepare("INSERT INTO student_profiles (user_id, full_name, email, phone, date_of_birth, nationality, current_institution, current_major, current_year, cgpa, ielts_score, english_test_score, target_countries, academic_goals, test_preparation, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$_SESSION['user_id'], '', '', '', '', '', '', '', '', 0, 0, 0, '', '', '']);
        
        $stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $profile = $stmt->fetch();
    }
} catch (PDOException $e) {
    $error = 'Failed to load profile: ' . $e->getMessage();
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $date_of_birth = trim($_POST['date_of_birth']);
        $nationality = trim($_POST['nationality']);
        $current_institution = trim($_POST['current_institution']);
        $current_major = trim($_POST['current_major']);
        $current_year = trim($_POST['current_year']);
        $cgpa = floatval($_POST['cgpa']);
        $ielts_score = floatval($_POST['ielts_score']);
        $english_test_score = floatval($_POST['english_test_score']);
        $target_countries = trim($_POST['target_countries']);
        $academic_goals = trim($_POST['academic_goals']);
        $test_preparation = trim($_POST['test_preparation']);
        
        // Validation
        if (empty($full_name)) {
            $error = 'Full name is required';
        } elseif (empty($email)) {
            $error = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address';
        } elseif ($cgpa < 0 || $cgpa > 4) {
            $error = 'CGPA must be between 0 and 4';
        } elseif ($ielts_score < 0 || $ielts_score > 9) {
            $error = 'IELTS score must be between 0 and 9';
        } elseif ($english_test_score < 0 || $english_test_score > 100) {
            $error = 'English test score must be between 0 and 100';
        } else {
            // Update profile
            $stmt = $pdo->prepare("UPDATE student_profiles SET 
                full_name = ?, email = ?, phone = ?, date_of_birth = ?, nationality = ?,
                current_institution = ?, current_major = ?, current_year = ?, cgpa = ?,
                ielts_score = ?, english_test_score = ?, target_countries = ?,
                academic_goals = ?, test_preparation = ?, updated_at = NOW()
                WHERE user_id = ?");
            
            $stmt->execute([
                $full_name, $email, $phone, $date_of_birth, $nationality,
                $current_institution, $current_major, $current_year, $cgpa,
                $ielts_score, $english_test_score, $target_countries,
                $academic_goals, $test_preparation, $_SESSION['user_id']
            ]);
            
            // Update user table email if changed
            if ($email !== $_SESSION['email']) {
                $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
                $stmt->execute([$email, $_SESSION['user_id']]);
                $_SESSION['email'] = $email;
            }
            
            $success = 'Profile updated successfully!';
            
            // Refresh profile data
            $stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $profile = $stmt->fetch();
        }
    } catch (PDOException $e) {
        $error = 'Failed to update profile: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <?php include 'components/navigation.php'; ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Profile</h1>
            <p class="text-gray-600">Update your personal and academic information</p>
        </div>

        <?php if ($success): ?>
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Profile Form -->
        <div class="bg-white rounded-lg shadow">
            <form method="POST" class="p-6 space-y-6">
                <!-- Personal Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" name="full_name" id="full_name" required 
                                value="<?php echo htmlspecialchars($profile['full_name'] ?? ''); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                            <input type="email" name="email" id="email" required 
                                value="<?php echo htmlspecialchars($profile['email'] ?? ''); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="tel" name="phone" id="phone" 
                                value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" 
                                value="<?php echo htmlspecialchars($profile['date_of_birth'] ?? ''); ?>"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="nationality" class="block text-sm font-medium text-gray-700">Nationality</label>
                            <input type="text" name="nationality" id="nationality" 
                                value="<?php echo htmlspecialchars($profile['nationality'] ?? ''); ?>"
                                placeholder="e.g., Pakistani, Indian, American"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Academic Information -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Academic Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="current_institution" class="block text-sm font-medium text-gray-700">Current Institution</label>
                            <input type="text" name="current_institution" id="current_institution" 
                                value="<?php echo htmlspecialchars($profile['current_institution'] ?? ''); ?>"
                                placeholder="e.g., University of Engineering and Technology"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="current_major" class="block text-sm font-medium text-gray-700">Current Major/Field</label>
                            <input type="text" name="current_major" id="current_major" 
                                value="<?php echo htmlspecialchars($profile['current_major'] ?? ''); ?>"
                                placeholder="e.g., Computer Science, Engineering"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="current_year" class="block text-sm font-medium text-gray-700">Current Year</label>
                            <select name="current_year" id="current_year" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Year</option>
                                <option value="1st Year" <?php echo ($profile['current_year'] ?? '') === '1st Year' ? 'selected' : ''; ?>>1st Year</option>
                                <option value="2nd Year" <?php echo ($profile['current_year'] ?? '') === '2nd Year' ? 'selected' : ''; ?>>2nd Year</option>
                                <option value="3rd Year" <?php echo ($profile['current_year'] ?? '') === '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                                <option value="4th Year" <?php echo ($profile['current_year'] ?? '') === '4th Year' ? 'selected' : ''; ?>>4th Year</option>
                                <option value="Graduate" <?php echo ($profile['current_year'] ?? '') === 'Graduate' ? 'selected' : ''; ?>>Graduate</option>
                            </select>
                        </div>
                        <div>
                            <label for="cgpa" class="block text-sm font-medium text-gray-700">Current CGPA</label>
                            <input type="number" name="cgpa" id="cgpa" step="0.01" min="0" max="4"
                                value="<?php echo htmlspecialchars($profile['cgpa'] ?? ''); ?>"
                                placeholder="0.00 - 4.00"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Test Scores -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Test Scores</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="ielts_score" class="block text-sm font-medium text-gray-700">IELTS Score</label>
                            <input type="number" name="ielts_score" id="ielts_score" step="0.5" min="0" max="9"
                                value="<?php echo htmlspecialchars($profile['ielts_score'] ?? ''); ?>"
                                placeholder="0.0 - 9.0"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="english_test_score" class="block text-sm font-medium text-gray-700">English Test Score (%)</label>
                            <input type="number" name="english_test_score" id="english_test_score" step="1" min="0" max="100"
                                value="<?php echo htmlspecialchars($profile['english_test_score'] ?? ''); ?>"
                                placeholder="0 - 100"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Study Abroad Goals -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Study Abroad Goals</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="target_countries" class="block text-sm font-medium text-gray-700">Target Countries</label>
                            <input type="text" name="target_countries" id="target_countries" 
                                value="<?php echo htmlspecialchars($profile['target_countries'] ?? ''); ?>"
                                placeholder="e.g., Germany, UK, Canada, Australia"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="academic_goals" class="block text-sm font-medium text-gray-700">Academic Goals</label>
                            <textarea name="academic_goals" id="academic_goals" rows="3"
                                placeholder="Describe your academic goals and what you want to achieve..."
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($profile['academic_goals'] ?? ''); ?></textarea>
                        </div>
                        <div>
                            <label for="test_preparation" class="block text-sm font-medium text-gray-700">Test Preparation Status</label>
                            <select name="test_preparation" id="test_preparation" 
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Status</option>
                                <option value="Not Started" <?php echo ($profile['test_preparation'] ?? '') === 'Not Started' ? 'selected' : ''; ?>>Not Started</option>
                                <option value="In Progress" <?php echo ($profile['test_preparation'] ?? '') === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="Completed" <?php echo ($profile['test_preparation'] ?? '') === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="Planning to Retake" <?php echo ($profile['test_preparation'] ?? '') === 'Planning to Retake' ? 'selected' : ''; ?>>Planning to Retake</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="dashboard.php" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
