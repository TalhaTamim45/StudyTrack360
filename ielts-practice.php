<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get filter parameters
$skill_filter = $_GET['skill'] ?? 'reading';
$difficulty_filter = $_GET['difficulty'] ?? 'medium';

// Comprehensive IELTS questions database
$ielts_questions = [
    'reading' => [
        'easy' => [
            [
                'question' => 'What is the main purpose of the passage?',
                'options' => [
                    'To inform about IELTS preparation',
                    'To advertise a course',
                    'To entertain readers',
                    'To criticize the education system'
                ],
                'correct_answer' => 'To inform about IELTS preparation',
                'explanation' => 'The passage focuses on providing information about IELTS preparation strategies and tips.'
            ],
            [
                'question' => 'According to the passage, how many sections are there in the IELTS Reading test?',
                'options' => ['2', '3', '4', '5'],
                'correct_answer' => '3',
                'explanation' => 'The IELTS Reading test consists of 3 sections with increasing difficulty.'
            ],
            [
                'question' => 'What is the recommended time allocation for each reading passage?',
                'options' => ['15 minutes', '20 minutes', '25 minutes', '30 minutes'],
                'correct_answer' => '20 minutes',
                'explanation' => 'Each reading passage should take approximately 20 minutes to complete thoroughly.'
            ]
        ],
        'medium' => [
            [
                'question' => 'Which of the following is NOT a reading strategy mentioned in the text?',
                'options' => [
                    'Skimming for main ideas',
                    'Scanning for specific information',
                    'Memorizing the entire text',
                    'Identifying key words'
                ],
                'correct_answer' => 'Memorizing the entire text',
                'explanation' => 'Memorizing is not an effective reading strategy. Focus on understanding main ideas and finding specific information.'
            ],
            [
                'question' => 'What should you do first when approaching a reading passage?',
                'options' => [
                    'Read the questions first',
                    'Read the passage completely',
                    'Look at the title and headings',
                    'Start answering immediately'
                ],
                'correct_answer' => 'Look at the title and headings',
                'explanation' => 'Always start by examining the title, headings, and any visual elements to understand the topic.'
            ],
            [
                'question' => 'How many words should you typically write for a short answer question?',
                'options' => ['1-2 words', '2-3 words', '3-4 words', 'No limit'],
                'correct_answer' => '2-3 words',
                'explanation' => 'Short answer questions usually require 2-3 words maximum. Read the instructions carefully.'
            ]
        ],
        'hard' => [
            [
                'question' => 'In academic reading, what is the purpose of topic sentences?',
                'options' => [
                    'To provide background information',
                    'To introduce the main idea of a paragraph',
                    'To conclude the argument',
                    'To list examples'
                ],
                'correct_answer' => 'To introduce the main idea of a paragraph',
                'explanation' => 'Topic sentences introduce the main idea that the paragraph will develop and support.'
            ],
            [
                'question' => 'What does "inference" mean in reading comprehension?',
                'options' => [
                    'Reading between the lines',
                    'Finding facts directly stated',
                    'Summarizing the text',
                    'Translating words'
                ],
                'correct_answer' => 'Reading between the lines',
                'explanation' => 'Inference involves understanding implied meaning that is not directly stated in the text.'
            ],
            [
                'question' => 'Which reading question type requires you to match information from different parts of the text?',
                'options' => [
                    'Multiple choice',
                    'True/False/Not Given',
                    'Matching headings',
                    'Sentence completion'
                ],
                'correct_answer' => 'Matching headings',
                'explanation' => 'Matching headings requires understanding the main idea of each paragraph and connecting it to appropriate headings.'
            ]
        ]
    ],
    'writing' => [
        'easy' => [
            [
                'question' => 'What is the minimum word count for IELTS Writing Task 1?',
                'options' => ['100 words', '150 words', '200 words', '250 words'],
                'correct_answer' => '150 words',
                'explanation' => 'Task 1 requires a minimum of 150 words. Writing fewer words will result in a lower score.'
            ],
            [
                'question' => 'Which tense is most commonly used in Task 1 when describing data?',
                'options' => ['Past simple', 'Present simple', 'Future simple', 'Present perfect'],
                'correct_answer' => 'Present simple',
                'explanation' => 'Present simple is used to describe current data and trends shown in charts and graphs.'
            ],
            [
                'question' => 'What should you include in the introduction of Task 1?',
                'options' => [
                    'Your opinion about the data',
                    'A description of what the chart shows',
                    'Predictions about future trends',
                    'Personal experiences'
                ],
                'correct_answer' => 'A description of what the chart shows',
                'explanation' => 'The introduction should briefly describe what the visual data represents.'
            ]
        ],
        'medium' => [
            [
                'question' => 'How many paragraphs should a Task 2 essay typically have?',
                'options' => ['2', '3', '4', '5'],
                'correct_answer' => '4',
                'explanation' => 'A well-structured Task 2 essay should have an introduction, 2 body paragraphs, and a conclusion.'
            ],
            [
                'question' => 'What is the purpose of a topic sentence in an essay paragraph?',
                'options' => [
                    'To introduce the main idea',
                    'To provide examples',
                    'To conclude the paragraph',
                    'To ask a question'
                ],
                'correct_answer' => 'To introduce the main idea',
                'explanation' => 'Topic sentences introduce the main point that the paragraph will develop and support.'
            ],
            [
                'question' => 'Which linking word is used to show contrast?',
                'options' => ['Furthermore', 'However', 'Moreover', 'Additionally'],
                'correct_answer' => 'However',
                'explanation' => '"However" is used to show contrast or opposition between ideas.'
            ]
        ],
        'hard' => [
            [
                'question' => 'What is the difference between "discuss both views" and "to what extent do you agree"?',
                'options' => [
                    'There is no difference',
                    'Discuss both views requires balanced argument, to what extent allows personal opinion',
                    'Discuss both views is easier',
                    'To what extent is only for academic writing'
                ],
                'correct_answer' => 'Discuss both views requires balanced argument, to what extent allows personal opinion',
                'explanation' => 'Discuss both views requires presenting both sides equally, while to what extent allows you to express your position.'
            ],
            [
                'question' => 'What is the purpose of a counter-argument in an essay?',
                'options' => [
                    'To confuse the reader',
                    'To show you understand opposing views',
                    'To make the essay longer',
                    'To avoid taking a position'
                ],
                'correct_answer' => 'To show you understand opposing views',
                'explanation' => 'Counter-arguments demonstrate critical thinking and show you can consider multiple perspectives.'
            ],
            [
                'question' => 'Which cohesive device is used to show cause and effect?',
                'options' => [
                    'Nevertheless',
                    'Consequently',
                    'In contrast',
                    'Furthermore'
                ],
                'correct_answer' => 'Consequently',
                'explanation' => '"Consequently" shows that one thing results from another, indicating cause and effect.'
            ]
        ]
    ]
];

