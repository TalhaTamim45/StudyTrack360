<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user profile for personalized responses
$stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();

// Get FAQ categories
$stmt = $pdo->prepare("SELECT DISTINCT category FROM chatbot_faq WHERE category IS NOT NULL ORDER BY category");
$stmt->execute();
$categories = $stmt->fetchAll();

// Get all FAQs
$stmt = $pdo->prepare("SELECT * FROM chatbot_faq ORDER BY category, id");
$stmt->execute();
$faqs = $stmt->fetchAll();

// Simple AI response function
function getAIResponse($message, $profile) {
    $message = strtolower(trim($message));
    
    // Check for specific keywords and provide contextual responses
    if (strpos($message, 'cgpa') !== false) {
        if ($profile && $profile['cgpa']) {
            $cgpa = $profile['cgpa'];
            if ($cgpa >= 3.5) {
                return "Your CGPA of {$cgpa} is excellent! You meet the requirements for most competitive programs. Keep maintaining this high standard.";
            } elseif ($cgpa >= 3.0) {
                return "Your CGPA of {$cgpa} is good. You meet basic requirements, but consider improving it to 3.5+ for competitive scholarships.";
            } else {
                return "Your current CGPA of {$cgpa} needs improvement. Focus on your studies to reach at least 3.0 for most programs.";
            }
        } else {
            return "I don't see your CGPA in your profile. Please update your profile with your current CGPA to get personalized advice.";
        }
    }
    
    if (strpos($message, 'ielts') !== false) {
        if ($profile && $profile['ielts_score']) {
            $ielts = $profile['ielts_score'];
            if ($ielts >= 7.0) {
                return "Your IELTS score of {$ielts} is excellent! You exceed requirements for most programs.";
            } elseif ($ielts >= 6.5) {
                return "Your IELTS score of {$ielts} meets most requirements. Consider improving to 7.0+ for competitive programs.";
            } else {
                return "Your IELTS score of {$ielts} needs improvement. Most programs require 6.5+, with competitive ones needing 7.0+.";
            }
        } else {
            return "I don't see your IELTS score. Most programs require 6.5+, with competitive ones needing 7.0+. Take the test and update your profile.";
        }
    }
    
    if (strpos($message, 'scholarship') !== false) {
        if ($profile && $profile['cgpa'] && $profile['cgpa'] >= 3.5) {
            return "With your strong CGPA, you're eligible for many scholarships! Check our scholarship matcher for opportunities matching your profile.";
        } else {
            return "Focus on improving your CGPA to 3.5+ for better scholarship opportunities. Many scholarships have minimum CGPA requirements.";
        }
    }
    
    if (strpos($message, 'deadline') !== false || strpos($message, 'when') !== false) {
        return "Application deadlines vary by country and program. Generally, apply 6-12 months before your intended start date. Check our country guidelines for specific deadlines.";
    }
    
    if (strpos($message, 'cost') !== false || strpos($message, 'money') !== false || strpos($message, 'expensive') !== false) {
        return "Study abroad costs vary significantly by country. Germany is often most affordable (€10,000-15,000/year), while USA/UK can be $30,000-50,000/year. Check our country guidelines for detailed cost breakdowns.";
    }
    
    if (strpos($message, 'visa') !== false) {
        return "Visa requirements vary by country. Generally, you'll need: acceptance letter, financial proof, IELTS scores, health insurance, and bank statements. Start the visa process 3-6 months before departure.";
    }
    
    if (strpos($message, 'help') !== false || strpos($message, 'what') !== false) {
        return "I can help you with study abroad questions! Ask me about CGPA requirements, IELTS scores, scholarships, deadlines, costs, visas, or any other study abroad topics.";
    }
    
    // Default response
    return "I'm here to help with your study abroad journey! Ask me about requirements, deadlines, costs, scholarships, or any other questions you have.";
}

