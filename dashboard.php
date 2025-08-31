<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user profile
$stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();

// Get CGPA records for chart
$stmt = $pdo->prepare("SELECT * FROM cgpa_records WHERE user_id = ? ORDER BY recorded_at ASC");
$stmt->execute([$_SESSION['user_id']]);
$cgpa_records = $stmt->fetchAll();

// Calculate eligibility score
$eligibility_score = 0;
$feedback = '';
if ($profile) {
    $cgpa_score = 0;
    $ielts_score = 0;
    $test_score = 0;
    
    if ($profile['cgpa']) {
        $cgpa_score = min(40, ($profile['cgpa'] / 4.0) * 40);
    }
    if ($profile['ielts_score']) {
        $ielts_score = min(30, ($profile['ielts_score'] / 9.0) * 30);
    }
    if ($profile['admission_test_score']) {
        $test_score = min(30, ($profile['admission_test_score'] / 100) * 30);
    }
    
    $eligibility_score = round($cgpa_score + $ielts_score + $test_score);
    
    if ($eligibility_score >= 80) {
        $feedback = 'High Chance - Excellent profile!';
    } elseif ($eligibility_score >= 60) {
        $feedback = 'Good Chance - Strong application';
    } elseif ($eligibility_score >= 40) {
        $feedback = 'Moderate Chance - Consider improvements';
    } else {
        $feedback = 'Needs Improvement - Focus on academics and tests';
    }
}

// Get recent CGPA for risk assessment
$current_cgpa = null;
if (!empty($cgpa_records)) {
    $current_cgpa = end($cgpa_records)['cgpa'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>

    <!-- Dashboard Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">
                Welcome back, <?php echo htmlspecialchars($profile['full_name'] ?? $_SESSION['username']); ?>!
            </h2>
            <p class="text-gray-600">Track your progress and plan your study abroad journey</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Current CGPA</p>
                        <p class="text-2xl font-semibold text-gray-900">
                            <?php echo $current_cgpa ? number_format($current_cgpa, 2) : 'N/A'; ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">IELTS Score</p>
                        <p class="text-2xl font-semibold text-gray-900">
                            <?php echo $profile['ielts_score'] ? number_format($profile['ielts_score'], 1) : 'N/A'; ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9m0-9c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Target Country</p>
                        <p class="text-2xl font-semibold text-gray-900">
                            <?php echo htmlspecialchars($profile['target_country'] ?? 'Not Set'); ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Test Prep</p>
                        <p class="text-2xl font-semibold text-gray-900">
                            <?php echo ucfirst(str_replace('_', ' ', $profile['test_prep_status'] ?? 'not_started')); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Eligibility Score -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Eligibility Score</h3>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 text-white text-4xl font-bold mb-4">
                            <?php echo $eligibility_score; ?>
                        </div>
                        <p class="text-2xl font-semibold text-gray-900 mb-2">/ 100</p>
                        <p class="text-lg text-gray-600 mb-4"><?php echo $feedback; ?></p>
                        <a href="eligibility.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200">
                            View Eligibility
                        </a>
                    </div>
                </div>

                <!-- CGPA Progress Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">CGPA Progress</h3>
                    <?php if (!empty($cgpa_records)): ?>
                        <canvas id="cgpaChart" width="400" height="200"></canvas>
                        <?php if ($current_cgpa && $current_cgpa < 3.0): ?>
                            <div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                                ⚠️ <strong>At Risk:</strong> Your current CGPA is below the recommended threshold. Focus on improving your academic performance.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">No CGPA records yet</p>
                            <a href="cgpa-tracker.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                Add First CGPA
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-8">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="cgpa-tracker.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            📊 Update CGPA
                        </a>
                        <a href="country-guidelines.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            🌍 View Country Guidelines
                        </a>
                        <a href="scholarship-matcher.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            💰 Find Scholarships
                        </a>
                        <a href="moi-generator.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            ✍️ Generate MOI Letter
                        </a>
                        <a href="ielts-practice.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            📝 IELTS Practice
                        </a>
                        <a href="eligibility.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            🎯 Eligibility Score
                        </a>
                        <a href="profile.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            👤 Edit Profile
                        </a>
                        <a href="chatbot.php" class="block w-full text-left px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150">
                            🤖 AI Chatbot Support
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Recent Activity</h3>
                    <div class="space-y-3">
                        <?php if (!empty($cgpa_records)): ?>
                            <div class="flex items-center text-sm text-gray-600">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                <span>CGPA updated: <?php echo number_format(end($cgpa_records)['cgpa'], 2); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="flex items-center text-sm text-gray-600">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                            <span>Profile created</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        <?php if (!empty($cgpa_records)): ?>
        // CGPA Chart
        const ctx = document.getElementById('cgpaChart').getContext('2d');
        const cgpaData = <?php echo json_encode(array_column($cgpa_records, 'cgpa')); ?>;
        const labels = <?php echo json_encode(array_column($cgpa_records, 'semester')); ?>;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'CGPA',
                    data: cgpaData,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 0,
                        max: 4,
                        ticks: {
                            stepSize: 0.5
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        <?php endif; ?>
    </script>
    
    <!-- AI Chatbot Popup -->
    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
