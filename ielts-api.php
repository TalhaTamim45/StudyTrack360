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

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        exit();
    }
    
    $action = $input['action'] ?? '';
    
    try {
        switch ($action) {
            case 'generate_questions':
                $skill = $input['skill'] ?? 'reading';
                $difficulty = $input['difficulty'] ?? 'medium';
                $count = $input['count'] ?? 5;
                
                $response = $chatgpt_api->generateIELTSQuestions($skill, $difficulty, $count);
                
                if ($response['success']) {
                    echo json_encode([
                        'success' => true,
                        'questions' => $response['data']['questions'] ?? $response['data']
                    ]);
                } else {
                    // Fallback to local questions if API fails
                    $fallback_questions = getFallbackQuestions($skill, $difficulty, $count);
                    echo json_encode([
                        'success' => true,
                        'questions' => $fallback_questions,
                        'fallback' => true
                    ]);
                }
                break;
                
            case 'check_answer':
                $question = $input['question'] ?? '';
                $user_answer = $input['user_answer'] ?? '';
                $correct_answer = $input['correct_answer'] ?? '';
                $explanation = $input['explanation'] ?? '';
                
                if (empty($question) || empty($user_answer) || empty($correct_answer)) {
                    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
                    exit();
                }
                
                $response = $chatgpt_api->checkIELTSAnswer($question, $user_answer, $correct_answer, $explanation);
                
                if ($response['success']) {
                    echo json_encode([
                        'success' => true,
                        'result' => $response['data']
                    ]);
                } else {
                    // Fallback to local answer checking if API fails
                    $fallback_result = checkFallbackAnswer($user_answer, $correct_answer);
                    echo json_encode([
                        'success' => true,
                        'result' => $fallback_result,
                        'fallback' => true
                    ]);
                }
                break;
                
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
                break;
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}

/**
 * Fallback questions when ChatGPT API is unavailable
 */
function getFallbackQuestions($skill, $difficulty, $count) {
    $questions = [];
    
    // Sample questions for different skills and difficulties
    $sample_questions = [
        'reading' => [
            'easy' => [
                [
                    'question' => 'What is the main purpose of academic reading?',
                    'options' => [
                        'To memorize facts',
                        'To understand and analyze information',
                        'To speed read through texts',
                        'To find spelling mistakes'
                    ],
                    'correct_answer' => 'B',
                    'explanation' => 'Academic reading is primarily about understanding and analyzing information, not just memorizing facts.'
                ],
                [
                    'question' => 'Which reading strategy is most effective for academic texts?',
                    'options' => [
                        'Reading every word slowly',
                        'Skimming and scanning',
                        'Reading backwards',
                        'Reading only the first sentence of each paragraph'
                    ],
                    'correct_answer' => 'B',
                    'explanation' => 'Skimming and scanning are effective strategies for academic reading to get the main ideas quickly.'
                ]
            ],
            'medium' => [
                [
                    'question' => 'What does "inference" mean in reading comprehension?',
                    'options' => [
                        'Reading between the lines',
                        'Finding the main idea',
                        'Identifying supporting details',
                        'Summarizing the text'
                    ],
                    'correct_answer' => 'A',
                    'explanation' => 'Inference means reading between the lines and understanding what is implied but not directly stated.'
                ]
            ],
            'hard' => [
                [
                    'question' => 'How do you identify the author\'s tone in a complex academic text?',
                    'options' => [
                        'By looking at the title only',
                        'By analyzing word choice, sentence structure, and overall message',
                        'By reading the conclusion first',
                        'By counting the number of adjectives'
                    ],
                    'correct_answer' => 'B',
                    'explanation' => 'Author\'s tone is identified through careful analysis of word choice, sentence structure, and overall message.'
                ]
            ]
        ],
        'listening' => [
            'easy' => [
                [
                    'question' => 'What should you do before listening to an audio clip?',
                    'options' => [
                        'Start taking notes immediately',
                        'Read the questions and predict answers',
                        'Close your eyes to focus',
                        'Think about something else'
                    ],
                    'correct_answer' => 'B',
                    'explanation' => 'Reading questions first helps you know what to listen for and makes the listening more effective.'
                ]
            ],
            'medium' => [
                [
                    'question' => 'What is the purpose of note-taking during listening?',
                    'options' => [
                        'To write down every word',
                        'To capture key information and main points',
                        'To impress the examiner',
                        'To fill up the paper'
                    ],
                    'correct_answer' => 'B',
                    'explanation' => 'Note-taking should focus on capturing key information and main points, not every single word.'
                ]
            ]
        ],
        'writing' => [
            'easy' => [
                [
                    'question' => 'What is the basic structure of an academic essay?',
                    'options' => [
                        'Introduction, Body, Conclusion',
                        'Title, Content, End',
                        'Beginning, Middle, End',
                        'Start, Middle, Finish'
                    ],
                    'correct_answer' => 'A',
                    'explanation' => 'The basic structure of an academic essay is Introduction, Body, and Conclusion.'
                ]
            ]
        ],
        'speaking' => [
            'easy' => [
                [
                    'question' => 'What is the purpose of the IELTS Speaking test?',
                    'options' => [
                        'To test your vocabulary knowledge',
                        'To assess your ability to communicate in English',
                        'To check your grammar accuracy',
                        'To measure your pronunciation'
                    ],
                    'correct_answer' => 'B',
                    'explanation' => 'The IELTS Speaking test assesses your overall ability to communicate effectively in English.'
                ]
            ]
        ]
    ];
    
    // Get questions for the requested skill and difficulty
    if (isset($sample_questions[$skill][$difficulty])) {
        $available_questions = $sample_questions[$skill][$difficulty];
        $questions = array_slice($available_questions, 0, min($count, count($available_questions)));
    } else {
        // Fallback to reading easy questions if skill/difficulty not found
        $questions = array_slice($sample_questions['reading']['easy'], 0, min($count, 2));
    }
    
    return $questions;
}

/**
 * Fallback answer checking when ChatGPT API is unavailable
 */
function checkFallbackAnswer($user_answer, $correct_answer) {
    $is_correct = strtoupper(trim($user_answer)) === strtoupper(trim($correct_answer));
    
    if ($is_correct) {
        return [
            'is_correct' => true,
            'feedback' => 'Correct! Well done.',
            'tips' => 'Keep up the good work and continue practicing.'
        ];
    } else {
        return [
            'is_correct' => false,
            'feedback' => 'Incorrect. The correct answer is ' . $correct_answer . '.',
            'tips' => 'Review the question carefully and try to understand why this answer is correct.'
        ];
    }
}
?>