$chat_response = '';
$user_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $user_message = trim($_POST['message']);
    if (!empty($user_message)) {
        $chat_response = getAIResponse($user_message, $profile);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chatbot Support - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="dashboard.php" class="text-2xl font-bold">StudyTrack360</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="dashboard.php" class="hover:text-blue-200">Dashboard</a>
                    <a href="logout.php" class="hover:text-blue-200">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">AI Chatbot Support</h1>
            <p class="text-gray-600">Get instant answers to your study abroad questions with our AI-powered assistant</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Chat Interface -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Chat with StudyTrack360 AI</h3>
                    
                    <!-- Chat Messages -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-4 min-h-[400px] max-h-[400px] overflow-y-auto">
                        <!-- Welcome Message -->
                        <div class="flex items-start mb-4">
                            <div class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">
                                AI
                            </div>
                            <div class="bg-blue-100 rounded-lg p-3 max-w-xs">
                                <p class="text-sm text-blue-900">
                                    Hello! I'm your StudyTrack360 AI assistant. I can help you with study abroad questions about requirements, deadlines, costs, scholarships, and more. How can I help you today?
                                </p>
                            </div>
                        </div>

                        <!-- User Message -->
                        <?php if ($user_message): ?>
                            <div class="flex items-start justify-end mb-4">
                                <div class="bg-green-100 rounded-lg p-3 max-w-xs">
                                    <p class="text-sm text-green-900"><?php echo htmlspecialchars($user_message); ?></p>
                                </div>
                                <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold ml-3">
                                    You
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- AI Response -->
                        <?php if ($chat_response): ?>
                            <div class="flex items-start mb-4">
                                <div class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">
                                    AI
                                </div>
                                <div class="bg-blue-100 rounded-lg p-3 max-w-xs">
                                    <p class="text-sm text-blue-900"><?php echo htmlspecialchars($chat_response); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Chat Input -->
                    <form method="POST" class="flex space-x-2">
                        <input type="text" name="message" value="<?php echo htmlspecialchars($user_message); ?>" 
                            placeholder="Ask me anything about study abroad..." 
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Send
                        </button>
                    </form>

                    <!-- Quick Questions -->
                    <div class="mt-4">
                        <p class="text-sm text-gray-600 mb-2">Quick questions:</p>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="askQuestion('What CGPA do I need?')" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                CGPA Requirements
                            </button>
                            <button onclick="askQuestion('IELTS score requirements')" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                IELTS Requirements
                            </button>
                            <button onclick="askQuestion('Scholarship opportunities')" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                Scholarships
                            </button>
                            <button onclick="askQuestion('Application deadlines')" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                Deadlines
                            </button>
                            <button onclick="askQuestion('Study abroad costs')" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                Costs
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - FAQ and Profile -->
            <div class="space-y-6">
                <!-- User Profile Summary -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Profile Summary</h3>
                    <?php if ($profile): ?>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-medium"><?php echo htmlspecialchars($profile['full_name']); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">CGPA:</span>
                                <span class="font-medium"><?php echo $profile['cgpa'] ? number_format($profile['cgpa'], 2) : 'Not set'; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">IELTS:</span>
                                <span class="font-medium"><?php echo $profile['ielts_score'] ? number_format($profile['ielts_score'], 1) : 'Not set'; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Target Country:</span>
                                <span class="font-medium"><?php echo htmlspecialchars($profile['target_country'] ?? 'Not set'); ?></span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="dashboard.php" class="text-blue-600 hover:text-blue-500 text-sm">Update Profile</a>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-sm">Profile not found. Please complete your profile setup.</p>
                    <?php endif; ?>
                </div>

                <!-- FAQ Categories -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Frequently Asked Questions</h3>
                    <div class="space-y-3">
                        <?php foreach ($categories as $category): ?>
                            <div class="border-b border-gray-100 pb-2">
                                <h4 class="font-medium text-gray-900 mb-2"><?php echo ucfirst($category); ?></h4>
                                <div class="space-y-2">
                                    <?php foreach ($faqs as $faq): ?>
                                        <?php if ($faq['category'] === $category['category']): ?>
                                            <button onclick="askQuestion('<?php echo addslashes($faq['question']); ?>')" 
                                                class="text-left text-sm text-gray-600 hover:text-blue-600 block w-full text-left">
                                                • <?php echo htmlspecialchars($faq['question']); ?>
                                            </button>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tips -->
                <div class="bg-blue-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">💡 Pro Tips</h3>
                    <div class="space-y-2 text-sm text-blue-800">
                        <div>• Be specific in your questions for better answers</div>
                        <div>• Update your profile regularly for personalized advice</div>
                        <div>• Use the quick question buttons for common topics</div>
                        <div>• Check our detailed guides for comprehensive information</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function askQuestion(question) {
            // Create a form and submit it with the question
            const form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'message';
            input.value = question;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }

        // Auto-scroll to bottom of chat
        const chatContainer = document.querySelector('.bg-gray-50');
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    </script>
</body>
</html>
