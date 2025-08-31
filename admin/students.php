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

// Handle student status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    try {
        $user_id = intval($_POST['user_id']);
        
        if ($_POST['action'] === 'deactivate') {
            $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ? AND role = 'student'");
            $stmt->execute([$user_id]);
            $success = 'Student account deactivated successfully';
        } elseif ($_POST['action'] === 'activate') {
            $stmt = $pdo->prepare("UPDATE users SET is_active = 1 WHERE id = ? AND role = 'student'");
            $stmt->execute([$user_id]);
            $success = 'Student account activated successfully';
        } elseif ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
            $stmt->execute([$user_id]);
            $success = 'Student account deleted successfully';
        }
    } catch (PDOException $e) {
        $error = 'Failed to update student: ' . $e->getMessage();
    }
}

// Get students with pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

try {
    // Get total count
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'");
    $total_students = $stmt->fetch()['total'];
    $total_pages = ceil($total_students / $limit);
    
                // Get students with safe table checks
            try {
                $stmt = $pdo->prepare("SELECT u.*, sp.full_name, sp.target_country, sp.cgpa, sp.ielts_score,
                                       (SELECT COUNT(*) FROM cgpa_records WHERE user_id = u.id) as cgpa_records_count,
                                       (SELECT COUNT(*) FROM english_course_scores WHERE user_id = u.id) as english_scores_count
                                       FROM users u 
                                       LEFT JOIN student_profiles sp ON u.id = sp.user_id 
                                       WHERE u.role = 'student' 
                                       ORDER BY u.created_at DESC 
                                       LIMIT ? OFFSET ?");
                $stmt->bindValue(1, $limit, PDO::PARAM_INT);
                $stmt->bindValue(2, $offset, PDO::PARAM_INT);
                $stmt->execute();
                $students = $stmt->fetchAll();
            } catch (PDOException $e) {
                // If tables don't exist, get basic student info
                if (strpos($e->getMessage(), "doesn't exist") !== false) {
                    $stmt = $pdo->prepare("SELECT u.*, NULL as full_name, NULL as target_country, NULL as cgpa, NULL as ielts_score, 0 as cgpa_records_count, 0 as english_scores_count
                                            FROM users u 
                                            WHERE u.role = 'student' 
                                            ORDER BY u.created_at DESC 
                                            LIMIT ? OFFSET ?");
                    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
                    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
                    $stmt->execute();
                    $students = $stmt->fetchAll();
                } else {
                    throw $e;
                }
            }
    
} catch (PDOException $e) {
    $error = 'Failed to load students: ' . $e->getMessage();
    $students = [];
    $total_pages = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - StudyTrack360 Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                    <a href="students.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 hover:shadow-md transition-all duration-200 hover:scale-105">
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
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Students</h1>
            <p class="text-gray-600">View and manage student accounts and profiles</p>
        </div>

        <!-- Messages -->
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

        <!-- Statistics -->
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
                                <p class="text-2xl font-semibold text-gray-900">
                                    <?php 
                                    try {
                                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM student_profiles");
                                        echo number_format($stmt->fetch()['total']);
                                    } catch (PDOException $e) {
                                        echo '0';
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                        <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <span class="text-2xl">📊</span>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">With CGPA</p>
                                <p class="text-2xl font-semibold text-gray-900">
                                    <?php 
                                    try {
                                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM cgpa_records");
                                        echo number_format($stmt->fetch()['total']);
                                    } catch (PDOException $e) {
                                        echo '0';
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>

                                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
                        <div class="flex items-center">
                            <div class="p-2 bg-orange-100 rounded-lg">
                                <span class="text-2xl">🌍</span>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Target Set</p>
                                <p class="text-2xl font-semibold text-gray-900">
                                    <?php 
                                    try {
                                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM student_profiles WHERE target_country IS NOT NULL AND target_country != ''");
                                        echo number_format($stmt->fetch()['total']);
                                    } catch (PDOException $e) {
                                        echo '0';
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Student List</h3>
            </div>
            
            <?php if (!empty($students)): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profile</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Academic</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($students as $student): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                                    <?php echo strtoupper(substr($student['username'], 0, 1)); ?>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($student['username']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php echo htmlspecialchars($student['email']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            <?php echo htmlspecialchars($student['full_name'] ?: 'Not set'); ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?php echo htmlspecialchars($student['target_country'] ?: 'No country'); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            CGPA: <?php echo $student['cgpa'] ? number_format($student['cgpa'], 2) : 'N/A'; ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            IELTS: <?php echo $student['ielts_score'] ? number_format($student['ielts_score'], 1) : 'N/A'; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo isset($student['is_active']) && $student['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                            <?php echo isset($student['is_active']) && $student['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M j, Y', strtotime($student['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <?php if (isset($student['is_active']) && $student['is_active']): ?>
                                                <form method="POST" class="inline">
                                                    <input type="hidden" name="user_id" value="<?php echo $student['id']; ?>">
                                                    <input type="hidden" name="action" value="deactivate">
                                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900" onclick="return confirm('Deactivate this student account?')">
                                                        Deactivate
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form method="POST" class="inline">
                                                    <input type="hidden" name="user_id" value="<?php echo $student['id']; ?>">
                                                    <input type="hidden" name="action" value="activate">
                                                    <button type="submit" class="text-green-600 hover:text-green-900">
                                                        Activate
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="user_id" value="<?php echo $student['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this student account? This action cannot be undone.')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1 flex justify-between sm:hidden">
                                <?php if ($page > 1): ?>
                                    <a href="?page=<?php echo $page - 1; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Previous
                                    </a>
                                <?php endif; ?>
                                <?php if ($page < $total_pages): ?>
                                    <a href="?page=<?php echo $page + 1; ?>" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Next
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        Showing <span class="font-medium"><?php echo $offset + 1; ?></span> to <span class="font-medium"><?php echo min($offset + $limit, $total_students); ?></span> of <span class="font-medium"><?php echo $total_students; ?></span> results
                                    </p>
                                </div>
                                <div>
                                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <a href="?page=<?php echo $i; ?>" class="relative inline-flex items-center px-4 py-2 border text-sm font-medium <?php echo $i == $page ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        <?php endfor; ?>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No students found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