// Get questions based on filters
$current_questions = [];
if (isset($ielts_questions[$skill_filter][$difficulty_filter])) {
    $current_questions = $ielts_questions[$skill_filter][$difficulty_filter];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IELTS Practice - StudyTrack360</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <?php include 'components/navigation.php'; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">IELTS Practice</h1>
            <p class="text-gray-600">Practice your IELTS skills with comprehensive questions for all levels</p>
        </div>

        <!-- Practice Options -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Practice Options</h3>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="skill" class="block text-sm font-medium text-gray-700 mb-1">Skill Focus</label>
                    <select name="skill" id="skill" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="reading" <?php echo $skill_filter === 'reading' ? 'selected' : ''; ?>>Reading</option>
                        <option value="writing" <?php echo $skill_filter === 'writing' ? 'selected' : ''; ?>>Writing</option>
                    </select>
                </div>
                <div>
                    <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-1">Difficulty Level</label>
                    <select name="difficulty" id="difficulty" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="easy" <?php echo $difficulty_filter === 'easy' ? 'selected' : ''; ?>>Easy (3 questions)</option>
                        <option value="medium" <?php echo $difficulty_filter === 'medium' ? 'selected' : ''; ?>>Medium (3 questions)</option>
                        <option value="hard" <?php echo $difficulty_filter === 'hard' ? 'selected' : ''; ?>>Hard (3 questions)</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Start Practice
                    </button>
                </div>
            </form>
        </div>

        <!-- Practice Quiz -->
        <?php if (!empty($current_questions)): ?>
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">IELTS Practice Quiz</h3>
                    <div class="text-sm text-gray-600">
                        <span class="font-medium"><?php echo ucfirst($skill_filter); ?></span> - 
                        <span class="font-medium"><?php echo ucfirst($difficulty_filter); ?></span> Level
                    </div>
                </div>

                <!-- Quiz Container -->
                <div id="quizContainer">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">Question <span id="currentQuestion">1</span> of <?php echo count($current_questions); ?></span>
                        </div>
                        <div class="text-sm text-gray-600">
                            Time: <span id="timer">00:00</span>
                        </div>
                    </div>
                    
                    <div id="questionsList"></div>
                </div>

                <!-- Results Section (Hidden initially) -->
                <div id="resultsContainer" class="hidden">
                    <div class="text-center py-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Quiz Results</h3>
                        <div class="text-6xl font-bold text-blue-600 mb-4" id="scoreDisplay">0%</div>
                        <p class="text-lg text-gray-600 mb-6" id="scoreMessage"></p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-2">Correct Answers</h4>
                                <p class="text-2xl font-bold text-green-600" id="correctAnswers">0</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-2">Total Questions</h4>
                                <p class="text-2xl font-bold text-blue-600"><?php echo count($current_questions); ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-2">Time Taken</h4>
                                <p class="text-2xl font-bold text-purple-600" id="timeTaken">00:00</p>
                            </div>
                        </div>

                        <div class="space-y-4" id="answerReview"></div>

                        <div class="mt-8 space-x-4">
                            <button onclick="retakeQuiz()" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                                Retake Quiz
                            </button>
                            <a href="ielts-practice.php" class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                                New Quiz
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Select Practice Options</h3>
                <p class="text-gray-500">Choose your skill focus and difficulty level above to start practicing.</p>
            </div>
        <?php endif; ?>

        <!-- IELTS Tips -->
        <div class="bg-blue-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">📚 IELTS Preparation Tips</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-800">
                <div>
                    <strong>Reading:</strong> Skim first, then read carefully. Look for keywords and main ideas.
                </div>
                <div>
                    <strong>Writing:</strong> Plan your essay structure before writing. Use clear topic sentences.
                </div>
                <div>
                    <strong>Time Management:</strong> Allocate time wisely - don't spend too long on difficult questions.
                </div>
                <div>
                    <strong>Practice Regularly:</strong> Consistent practice improves your skills and confidence.
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentQuestionIndex = 0;
        let questions = <?php echo json_encode($current_questions); ?>;
        let totalQuestions = questions.length;
        let startTime = Date.now();
        let timerInterval;

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            if (totalQuestions > 0) {
                renderQuestions();
                startTimer();
            }
        });

        function startTimer() {
            startTime = Date.now();
            timerInterval = setInterval(updateTimer, 1000);
        }

        function updateTimer() {
            const elapsed = Math.floor((Date.now() - startTime) / 1000);
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            document.getElementById('timer').textContent = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        function renderQuestions() {
            const questionsList = document.getElementById('questionsList');
            questionsList.innerHTML = '';

            questions.forEach((question, index) => {
                const questionDiv = document.createElement('div');
                questionDiv.className = `question-block ${index === 0 ? '' : 'hidden'}`;
                questionDiv.setAttribute('data-question', index);

                const optionsHtml = `
                    <div class="space-y-3 mb-6">
                        ${question.options.map((option, optIndex) => `
                            <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                <input type="radio" name="q${index}" value="${option}" class="mr-3 text-blue-600 focus:ring-blue-500">
                                <span class="text-gray-700">${option}</span>
                            </label>
                        `).join('')}
                    </div>
                `;

                questionDiv.innerHTML = `
                    <div class="mb-4">
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded mb-2">
                            Question ${index + 1} of ${totalQuestions}
                        </span>
                    </div>
                    
                    <h4 class="text-lg font-medium text-gray-900 mb-4">${question.question}</h4>
                    
                    ${optionsHtml}
                    
                    <div class="flex justify-between">
                        ${index > 0 ? `<button onclick="previousQuestion()" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">Previous</button>` : '<div></div>'}
                        ${index < questions.length - 1 ? `<button onclick="nextQuestion()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">Next</button>` : `<button onclick="submitQuiz()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">Submit Quiz</button>`}
                    </div>
                `;

                questionsList.appendChild(questionDiv);
            });
        }

        function showQuestion(index) {
            // Hide all questions
            document.querySelectorAll('.question-block').forEach(block => {
                block.classList.add('hidden');
            });
            
            // Show current question
            document.querySelector(`[data-question="${index}"]`).classList.remove('hidden');
            
            // Update question counter
            document.getElementById('currentQuestion').textContent = index + 1;
        }

        function nextQuestion() {
            if (currentQuestionIndex < totalQuestions - 1) {
                currentQuestionIndex++;
                showQuestion(currentQuestionIndex);
            }
        }

        function previousQuestion() {
            if (currentQuestionIndex > 0) {
                currentQuestionIndex--;
                showQuestion(currentQuestionIndex);
            }
        }

        function submitQuiz() {
            clearInterval(timerInterval);
            const endTime = Date.now();
            const timeTaken = Math.floor((endTime - startTime) / 1000);
            const minutes = Math.floor(timeTaken / 60);
            const seconds = timeTaken % 60;
            const timeDisplay = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

            let correctAnswers = 0;
            let answerReview = '';

            questions.forEach((question, index) => {
                const selectedOption = document.querySelector(`input[name="q${index}"]:checked`);
                let userAnswer = '';
                let isCorrect = false;

                if (selectedOption) {
                    userAnswer = selectedOption.value;
                    isCorrect = userAnswer === question.correct_answer;
                }

                if (isCorrect) correctAnswers++;

                // Build answer review
                answerReview += `
                    <div class="text-left p-4 border rounded-lg ${isCorrect ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'}">
                        <h5 class="font-semibold mb-2">Question ${index + 1}</h5>
                        <p class="text-sm text-gray-600 mb-2">${question.question}</p>
                        <p class="text-sm"><strong>Your answer:</strong> ${userAnswer || 'No answer selected'}</p>
                        <p class="text-sm"><strong>Correct answer:</strong> ${question.correct_answer}</p>
                        <p class="text-sm text-gray-600"><strong>Explanation:</strong> ${question.explanation}</p>
                    </div>
                `;
            });

            const score = Math.round((correctAnswers / totalQuestions) * 100);
            
            // Hide quiz, show results
            document.getElementById('quizContainer').classList.add('hidden');
            document.getElementById('resultsContainer').classList.remove('hidden');
            
            // Update results
            document.getElementById('scoreDisplay').textContent = score + '%';
            document.getElementById('correctAnswers').textContent = correctAnswers;
            document.getElementById('timeTaken').textContent = timeDisplay;
            document.getElementById('answerReview').innerHTML = answerReview;
            
            // Set score message
            let scoreMessage = '';
            if (score >= 90) scoreMessage = 'Excellent! You\'re well-prepared for IELTS.';
            else if (score >= 80) scoreMessage = 'Great job! You have a strong foundation.';
            else if (score >= 70) scoreMessage = 'Good work! Keep practicing to improve further.';
            else if (score >= 60) scoreMessage = 'Not bad! Focus on areas that need improvement.';
            else scoreMessage = 'Keep practicing! Review the explanations and try again.';
            
            document.getElementById('scoreMessage').textContent = scoreMessage;
        }

        function retakeQuiz() {
            // Reset form
            document.querySelectorAll('input[type="radio"]').forEach(input => input.checked = false);
            
            // Reset to first question
            currentQuestionIndex = 0;
            showQuestion(0);
            
            // Show quiz, hide results
            document.getElementById('quizContainer').classList.remove('hidden');
            document.getElementById('resultsContainer').classList.add('hidden');
            
            // Restart timer
            startTimer();
        }
    </script>
    
    <!-- AI Chatbot Popup -->
    <?php include 'components/chatbot-popup.php'; ?>
</body>
</html>
