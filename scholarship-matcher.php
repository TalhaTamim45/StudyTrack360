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

// Get filter parameters
$country_filter = $_GET['country'] ?? '';
$cgpa_filter = $_GET['cgpa'] ?? '';

// Build query
$where_conditions = [];
$params = [];

if ($country_filter) {
    $where_conditions[] = "country = ?";
    $params[] = $country_filter;
}

if ($cgpa_filter) {
    $where_conditions[] = "min_cgpa <= ?";
    $params[] = $cgpa_filter;
}

$sql = "SELECT * FROM scholarships";
if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(" AND ", $where_conditions);
}
$sql .= " ORDER BY deadline ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$scholarships = $stmt->fetchAll();

// Get all countries for filter
$stmt = $pdo->prepare("SELECT DISTINCT country FROM scholarships ORDER BY country");
$stmt->execute();
$countries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarship Matcher - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Scholarship Matcher</h1>
            <p class="text-gray-600">Find scholarships that match your profile and target country</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter Scholarships</h3>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                    <select name="country" id="country" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Countries</option>
                        <?php foreach ($countries as $country): ?>
                            <option value="<?php echo htmlspecialchars($country['country']); ?>" 
                                <?php echo $country_filter === $country['country'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($country['country']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="cgpa" class="block text-sm font-medium text-gray-700 mb-1">Minimum CGPA</label>
                    <input type="number" name="cgpa" id="cgpa" step="0.01" min="0" max="4" 
                        value="<?php echo htmlspecialchars($cgpa_filter); ?>"
                        placeholder="Your CGPA" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Apply Filters
                    </button>
                </div>
            </form>
            <?php if ($country_filter || $cgpa_filter): ?>
                <div class="mt-4">
                    <a href="scholarship-matcher.php" class="text-blue-600 hover:text-blue-500 text-sm">Clear all filters</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Results Count -->
        <div class="mb-6">
            <p class="text-gray-600">
                Found <span class="font-semibold"><?php echo count($scholarships); ?></span> scholarship<?php echo count($scholarships) !== 1 ? 's' : ''; ?>
                <?php if ($country_filter): ?>
                    in <span class="font-semibold"><?php echo htmlspecialchars($country_filter); ?></span>
                <?php endif; ?>
            </p>
        </div>

        <!-- Scholarships Grid -->
        <?php if (!empty($scholarships)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($scholarships as $scholarship): ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                        <!-- Scholarship Header -->
                        <div class="bg-gradient-to-r from-green-500 to-blue-600 text-white p-6">
                            <h3 class="text-lg font-bold mb-2"><?php echo htmlspecialchars($scholarship['name']); ?></h3>
                            <div class="flex items-center space-x-2 text-sm">
                                <span class="bg-white bg-opacity-20 px-2 py-1 rounded">
                                    <?php echo htmlspecialchars($scholarship['country']); ?>
                                </span>
                                <span class="bg-white bg-opacity-20 px-2 py-1 rounded">
                                    <?php echo htmlspecialchars($scholarship['amount']); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Scholarship Details -->
                        <div class="p-6">
                            <!-- Requirements -->
                            <div class="mb-4">
                                <h4 class="text-sm font-semibold text-gray-700 mb-2">Requirements</h4>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($scholarship['requirements']); ?></p>
                            </div>

                            <!-- Eligibility Check -->
                            <?php if ($profile): ?>
                                <div class="mb-4">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Your Eligibility</h4>
                                    <?php
                                    $eligible = true;
                                    $warnings = [];
                                    
                                    if ($profile['cgpa'] && $scholarship['min_cgpa'] && $profile['cgpa'] < $scholarship['min_cgpa']) {
                                        $eligible = false;
                                        $warnings[] = "CGPA: " . $profile['cgpa'] . " < " . $scholarship['min_cgpa'];
                                    }
                                    
                                    if ($profile['ielts_score'] && $scholarship['min_ielts'] && $profile['ielts_score'] < $scholarship['min_ielts']) {
                                        $eligible = false;
                                        $warnings[] = "IELTS: " . $profile['ielts_score'] . " < " . $scholarship['min_ielts'];
                                    }
                                    
                                    if ($eligible): ?>
                                        <div class="flex items-center text-green-600 text-sm">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Eligible
                                        </div>
                                    <?php else: ?>
                                        <div class="flex items-center text-red-600 text-sm">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Needs Improvement
                                        </div>
                                        <div class="mt-2 text-xs text-red-500">
                                            <?php foreach ($warnings as $warning): ?>
                                                <div>• <?php echo $warning; ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Deadline -->
                            <div class="mb-4">
                                <h4 class="text-sm font-semibold text-gray-700 mb-2">Application Deadline</h4>
                                <?php
                                $deadline = new DateTime($scholarship['deadline']);
                                $now = new DateTime();
                                $days_remaining = $now->diff($deadline)->days;
                                $is_past_deadline = $deadline < $now;
                                
                                if ($is_past_deadline): ?>
                                    <p class="text-sm text-red-600 font-semibold">Deadline Passed</p>
                                <?php elseif ($days_remaining <= 30): ?>
                                    <p class="text-sm text-orange-600 font-semibold">Due in <?php echo $days_remaining; ?> days</p>
                                <?php else: ?>
                                    <p class="text-sm text-gray-600"><?php echo $deadline->format('F j, Y'); ?></p>
                                <?php endif; ?>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                <a href="<?php echo htmlspecialchars($scholarship['application_link']); ?>" 
                                    target="_blank"
                                    class="flex-1 bg-green-600 text-white text-center px-4 py-2 rounded-md hover:bg-green-700 text-sm">
                                    Apply Now
                                </a>
                                <button onclick="addToFavorites(<?php echo $scholarship['id']; ?>)" 
                                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 text-sm">
                                    ❤️
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No scholarships found</h3>
                <p class="text-gray-500 mb-4">
                    <?php if ($country_filter || $cgpa_filter): ?>
                        Try adjusting your filters or broadening your search criteria.
                    <?php else: ?>
                        No scholarships are currently available. Check back later for new opportunities.
                    <?php endif; ?>
                </p>
                <?php if ($country_filter || $cgpa_filter): ?>
                    <a href="scholarship-matcher.php" class="text-blue-600 hover:text-blue-500">Clear filters</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Tips Section -->
        <div class="mt-12 bg-green-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-green-900 mb-4">🎯 Scholarship Application Tips</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-green-800">
                <div>
                    <strong>Start Early:</strong> Begin applications 6-12 months before deadlines.
                </div>
                <div>
                    <strong>Tailor Applications:</strong> Customize each application to the specific scholarship.
                </div>
                <div>
                    <strong>Strong References:</strong> Choose referees who know you well academically.
                </div>
                <div>
                    <strong>Proofread Everything:</strong> Ensure all documents are error-free and professional.
                </div>
            </div>
        </div>
    </div>

    <script>
        function addToFavorites(scholarshipId) {
            // This would typically save to a favorites table
            alert('Feature coming soon! This will save scholarships to your favorites.');
        }
    </script>
    
    <!-- AI Chatbot Popup -->
    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
