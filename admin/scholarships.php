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

// Handle scholarship operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'add') {
                $name = trim($_POST['name']);
                $country = trim($_POST['country']);
                $min_cgpa = floatval($_POST['min_cgpa']);
                $min_ielts = floatval($_POST['min_ielts']);
                $amount = trim($_POST['amount']);
                $deadline = trim($_POST['deadline']);
                $eligibility = trim($_POST['eligibility']);
                $description = trim($_POST['description']);
                $website = trim($_POST['website']);
                
                if (empty($name)) {
                    $error = 'Scholarship name is required';
                } else {
                    $stmt = $pdo->prepare("INSERT INTO scholarships (name, country, min_cgpa, min_ielts, amount, deadline, eligibility, description, website) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $country, $min_cgpa, $min_ielts, $amount, $deadline, $eligibility, $description, $website]);
                    $success = 'Scholarship added successfully';
                }
            } elseif ($_POST['action'] === 'edit') {
                $id = intval($_POST['id']);
                $name = trim($_POST['name']);
                $country = trim($_POST['country']);
                $min_cgpa = floatval($_POST['min_cgpa']);
                $min_ielts = floatval($_POST['min_ielts']);
                $amount = trim($_POST['amount']);
                $deadline = trim($_POST['deadline']);
                $eligibility = trim($_POST['eligibility']);
                $description = trim($_POST['description']);
                $website = trim($_POST['website']);
                
                if (empty($name)) {
                    $error = 'Scholarship name is required';
                } else {
                    $stmt = $pdo->prepare("UPDATE scholarships SET name = ?, country = ?, min_cgpa = ?, min_ielts = ?, amount = ?, deadline = ?, eligibility = ?, description = ?, website = ? WHERE id = ?");
                    $stmt->execute([$name, $country, $min_cgpa, $min_ielts, $amount, $deadline, $eligibility, $description, $website, $id]);
                    $success = 'Scholarship updated successfully';
                }
            } elseif ($_POST['action'] === 'delete') {
                $id = intval($_POST['id']);
                $stmt = $pdo->prepare("DELETE FROM scholarships WHERE id = ?");
                $stmt->execute([$id]);
                $success = 'Scholarship deleted successfully';
            }
        }
    } catch (PDOException $e) {
        $error = 'Failed to perform operation: ' . $e->getMessage();
    }
}

// Get scholarships
try {
    $stmt = $pdo->query("SELECT * FROM scholarships ORDER BY deadline ASC, name ASC");
    $scholarships = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = 'Failed to load scholarships: ' . $e->getMessage();
    $scholarships = [];
}

// Get scholarship for editing
$edit_scholarship = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM scholarships WHERE id = ?");
        $stmt->execute([intval($_GET['edit'])]);
        $edit_scholarship = $stmt->fetch();
    } catch (PDOException $e) {
        $error = 'Failed to load scholarship for editing: ' . $e->getMessage();
    }
}

