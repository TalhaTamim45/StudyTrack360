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

// Handle CGPA submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $semester = trim($_POST['semester']);
    $cgpa = floatval($_POST['cgpa']);
    
    if (empty($semester)) {
        $error = 'Please enter semester name';
    } elseif ($cgpa < 0 || $cgpa > 4) {
        $error = 'CGPA must be between 0 and 4';
    } else {
        try {
            // Check if semester already exists
            $stmt = $pdo->prepare("SELECT id FROM cgpa_records WHERE user_id = ? AND semester = ?");
            $stmt->execute([$_SESSION['user_id'], $semester]);
            
            if ($stmt->rowCount() > 0) {
                // Update existing record
                $stmt = $pdo->prepare("UPDATE cgpa_records SET cgpa = ? WHERE user_id = ? AND semester = ?");
                $stmt->execute([$cgpa, $_SESSION['user_id'], $semester]);
                $success = 'CGPA updated successfully for ' . $semester;
            } else {
                // Insert new record
                $stmt = $pdo->prepare("INSERT INTO cgpa_records (user_id, semester, cgpa) VALUES (?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $semester, $cgpa]);
                $success = 'CGPA added successfully for ' . $semester;
            }
            
            // Update student profile with latest CGPA
            $stmt = $pdo->prepare("UPDATE student_profiles SET cgpa = ? WHERE user_id = ?");
            $stmt->execute([$cgpa, $_SESSION['user_id']]);
            
        } catch (PDOException $e) {
            $error = 'Failed to save CGPA: ' . $e->getMessage();
        }
    }
}

// Get existing CGPA records
$stmt = $pdo->prepare("SELECT * FROM cgpa_records WHERE user_id = ? ORDER BY recorded_at ASC");
$stmt->execute([$_SESSION['user_id']]);
$cgpa_records = $stmt->fetchAll();

// Calculate statistics
$total_semesters = count($cgpa_records);
$average_cgpa = 0;
$highest_cgpa = 0;
$lowest_cgpa = 4;

if ($total_semesters > 0) {
    $total_cgpa = array_sum(array_column($cgpa_records, 'cgpa'));
    $average_cgpa = $total_cgpa / $total_semesters;
    $highest_cgpa = max(array_column($cgpa_records, 'cgpa'));
    $lowest_cgpa = min(array_column($cgpa_records, 'cgpa'));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CGPA Tracker - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">CGPA Progress Tracker</h1>
            <p class="text-gray-600">Monitor your academic performance semester by semester</p>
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
            <!-- Left Column - Add CGPA Form -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Add/Update CGPA</h3>
                    <form method="POST">
                        <div class="space-y-4">
                            <div>
                                <label for="semester" class="block text-sm font-medium text-gray-700">Semester</label>
                                <input type="text" name="semester" id="semester" required 
                                    placeholder="e.g., Fall 2023, Spring 2024" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="cgpa" class="block text-sm font-medium text-gray-700">CGPA</label>
                                <input type="number" name="cgpa" id="cgpa" required step="0.01" min="0" max="4"
                                    placeholder="0.00 - 4.00" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Save CGPA
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Statistics -->
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Statistics</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Semesters:</span>
                            <span class="font-semibold"><?php echo $total_semesters; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Average CGPA:</span>
                            <span class="font-semibold"><?php echo number_format($average_cgpa, 2); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Highest CGPA:</span>
                            <span class="font-semibold text-green-600"><?php echo number_format($highest_cgpa, 2); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lowest CGPA:</span>
                            <span class="font-semibold text-red-600"><?php echo number_format($lowest_cgpa, 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Charts and Records -->
            <div class="lg:col-span-2 space-y-8">
                <!-- CGPA Progress Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">CGPA Progress Chart</h3>
                    <?php if (!empty($cgpa_records)): ?>
                        <div class="relative" style="height: 300px;">
                            <canvas id="cgpaChart"></canvas>
                        </div>
                        <?php 
                        $current_cgpa = end($cgpa_records)['cgpa'];
                        if ($current_cgpa < 3.0): 
                        ?>
                            <div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                                ⚠️ <strong>At Risk:</strong> Your current CGPA (<?php echo number_format($current_cgpa, 2); ?>) is below the recommended threshold of 3.0. Focus on improving your academic performance.
                            </div>
                        <?php elseif ($current_cgpa < 3.5): ?>
                            <div class="mt-4 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded">
                                ⚠️ <strong>Warning:</strong> Your current CGPA (<?php echo number_format($current_cgpa, 2); ?>) is below the optimal threshold of 3.5 for competitive programs.
                            </div>
                        <?php else: ?>
                            <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                                ✅ <strong>Good Standing:</strong> Your current CGPA (<?php echo number_format($current_cgpa, 2); ?>) meets the requirements for most study abroad programs.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <p class="text-gray-500 mb-4">No CGPA records yet</p>
                            <p class="text-sm text-gray-400">Add your first CGPA to start tracking your progress</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- CGPA Records Table -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">CGPA Records</h3>
                    <?php if (!empty($cgpa_records)): ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CGPA</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($cgpa_records as $record): ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($record['semester']); ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <span class="font-semibold"><?php echo number_format($record['cgpa'], 2); ?></span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?php if ($record['cgpa'] >= 3.5): ?>
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Excellent</span>
                                                <?php elseif ($record['cgpa'] >= 3.0): ?>
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Good</span>
                                                <?php else: ?>
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Needs Improvement</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <?php echo date('M j, Y', strtotime($record['recorded_at'])); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-gray-500">No CGPA records found</p>
                        </div>
                    <?php endif; ?>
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
                    fill: true,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 10,
                        right: 10
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: Math.max(0, Math.min(...cgpaData) - 0.5),
                        max: Math.min(4, Math.max(...cgpaData) + 0.5),
                        ticks: {
                            stepSize: 0.5,
                            callback: function(value) {
                                return value.toFixed(2);
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 0
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return 'CGPA: ' + context.parsed.y.toFixed(2);
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
        <?php endif; ?>
    </script>
    
    <!-- AI Chatbot Popup -->
    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
