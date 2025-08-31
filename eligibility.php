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

// Get user profile and current scores
try {
    $stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $profile = $stmt->fetch();
    
    // Get English course scores
    try {
        $stmt = $pdo->prepare("SELECT * FROM english_course_scores WHERE user_id = ? ORDER BY course_name ASC");
        $stmt->execute([$_SESSION['user_id']]);
        $english_scores = $stmt->fetchAll();
    } catch (PDOException $e) {
        // If table doesn't exist, create empty array
        if (strpos($e->getMessage(), "doesn't exist") !== false) {
            $english_scores = [];
            $error = 'Please run the database setup script first. The english_course_scores table is missing.';
        } else {
            $english_scores = [];
            $error = 'Failed to load English scores: ' . $e->getMessage();
        }
    }
    
    // Get CGPA records
    $stmt = $pdo->prepare("SELECT * FROM cgpa_records WHERE user_id = ? ORDER BY recorded_at DESC LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $latest_cgpa = $stmt->fetch();
    
} catch (PDOException $e) {
    $error = 'Failed to load data: ' . $e->getMessage();
}

// Handle form submission for English scores
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $eng101_score = floatval($_POST['eng101_score']);
        $eng103_score = floatval($_POST['eng103_score']);
        $eng105_score = floatval($_POST['eng105_score']);
        
        // Validation
        if ($eng101_score < 0 || $eng101_score > 100) {
            $error = 'ENG101 score must be between 0 and 100';
        } elseif ($eng103_score < 0 || $eng103_score > 100) {
            $error = 'ENG103 score must be between 0 and 100';
        } elseif ($eng105_score < 0 || $eng105_score > 100) {
            $error = 'ENG105 score must be between 0 and 100';
        } else {
            // Insert or update English course scores
            $courses = [
                ['ENG101', $eng101_score],
                ['ENG103', $eng103_score],
                ['ENG105', $eng105_score]
            ];
            
            foreach ($courses as $course) {
                $stmt = $pdo->prepare("INSERT INTO english_course_scores (user_id, course_name, score, updated_at) 
                                     VALUES (?, ?, ?, NOW()) 
                                     ON DUPLICATE KEY UPDATE score = ?, updated_at = NOW()");
                $stmt->execute([$_SESSION['user_id'], $course[0], $course[1], $course[1]]);
            }
            
            $success = 'English course scores updated successfully!';
            
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM english_course_scores WHERE user_id = ? ORDER BY course_name ASC");
            $stmt->execute([$_SESSION['user_id']]);
            $english_scores = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $error = 'Failed to update scores: ' . $e->getMessage();
    }
}

// Calculate eligibility scores
$cgpa_score = 0;
$english_score = 0;
$overall_score = 0;
$eligibility_level = '';
$recommendations = [];

// Initialize $latest_cgpa if it's null
if (!$latest_cgpa) {
    $latest_cgpa = null;
}

if ($profile && $latest_cgpa) {
    // CGPA Score (40% weight)
    $cgpa = $latest_cgpa['cgpa'];
    $cgpa_score = min(40, ($cgpa / 4.0) * 40);
    
    // English Score (60% weight)
    if (!empty($english_scores)) {
        $total_english = array_sum(array_column($english_scores, 'score'));
        $avg_english = $total_english / count($english_scores);
        $english_score = min(60, ($avg_english / 100) * 60);
    }
    
    $overall_score = round($cgpa_score + $english_score);
    
    // Determine eligibility level
    if ($overall_score >= 85) {
        $eligibility_level = 'Excellent';
        $recommendations = [
            'Top-tier universities (Harvard, MIT, Oxford, Cambridge)',
            'Full scholarships and grants',
            'Competitive programs worldwide',
            'Research opportunities'
        ];
    } elseif ($overall_score >= 75) {
        $eligibility_level = 'Very Good';
        $recommendations = [
            'Top 100 universities globally',
            'Partial scholarships available',
            'Most competitive programs',
            'Strong application profile'
        ];
    } elseif ($overall_score >= 65) {
        $eligibility_level = 'Good';
        $recommendations = [
            'Top 200 universities globally',
            'Some scholarship opportunities',
            'Many competitive programs',
            'Good application chances'
        ];
    } elseif ($overall_score >= 55) {
        $eligibility_level = 'Fair';
        $recommendations = [
            'Mid-tier universities',
            'Limited scholarship options',
            'Standard programs',
            'Consider improving scores'
        ];
    } else {
        $eligibility_level = 'Needs Improvement';
        $recommendations = [
            'Focus on academic improvement',
            'Retake English courses if possible',
            'Consider foundation programs',
            'Build stronger profile'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eligibility Score - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <?php include 'components/navigation.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Eligibility Score Calculator</h1>
            <p class="text-gray-600">Track your academic progress and see your eligibility for scholarships and universities</p>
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Score Input and Current Status -->
            <div class="lg:col-span-1 space-y-6">
                <!-- English Course Scores Input -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Update English Course Scores</h3>
                    <form method="POST" class="space-y-4">
                        <div>
                            <label for="eng101_score" class="block text-sm font-medium text-gray-700">ENG101 Score (%)</label>
                            <input type="number" name="eng101_score" id="eng101_score" step="0.1" min="0" max="100"
                                value="<?php echo htmlspecialchars($english_scores[0]['score'] ?? ''); ?>"
                                placeholder="0 - 100"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="eng103_score" class="block text-sm font-medium text-gray-700">ENG103 Score (%)</label>
                            <input type="number" name="eng103_score" id="eng103_score" step="0.1" min="0" max="100"
                                value="<?php echo htmlspecialchars($english_scores[1]['score'] ?? ''); ?>"
                                placeholder="0 - 100"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="eng105_score" class="block text-sm font-medium text-gray-700">ENG105 Score (%)</label>
                            <input type="number" name="eng105_score" id="eng105_score" step="0.1" min="0" max="100"
                                value="<?php echo htmlspecialchars($english_scores[2]['score'] ?? ''); ?>"
                                placeholder="0 - 100"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Update Scores
                        </button>
                    </form>
                </div>

                <!-- Current Scores Display -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Current Scores</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Current CGPA:</span>
                            <span class="font-semibold text-lg">
                                <?php echo $latest_cgpa ? number_format($latest_cgpa['cgpa'], 2) : 'N/A'; ?>
                            </span>
                        </div>
                        <?php if (!empty($english_scores)): ?>
                            <?php foreach ($english_scores as $score): ?>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600"><?php echo htmlspecialchars($score['course_name']); ?>:</span>
                                    <span class="font-semibold"><?php echo number_format($score['score'], 1); ?>%</span>
                                </div>
                            <?php endforeach; ?>
                            <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                                <span class="text-gray-600 font-medium">Average English:</span>
                                <span class="font-semibold text-lg text-blue-600">
                                    <?php 
                                    $avg_english = array_sum(array_column($english_scores, 'score')) / count($english_scores);
                                    echo number_format($avg_english, 1) . '%';
                                    ?>
                                </span>
                            </div>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm">No English scores entered yet</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column - Eligibility Score and Charts -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Main Eligibility Score -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Your Eligibility Score</h3>
                    <?php if ($overall_score > 0): ?>
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-40 h-40 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 text-white text-5xl font-bold mb-4 shadow-lg">
                                <?php echo $overall_score; ?>
                            </div>
                            <p class="text-2xl font-semibold text-gray-900 mb-2">/ 100</p>
                            <div class="inline-flex items-center px-4 py-2 rounded-full text-lg font-semibold mb-4
                                <?php 
                                if ($overall_score >= 85) echo 'bg-green-100 text-green-800';
                                elseif ($overall_score >= 75) echo 'bg-blue-100 text-blue-800';
                                elseif ($overall_score >= 65) echo 'bg-yellow-100 text-yellow-800';
                                elseif ($overall_score >= 55) echo 'bg-orange-100 text-orange-800';
                                else echo 'bg-red-100 text-red-800';
                                ?>">
                                <?php echo $eligibility_level; ?>
                            </div>
                            <p class="text-gray-600 mb-4">Based on CGPA (40%) and English scores (60%)</p>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">Enter your scores to see your eligibility</p>
                            <p class="text-sm text-gray-400">Update your CGPA and English course scores above</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Score Breakdown Chart -->
                <?php if ($overall_score > 0): ?>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Score Breakdown</h3>
                        <div class="h-64">
                            <canvas id="scoreChart"></canvas>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Recommendations -->
                <?php if (!empty($recommendations)): ?>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Recommendations</h3>
                        <div class="space-y-3">
                            <?php foreach ($recommendations as $recommendation): ?>
                                <div class="flex items-start space-x-3">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                                    <p class="text-gray-700"><?php echo htmlspecialchars($recommendation); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Progress Tracking -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Progress Tracking</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600"><?php echo number_format($cgpa_score, 1); ?></div>
                            <div class="text-sm text-gray-600">CGPA Score (40%)</div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo ($cgpa_score/40)*100; ?>%"></div>
                            </div>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-2xl font-bold text-green-600"><?php echo number_format($english_score, 1); ?></div>
                            <div class="text-sm text-gray-600">English Score (60%)</div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo ($english_score/60)*100; ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        <?php if ($overall_score > 0): ?>
        // Score Breakdown Chart
        const ctx = document.getElementById('scoreChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['CGPA Score', 'English Score'],
                datasets: [{
                    data: [<?php echo $cgpa_score; ?>, <?php echo $english_score; ?>],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(34, 197, 94, 0.8)'
                    ],
                    borderColor: [
                        'rgba(59, 130, 246, 1)',
                        'rgba(34, 197, 94, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed.toFixed(1) + ' points';
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>
    </script>

    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
