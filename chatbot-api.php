<?php
session_start();
require_once 'config/database.php';
require_once 'config/chatgpt_api.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

// Get user profile for personalized responses
$stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$profile = $stmt->fetch();

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        exit();
    }
    
    $action = $input['action'] ?? '';
    $message = $input['message'] ?? '';
    
    if (empty($message)) {
        echo json_encode(['success' => false, 'error' => 'Message is required']);
        exit();
    }
    
    try {
        switch ($action) {
            case 'chat':
                $response = $chatgpt_api->generateChatbotResponse($message, $profile);
                
                if ($response['success']) {
                    if (is_array($response['data'])) {
                        // If it's structured data, extract the response
                        $chat_response = $response['data']['response'] ?? $response['data']['message'] ?? 'I understand your question. Let me help you with that.';
                    } else {
                        // If it's a string, use it directly
                        $chat_response = $response['data'];
                    }
                } else {
                    // Fallback to local response if API fails
                    $chat_response = getLocalResponse($message, $profile);
                }
                
                echo json_encode([
                    'success' => true,
                    'response' => $chat_response
                ]);
                break;
                
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
                break;
        }
    } catch (Exception $e) {
        // Fallback to local response if there's an error
        $chat_response = getLocalResponse($message, $profile);
        echo json_encode([
            'success' => true,
            'response' => $chat_response
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}

/**
 * Fallback local response function when ChatGPT API is unavailable
 */
function getLocalResponse($message, $profile) {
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
?>
