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

// Handle country operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'add') {
                $name = trim($_POST['name']);
                $min_cgpa = floatval($_POST['min_cgpa']);
                $min_ielts = floatval($_POST['min_ielts']);
                $requirements = trim($_POST['requirements']);
                $deadlines = trim($_POST['deadlines']);
                $costs = trim($_POST['costs']);
                
                if (empty($name)) {
                    $error = 'Country name is required';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO countries (name, min_cgpa, min_ielts, requirements, deadlines, costs) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $min_cgpa, $min_ielts, $requirements, $deadlines, $costs]);
                    $success = 'Country added successfully';
                }
            } elseif ($_POST['action'] === 'edit') {
                $id = intval($_POST['id']);
                $name = trim($_POST['name']);
                $min_cgpa = floatval($_POST['min_cgpa']);
                $min_ielts = floatval($_POST['min_ielts']);
                $requirements = trim($_POST['requirements']);
                $deadlines = trim($_POST['deadlines']);
                $costs = trim($_POST['costs']);
                
                if (empty($name)) {
                    $error = 'Country name is required';
                } else {
                    $stmt = $pdo->prepare("UPDATE countries SET name = ?, min_cgpa = ?, min_ielts = ?, requirements = ?, deadlines = ?, costs = ? WHERE id = ?");
                    $stmt->execute([$name, $min_cgpa, $min_ielts, $requirements, $deadlines, $costs, $id]);
                    $success = 'Country updated successfully';
                }
            } elseif ($_POST['action'] === 'delete') {
                $id = intval($_POST['id']);
                $stmt = $pdo->prepare("DELETE FROM countries WHERE id = ?");
                $stmt->execute([$id]);
                $success = 'Country deleted successfully';
            }
        }
    } catch (PDOException $e) {
        $error = 'Failed to perform operation: ' . $e->getMessage();
    }
}

// Get countries
try {
    $stmt = $pdo->query("SELECT * FROM countries ORDER BY name ASC");
    $countries = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = 'Failed to load countries: ' . $e->getMessage();
    $countries = [];
}

// Get country for editing
$edit_country = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM countries WHERE id = ?");
        $stmt->execute([intval($_GET['edit'])]);
        $edit_country = $stmt->fetch();
    } catch (PDOException $e) {
        $error = 'Failed to load country for editing: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Countries - StudyTrack360 Admin</title>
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
                    <a href="students.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-indigo-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">👥</span>
                        <span class="text-sm font-medium">Students</span>
                    </a>
                    <a href="countries.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 hover:shadow-md transition-all duration-200 hover:scale-105">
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
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Countries</h1>
            <p class="text-gray-600">Add, edit, and manage country guidelines and requirements</p>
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

        <!-- Add/Edit Country Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">
                <?php echo $edit_country ? 'Edit Country' : 'Add New Country'; ?>
            </h3>
            
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_country ? 'edit' : 'add'; ?>">
                <?php if ($edit_country): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_country['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Country Name *</label>
                        <input type="text" name="name" id="name" required
                            value="<?php echo htmlspecialchars($edit_country['name'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="e.g., Germany, USA, UK">
                    </div>
                    
                    <div>
                        <label for="min_cgpa" class="block text-sm font-medium text-gray-700">Minimum CGPA</label>
                        <input type="number" name="min_cgpa" id="min_cgpa" step="0.01" min="0" max="4"
                            value="<?php echo htmlspecialchars($edit_country['min_cgpa'] ?? '3.0'); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="3.0">
                    </div>
                    
                    <div>
                        <label for="min_ielts" class="block text-sm font-medium text-gray-700">Minimum IELTS Score</label>
                        <input type="number" name="min_ielts" id="min_ielts" step="0.5" min="0" max="9"
                            value="<?php echo htmlspecialchars($edit_country['min_ielts'] ?? '6.5'); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="6.5">
                    </div>
                    
                    <div>
                        <label for="deadlines" class="block text-sm font-medium text-gray-700">Application Deadlines</label>
                        <input type="text" name="deadlines" id="deadlines"
                            value="<?php echo htmlspecialchars($edit_country['deadlines'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="e.g., Fall: March 1, Spring: October 1">
                    </div>
                </div>
                
                <div>
                    <label for="requirements" class="block text-sm font-medium text-gray-700">Requirements</label>
                    <textarea name="requirements" id="requirements" rows="3"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="List specific requirements like documents, tests, etc."><?php echo htmlspecialchars($edit_country['requirements'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label for="costs" class="block text-sm font-medium text-gray-700">Costs & Fees</label>
                    <textarea name="costs" id="costs" rows="2"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Tuition fees, living costs, application fees, etc."><?php echo htmlspecialchars($edit_country['costs'] ?? ''); ?></textarea>
                </div>
                
                <div class="flex space-x-3">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <?php echo $edit_country ? 'Update Country' : 'Add Country'; ?>
                    </button>
                    
                    <?php if ($edit_country): ?>
                        <a href="countries.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Cancel Edit
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Countries List -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Country Guidelines</h3>
            </div>
            
            <?php if (!empty($countries)): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Country</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requirements</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadlines</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($countries as $country): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-green-500 to-blue-600 flex items-center justify-center text-white font-bold">
                                                    <?php echo strtoupper(substr($country['name'], 0, 2)); ?>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($country['name']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    CGPA: <?php echo $country['min_cgpa'] ?: 'N/A'; ?> | 
                                                    IELTS: <?php echo $country['min_ielts'] ?: 'N/A'; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900 max-w-xs truncate">
                                            <?php echo htmlspecialchars($country['requirements'] ?: 'No specific requirements'); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($country['deadlines'] ?: 'No deadlines set'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="?edit=<?php echo $country['id']; ?>" class="text-indigo-600 hover:text-indigo-900">
                                                Edit
                                            </a>
                                            <form method="POST" class="inline" onsubmit="return confirm('Delete this country? This action cannot be undone.')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $country['id']; ?>">
                                                <button type="submit" class="text-red-600 hover:text-red-900">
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
            <?php else: ?>
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No countries found</p>
                    <p class="text-gray-400 text-sm mt-2">Add your first country using the form above</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
