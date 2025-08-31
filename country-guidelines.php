<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user profile for comparison
$stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();

// Get all countries
$stmt = $pdo->prepare("SELECT * FROM countries ORDER BY name");
$stmt->execute();
$countries = $stmt->fetchAll();

// Filter by search if provided
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM countries WHERE name LIKE ? ORDER BY name");
    $stmt->execute(['%' . $search . '%']);
    $countries = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Country Guidelines - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Country-Specific Guidelines</h1>
            <p class="text-gray-600">Explore requirements, costs, and deadlines for your target countries</p>
        </div>

        <!-- Search Bar -->
        <div class="mb-8">
            <form method="GET" class="max-w-md">
                <div class="relative">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                        placeholder="Search countries..." 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </form>
        </div>

        <!-- Countries Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($countries as $country): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <!-- Country Header -->
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6">
                        <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($country['name']); ?></h3>
                        <div class="flex items-center space-x-4 text-sm">
                            <span class="bg-white bg-opacity-20 px-2 py-1 rounded">
                                Min CGPA: <?php echo $country['min_cgpa']; ?>
                            </span>
                            <span class="bg-white bg-opacity-20 px-2 py-1 rounded">
                                Min IELTS: <?php echo $country['min_ielts']; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Country Details -->
                    <div class="p-6">
                        <!-- Requirements -->
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">Requirements</h4>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($country['requirements']); ?></p>
                        </div>

                        <!-- Costs -->
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">Estimated Costs</h4>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($country['costs']); ?></p>
                        </div>

                        <!-- Deadlines -->
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-2">Application Deadlines</h4>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($country['deadlines']); ?></p>
                        </div>

                        <!-- Eligibility Check -->
                        <?php if ($profile): ?>
                            <div class="border-t pt-4">
                                <h4 class="text-sm font-semibold text-gray-700 mb-2">Your Eligibility</h4>
                                <?php
                                $eligible = true;
                                $warnings = [];
                                
                                if ($profile['cgpa'] && $country['min_cgpa'] && $profile['cgpa'] < $country['min_cgpa']) {
                                    $eligible = false;
                                    $warnings[] = "CGPA: " . $profile['cgpa'] . " < " . $country['min_cgpa'];
                                }
                                
                                if ($profile['ielts_score'] && $country['min_ielts'] && $profile['ielts_score'] < $country['min_ielts']) {
                                    $eligible = false;
                                    $warnings[] = "IELTS: " . $profile['ielts_score'] . " < " . $country['min_ielts'];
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

                        <!-- Action Buttons -->
                        <div class="mt-6 flex space-x-2">
                            <a href="scholarship-matcher.php?country=<?php echo urlencode($country['name']); ?>" 
                                class="flex-1 bg-blue-600 text-white text-center px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                                Find Scholarships
                            </a>
                            <a href="visa-checklist.php?country=<?php echo urlencode($country['name']); ?>" 
                                class="flex-1 bg-green-600 text-white text-center px-4 py-2 rounded-md hover:bg-green-700 text-sm">
                                Visa Info
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($countries)): ?>
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">No countries found matching your search.</p>
                <a href="country-guidelines.php" class="text-blue-600 hover:text-blue-500">Clear search</a>
            </div>
        <?php endif; ?>

        <!-- Tips Section -->
        <div class="mt-12 bg-blue-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">💡 Tips for Success</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-800">
                <div>
                    <strong>Early Preparation:</strong> Start preparing at least 12-18 months before your intended start date.
                </div>
                <div>
                    <strong>Documentation:</strong> Keep all academic records, test scores, and financial documents organized.
                </div>
                <div>
                    <strong>Language Skills:</strong> Improve your language proficiency beyond minimum requirements.
                </div>
                <div>
                    <strong>Financial Planning:</strong> Consider living expenses, health insurance, and emergency funds.
                </div>
            </div>
        </div>
    </div>
    
    <!-- AI Chatbot Popup -->
    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