// Get countries for dropdown
try {
    $stmt = $pdo->query("SELECT DISTINCT country FROM scholarships WHERE country IS NOT NULL AND country != '' ORDER BY country ASC");
    $existing_countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $existing_countries = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Scholarships - StudyTrack360 Admin</title>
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
                    <a href="countries.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-indigo-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">🌍</span>
                        <span class="text-sm font-medium">Countries</span>
                    </a>
                    <a href="scholarships.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 hover:shadow-md transition-all duration-200 hover:scale-105">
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
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Scholarships</h1>
            <p class="text-gray-600">Add, edit, and manage scholarship opportunities for students</p>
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

        <!-- Add/Edit Scholarship Form -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">
                <?php echo $edit_scholarship ? 'Edit Scholarship' : 'Add New Scholarship'; ?>
            </h3>
            
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_scholarship ? 'edit' : 'add'; ?>">
                <?php if ($edit_scholarship): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_scholarship['id']; ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Scholarship Name *</label>
                        <input type="text" name="name" id="name" required
                            value="<?php echo htmlspecialchars($edit_scholarship['name'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="e.g., Chevening Scholarship, DAAD Scholarship">
                    </div>
                    
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-700">Country</label>
                        <input type="text" name="country" id="country" list="countries-list"
                            value="<?php echo htmlspecialchars($edit_scholarship['country'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="e.g., UK, Germany, USA">
                        <datalist id="countries-list">
                            <?php foreach ($existing_countries as $country): ?>
                                <option value="<?php echo htmlspecialchars($country); ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    
                    <div>
                        <label for="min_cgpa" class="block text-sm font-medium text-gray-700">Minimum CGPA</label>
                        <input type="number" name="min_cgpa" id="min_cgpa" step="0.01" min="0" max="4"
                            value="<?php echo htmlspecialchars($edit_scholarship['min_cgpa'] ?? '3.0'); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="3.0">
                    </div>
                    
                    <div>
                        <label for="min_ielts" class="block text-sm font-medium text-gray-700">Minimum IELTS Score</label>
                        <input type="number" name="min_ielts" id="min_ielts" step="0.5" min="0" max="9"
                            value="<?php echo htmlspecialchars($edit_scholarship['min_ielts'] ?? '6.5'); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="6.5">
                    </div>
                    
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700">Scholarship Amount</label>
                        <input type="text" name="amount" id="amount"
                            value="<?php echo htmlspecialchars($edit_scholarship['amount'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="e.g., Full tuition + £1,100/month">
                    </div>
                    
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-gray-700">Application Deadline</label>
                        <input type="text" name="deadline" id="deadline"
                            value="<?php echo htmlspecialchars($edit_scholarship['deadline'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="e.g., November 2, 2024">
                    </div>
                </div>
                
                <div>
                    <label for="eligibility" class="block text-sm font-medium text-gray-700">Eligibility Criteria</label>
                    <textarea name="eligibility" id="eligibility" rows="2"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="List eligibility requirements..."><?php echo htmlspecialchars($edit_scholarship['eligibility'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Detailed description of the scholarship..."><?php echo htmlspecialchars($edit_scholarship['description'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label for="website" class="block text-sm font-medium text-gray-700">Website URL</label>
                    <input type="url" name="website" id="website"
                        value="<?php echo htmlspecialchars($edit_scholarship['website'] ?? ''); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="https://example.com/scholarship">
                </div>
                
                <div class="flex space-x-3">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <?php echo $edit_scholarship ? 'Update Scholarship' : 'Add Scholarship'; ?>
                    </button>
                    
                    <?php if ($edit_scholarship): ?>
                        <a href="scholarships.php" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            Cancel Edit
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Scholarships List -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Available Scholarships</h3>
            </div>
            
            <?php if (!empty($scholarships)): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scholarship</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Country</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requirements</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($scholarships as $scholarship): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center text-white font-bold">
                                                    💰
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($scholarship['name']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php echo htmlspecialchars($scholarship['amount'] ?: 'Amount not specified'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <?php echo htmlspecialchars($scholarship['country'] ?: 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">
                                            <div>CGPA: <?php echo $scholarship['min_cgpa'] ?: 'N/A'; ?></div>
                                            <div>IELTS: <?php echo $scholarship['min_ielts'] ?: 'N/A'; ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($scholarship['deadline'] ?: 'No deadline set'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="?edit=<?php echo $scholarship['id']; ?>" class="text-indigo-600 hover:text-indigo-900">
                                                Edit
                                            </a>
                                            <?php if ($scholarship['website']): ?>
                                                <a href="<?php echo htmlspecialchars($scholarship['website']); ?>" target="_blank" class="text-green-600 hover:text-green-900">
                                                    Visit
                                                </a>
                                            <?php endif; ?>
                                            <form method="POST" class="inline" onsubmit="return confirm('Delete this scholarship? This action cannot be undone.')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $scholarship['id']; ?>">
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
                    <p class="text-gray-500 text-lg">No scholarships found</p>
                    <p class="text-gray-400 text-sm mt-2">Add your first scholarship using the form above</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
