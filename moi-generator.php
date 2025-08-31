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

// Get MOI templates
$stmt = $pdo->prepare("SELECT * FROM moi_templates ORDER BY title");
$stmt->execute();
$templates = $stmt->fetchAll();

$generated_letter = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $template_id = $_POST['template_id'];
    $university_name = trim($_POST['university_name']);
    $program_name = trim($_POST['program_name']);
    $course_details = trim($_POST['course_details']);
    $personal_goals = trim($_POST['personal_goals']);
    $academic_background = trim($_POST['academic_background']);
    
    if (empty($template_id) || empty($university_name) || empty($program_name)) {
        $error = 'Please fill in all required fields';
    } else {
        try {
            // Get selected template
            $stmt = $pdo->prepare("SELECT * FROM moi_templates WHERE id = ?");
            $stmt->execute([$template_id]);
            $template = $stmt->fetch();
            
            if ($template) {
                // Generate personalized letter
                $generated_letter = $template['content'];
                
                // Replace placeholders with user data
                $replacements = [
                    '[University Name]' => $university_name,
                    '[Program Name]' => $program_name,
                    '[Your Field]' => $profile['program'] ?? 'your field of study',
                    '[Specific Interest]' => $personal_goals ?: 'your specific interests',
                    '[Your Experience]' => $academic_background ?: 'your academic experience',
                    '[Engineering Field]' => $profile['program'] ?? 'your engineering field',
                    '[Specific Area]' => $course_details ?: 'your specific area of interest'
                ];
                
                foreach ($replacements as $placeholder => $value) {
                    $generated_letter = str_replace($placeholder, $value, $generated_letter);
                }
                
                // Add personal touches
                if ($personal_goals) {
                    $generated_letter .= "\n\nMy specific goals for this program include: " . $personal_goals;
                }
                
                if ($course_details) {
                    $generated_letter .= "\n\nI am particularly interested in the following aspects of the program: " . $course_details;
                }
                
                // Add closing
                $generated_letter .= "\n\nI am confident that this program will provide me with the knowledge, skills, and international experience necessary to achieve my career goals. I look forward to the opportunity to contribute to the diverse academic community at " . $university_name . " and to learn from both faculty and fellow students.\n\nThank you for considering my application.\n\nSincerely,\n" . ($profile['full_name'] ?? 'Your Name');
            }
        } catch (PDOException $e) {
            $error = 'Failed to generate letter: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOI Letter Generator - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">MOI Letter Generator</h1>
            <p class="text-gray-600">Generate personalized letters of motivation for your study abroad applications</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left Column - Form -->
            <div>
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Generate Your Letter</h3>
                    <form method="POST">
                        <div class="space-y-4">
                            <div>
                                <label for="template_id" class="block text-sm font-medium text-gray-700">Letter Template *</label>
                                <select name="template_id" id="template_id" required 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select a template</option>
                                    <?php foreach ($templates as $template): ?>
                                        <option value="<?php echo $template['id']; ?>">
                                            <?php echo htmlspecialchars($template['title']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label for="university_name" class="block text-sm font-medium text-gray-700">University Name *</label>
                                <input type="text" name="university_name" id="university_name" required 
                                    placeholder="e.g., University of Oxford" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="program_name" class="block text-sm font-medium text-gray-700">Program Name *</label>
                                <input type="text" name="program_name" id="program_name" required 
                                    placeholder="e.g., Master of Science in Computer Science" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="course_details" class="block text-sm font-medium text-gray-700">Specific Course Interests</label>
                                <textarea name="course_details" id="course_details" rows="3" 
                                    placeholder="What specific aspects of the program interest you most?" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>

                            <div>
                                <label for="personal_goals" class="block text-sm font-medium text-gray-700">Personal Goals</label>
                                <textarea name="personal_goals" id="personal_goals" rows="3" 
                                    placeholder="What do you hope to achieve through this program?" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>

                            <div>
                                <label for="academic_background" class="block text-sm font-medium text-gray-700">Academic Background</label>
                                <textarea name="academic_background" id="academic_background" rows="3" 
                                    placeholder="Briefly describe your relevant academic experience" 
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Generate Letter
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tips -->
                <div class="bg-blue-50 rounded-lg p-6 mt-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">✍️ Writing Tips</h3>
                    <div class="space-y-2 text-sm text-blue-800">
                        <div>• Keep your letter concise (1-2 pages)</div>
                        <div>• Be specific about why you chose this program</div>
                        <div>• Connect your background to your goals</div>
                        <div>• Show enthusiasm and genuine interest</div>
                        <div>• Proofread carefully for grammar and spelling</div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Generated Letter -->
            <div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">Generated Letter</h3>
                        <?php if ($generated_letter): ?>
                            <button onclick="downloadLetter()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm">
                                Download PDF
                            </button>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($generated_letter): ?>
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 min-h-[600px]">
                            <div class="whitespace-pre-wrap text-sm text-gray-800 leading-relaxed">
                                <?php echo nl2br(htmlspecialchars($generated_letter)); ?>
                            </div>
                        </div>
                        
                        <div class="mt-4 flex space-x-2">
                            <button onclick="copyToClipboard()" class="flex-1 bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 text-sm">
                                Copy to Clipboard
                            </button>
                            <button onclick="printLetter()" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                                Print Letter
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-12 text-center">
                            <div class="text-gray-400 mb-4">
                                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No letter generated yet</h3>
                            <p class="text-gray-500">Fill out the form and click "Generate Letter" to create your personalized MOI letter.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Customization Tips -->
                <?php if ($generated_letter): ?>
                    <div class="bg-yellow-50 rounded-lg p-6 mt-6">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-4">🔧 Customization Tips</h3>
                        <div class="space-y-2 text-sm text-yellow-800">
                            <div>• Review and edit the generated letter to make it more personal</div>
                            <div>• Add specific examples from your experience</div>
                            <div>• Adjust the tone to match the university's culture</div>
                            <div>• Ensure the letter flows naturally and reads well</div>
                            <div>• Consider having someone else review your final version</div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard() {
            const letterText = `<?php echo addslashes($generated_letter); ?>`;
            navigator.clipboard.writeText(letterText).then(() => {
                alert('Letter copied to clipboard!');
            }).catch(() => {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = letterText;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('Letter copied to clipboard!');
            });
        }

        function printLetter() {
            const printWindow = window.open('', '_blank');
            const letterContent = `<?php echo addslashes($generated_letter); ?>`;
            
            printWindow.document.write(`
                <html>
                    <head>
                        <title>MOI Letter</title>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; margin: 40px; }
                            .letter { white-space: pre-wrap; }
                        </style>
                    </head>
                    <body>
                        <div class="letter">${letterContent}</div>
                    </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
        }

        function downloadLetter() {
            // This would typically generate a PDF
            alert('PDF download feature coming soon! For now, you can copy and paste the letter into a word processor.');
        }
    </script>
    
    <!-- AI Chatbot Popup -->
    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
