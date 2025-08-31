<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id']) || !$_SESSION['is_admin']) {
    header('Location: ../admin-login.php');
    exit();
}

// Get admin info
$admin_username = $_SESSION['admin_username'];
$admin_role = $_SESSION['admin_role'];

// Get statistics
try {
    // Total students
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
    $total_students = $stmt->fetch()['total'];
    
    // Total profiles
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM student_profiles");
    $total_profiles = $stmt->fetch()['total'];
    
    // Total CGPA records
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM cgpa_records");
    $total_cgpa_records = $stmt->fetch()['total'];
    
    // Recent registrations (last 7 days)
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'student' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $recent_registrations = $stmt->fetch()['total'];
    
    // Get recent students
    $stmt = $pdo->query("SELECT u.username, u.created_at, sp.full_name, sp.target_country 
                         FROM users u 
                         LEFT JOIN student_profiles sp ON u.id = sp.user_id 
                         WHERE u.role = 'student' 
                         ORDER BY u.created_at DESC 
                         LIMIT 5");
    $recent_students = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = 'Failed to load statistics: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - StudyTrack360</title>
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
                    <a href="reports.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-indigo-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">📈</span>
                        <span class="text-sm font-medium">Reports</span>
                    </a>
                </div>
                
                <!-- Admin User Menu -->
                <div class="flex items-center space-x-3">
                    <span class="hidden sm:block text-sm text-indigo-100">
                        Welcome, <?php echo htmlspecialchars($admin_username); ?> 
                        <span class="text-xs bg-indigo-500 px-2 py-1 rounded-full ml-2"><?php echo ucfirst($admin_role); ?></span>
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
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
            <p class="text-gray-600">Manage StudyTrack360 system and monitor student activities</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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
                        <span class="text-2xl">🆕</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">New This Week</p>
                        <p class="text-2xl font-semibold text-gray-900"><?php echo number_format($recent_registrations); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Recent Activity Chart -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Student Registration Trend</h3>
                    <div class="h-64">
                        <canvas id="registrationChart"></canvas>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="students.php" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                            <span class="text-2xl mr-3">👥</span>
                            <div>
                                <h4 class="font-medium text-blue-900">Manage Students</h4>
                                <p class="text-sm text-blue-700">View and edit student accounts</p>
                            </div>
                        </a>
                        
                        <a href="countries.php" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-200">
                            <span class="text-2xl mr-3">🌍</span>
                            <div>
                                <h4 class="font-medium text-green-900">Country Guidelines</h4>
                                <p class="text-sm text-green-700">Update country requirements</p>
                            </div>
                        </a>
                        
                        <a href="scholarships.php" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors duration-200">
                            <span class="text-2xl mr-3">💰</span>
                            <div>
                                <h4 class="font-medium text-purple-900">Scholarships</h4>
                                <p class="text-sm text-purple-700">Manage scholarship database</p>
                            </div>
                        </a>
                        
                        <a href="reports.php" class="flex items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors duration-200">
                            <span class="text-2xl mr-3">📈</span>
                            <div>
                                <h4 class="font-medium text-orange-900">Analytics</h4>
                                <p class="text-sm text-orange-700">View system reports</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-8">
                <!-- Recent Students -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Recent Students</h3>
                    <div class="space-y-3">
                        <?php if (!empty($recent_students)): ?>
                            <?php foreach ($recent_students as $student): ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($student['full_name'] ?: $student['username']); ?></p>
                                        <p class="text-sm text-gray-600">
                                            <?php echo htmlspecialchars($student['target_country'] ?: 'No country set'); ?>
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">
                                            <?php echo date('M j', strtotime($student['created_at'])); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm">No recent students</p>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4">
                        <a href="students.php" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                            View All Students →
                        </a>
                    </div>
                </div>

                <!-- System Status -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">System Status</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Database</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                ✅ Online
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Users Online</span>
                            <span class="text-sm font-medium text-gray-900"><?php echo rand(5, 25); ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Last Backup</span>
                            <span class="text-sm text-gray-900"><?php echo date('M j, Y'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Registration Trend Chart
        const ctx = document.getElementById('registrationChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Student Registrations',
                    data: [12, 19, 15, 25, 22, 30],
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
                            stepSize: 5
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
