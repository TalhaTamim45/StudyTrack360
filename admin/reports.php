<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || !$_SESSION['is_admin']) {
    header('Location: ../admin-login.php');
    exit();
}

$success = '';
$error = '';

// Get date range for filtering
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

try {
    // Get overall statistics
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
    $total_students = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM student_profiles");
    $total_profiles = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM cgpa_records");
    $total_cgpa_records = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM english_course_scores");
    $total_english_scores = $stmt->fetch()['total'];
    
    // Get registration trends
    $stmt = $pdo->prepare("SELECT DATE(created_at) as date, COUNT(*) as count 
                           FROM users 
                           WHERE role = 'student' AND created_at BETWEEN ? AND ? 
                           GROUP BY DATE(created_at) 
                           ORDER BY date ASC");
    $stmt->execute([$start_date, $end_date . ' 23:59:59']);
    $registration_trends = $stmt->fetchAll();
    
    // Get country distribution
    $stmt = $pdo->query("SELECT target_country, COUNT(*) as count 
                         FROM student_profiles 
                         WHERE target_country IS NOT NULL AND target_country != '' 
                         GROUP BY target_country 
                         ORDER BY count DESC 
                         LIMIT 10");
    $country_distribution = $stmt->fetchAll();
    
    // Get CGPA distribution
    $stmt = $pdo->query("SELECT 
                           CASE 
                               WHEN cgpa >= 3.8 THEN '3.8-4.0 (Excellent)'
                               WHEN cgpa >= 3.5 THEN '3.5-3.79 (Very Good)'
                               WHEN cgpa >= 3.0 THEN '3.0-3.49 (Good)'
                               WHEN cgpa >= 2.5 THEN '2.5-2.99 (Fair)'
                               ELSE 'Below 2.5 (Needs Improvement)'
                           END as cgpa_range,
                           COUNT(*) as count
                         FROM cgpa_records 
                         WHERE cgpa IS NOT NULL 
                         GROUP BY cgpa_range 
                         ORDER BY MIN(cgpa) DESC");
    $cgpa_distribution = $stmt->fetchAll();
    
    // Get recent activity
    $stmt = $pdo->query("SELECT 'New Student' as activity, u.username, u.created_at as date
                         FROM users u 
                         WHERE u.role = 'student' 
                         UNION ALL
                         SELECT 'CGPA Update' as activity, u.username, cr.recorded_at as date
                         FROM cgpa_records cr 
                         JOIN users u ON cr.user_id = u.id 
                         WHERE u.role = 'student'
                         ORDER BY date DESC 
                         LIMIT 20");
    $recent_activity = $stmt->fetchAll();
    
    // Get top performing students
    $stmt = $pdo->query("SELECT u.username, sp.full_name, cr.cgpa, 
                         (SELECT AVG(score) FROM english_course_scores WHERE user_id = u.id) as avg_english
                         FROM users u 
                         JOIN cgpa_records cr ON u.id = cr.user_id 
                         LEFT JOIN student_profiles sp ON u.id = sp.user_id 
                         WHERE u.role = 'student' 
                         ORDER BY cr.cgpa DESC 
                         LIMIT 10");
    $top_students = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = 'Failed to load reports: ' . $e->getMessage();
    $total_students = $total_profiles = $total_cgpa_records = $total_english_scores = 0;
    $registration_trends = $country_distribution = $cgpa_distribution = $recent_activity = $top_students = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - StudyTrack360 Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Admin Navigation -->
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo/Brand -->
                <div class="flex items-center">
                    <a href="dashboard.php" class="text-2xl font-bold bg-gradient-to-r from-white to-indigo-100 bg-clip-text text-transparent hover:from-indigo-200 hover:to-white transition-all duration-300 flex items-center space-x-2">
                        <span class="text-3xl">👨‍💼</span>
                        <span>StudyTrack360 Admin</span>
                    </a>
                </div>
                
                <!-- Admin Menu -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="dashboard.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-indigo-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">📊</span>
                        <span class="text-sm font-medium">Dashboard</span>
                    </a>
                    <a href="students.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-indigo-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">👥</span>
                        <span class="text-sm font-medium">Students</span>
                    </a>
                    <a href="countries.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-indigo-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">🌍</span>
                        <span class="text-sm font-medium">Countries</span>
                    </a>
                    <a href="scholarships.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-indigo-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">💰</span>
                        <span class="text-sm font-medium">Scholarships</span>
                    </a>
                    <a href="reports.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">📈</span>
                        <span class="text-sm font-medium">Reports</span>
                    </a>
                </div>
                
                <!-- Admin User Menu -->
                <div class="flex items-center space-x-3">
                    <span class="hidden sm:block text-sm text-indigo-100">
                        Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 font-medium">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Reports & Analytics</h1>
            <p class="text-gray-600">Comprehensive insights into system performance and student data</p>
        </div>

        <!-- Messages -->
        <?php if ($error): ?>
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Date Filter -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter by Date Range</h3>
            <form method="GET" class="flex space-x-4 items-end">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="<?php echo $start_date; ?>"
                        class="mt-1 block px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date" name="end_date" id="end_date" value="<?php echo $end_date; ?>"
                        class="mt-1 block px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Apply Filter
                </button>
            </form>
        </div>

        <!-- Key Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <span class="text-2xl">👥</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Students</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo number_format($total_students); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <span class="text-2xl">📋</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Active Profiles</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo number_format($total_profiles); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <span class="text-2xl">📊</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">CGPA Records</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo number_format($total_cgpa_records); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
                <div class="flex items-center">
                    <div class="p-2 bg-orange-100 rounded-lg">
                        <span class="text-2xl">📝</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">English Scores</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo number_format($total_english_scores); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Registration Trends -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Student Registration Trends</h3>
                <div class="h-64">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>

            <!-- Country Distribution -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Target Country Distribution</h3>
                <div class="h-64">
                    <canvas id="countryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- CGPA Distribution Chart -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">CGPA Distribution</h3>
            <div class="h-64">
                <canvas id="cgpaChart"></canvas>
            </div>
        </div>

        <!-- Data Tables Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Top Performing Students -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Top Performing Students</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CGPA</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">English Avg</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($top_students as $student): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($student['full_name'] ?: $student['username']); ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            @<?php echo htmlspecialchars($student['username']); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <?php echo number_format($student['cgpa'], 2); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo $student['avg_english'] ? number_format($student['avg_english'], 1) . '%' : 'N/A'; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                </div>
                <div class="overflow-y-auto max-h-96">
                    <div class="px-6 py-4 space-y-3">
                        <?php foreach ($recent_activity as $activity): ?>
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($activity['activity']); ?>
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        <?php echo htmlspecialchars($activity['username']); ?> - 
                                        <?php echo date('M j, Y g:i A', strtotime($activity['date'])); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Registration Trends Chart
        const registrationCtx = document.getElementById('registrationChart').getContext('2d');
        new Chart(registrationCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($registration_trends, 'date')); ?>,
                datasets: [{
                    label: 'New Registrations',
                    data: <?php echo json_encode(array_column($registration_trends, 'count')); ?>,
                    borderColor: 'rgb(99, 102, 241)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Country Distribution Chart
        const countryCtx = document.getElementById('countryChart').getContext('2d');
        new Chart(countryCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($country_distribution, 'target_country')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($country_distribution, 'count')); ?>,
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(251, 191, 36, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(14, 165, 233, 0.8)',
                        'rgba(20, 184, 166, 0.8)',
                        'rgba(245, 101, 101, 0.8)',
                        'rgba(120, 113, 108, 0.8)'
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
                    }
                }
            }
        });

        // CGPA Distribution Chart
        const cgpaCtx = document.getElementById('cgpaChart').getContext('2d');
        new Chart(cgpaCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($cgpa_distribution, 'cgpa_range')); ?>,
                datasets: [{
                    label: 'Number of Students',
                    data: <?php echo json_encode(array_column($cgpa_distribution, 'count')); ?>,
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(251, 191, 36, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
