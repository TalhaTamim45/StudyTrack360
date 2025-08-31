<?php
// ChatGPT API Integration for StudyTrack360
// This file handles all ChatGPT API calls for IELTS practice and chatbot support

class ChatGPTAPI {
    private $api_key;
    private $api_url = 'https://api.openai.com/v1/chat/completions';
    
    public function __construct($api_key) {
        $this->api_key = $api_key;
    }
    
    /**
     * Generate IELTS practice questions using ChatGPT
     */
    public function generateIELTSQuestions($skill, $difficulty, $count = 5) {
        $prompt = "Generate {$count} IELTS {$skill} practice questions with {$difficulty} difficulty level. 
        For each question, provide:
        1. The question text
        2. Multiple choice options (A, B, C, D) for reading/listening
        3. The correct answer
        4. A brief explanation
        
        Format the response as JSON with this structure:
        {
            \"questions\": [
                {
                    \"question\": \"question text\",
                    \"options\": [\"option A\", \"option B\", \"option C\", \"option D\"],
                    \"correct_answer\": \"A\",
                    \"explanation\": \"brief explanation\"
                }
            ]
        }
        
        Make sure the questions are relevant to IELTS {$skill} test format and {$difficulty} level.";
        
        return $this->makeAPIRequest($prompt);
    }
    
    /**
     * Check IELTS practice answers using ChatGPT
     */
    public function checkIELTSAnswer($question, $user_answer, $correct_answer, $explanation = '') {
        $prompt = "Question: {$question}
        User's answer: {$user_answer}
        Correct answer: {$correct_answer}
        Explanation: {$explanation}
        
        Evaluate the user's answer and provide:
        1. Whether it's correct (true/false)
        2. A brief feedback explaining why it's right or wrong
        3. Tips for improvement if applicable
        
        Format as JSON:
        {
            \"is_correct\": true/false,
            \"feedback\": \"detailed feedback\",
            \"tips\": \"improvement tips\"
        }";
        
        return $this->makeAPIRequest($prompt);
    }
    
    /**
     * Generate chatbot response for study abroad queries
     */
    public function generateChatbotResponse($user_message, $user_profile = null) {
        $profile_context = '';
        if ($user_profile) {
            $profile_context = "User Profile: CGPA: {$user_profile['cgpa']}, IELTS: {$user_profile['ielts_score']}, Target Country: {$user_profile['target_country']}. ";
        }
        
        $prompt = "{$profile_context}User Message: {$user_message}
        
        You are an AI study abroad advisor. Provide helpful, accurate, and encouraging advice about:
        - Study abroad requirements and eligibility
        - CGPA and IELTS score interpretation
        - Scholarship opportunities
        - Application deadlines and processes
        - Country-specific guidelines
        - Visa requirements
        - General study abroad guidance
        
        Keep responses concise (2-3 sentences), friendly, and actionable. If the user asks about specific scores or requirements, provide personalized advice based on their profile.";
        
        return $this->makeAPIRequest($prompt);
    }
    
    /**
     * Make the actual API request to ChatGPT
     */
    private function makeAPIRequest($prompt) {
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->api_key
        ];
        
        $data = [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a helpful study abroad advisor and IELTS practice expert. Always respond in the exact format requested.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => 1000,
            'temperature' => 0.7
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->api_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $error
            ];
        }
        
        if ($http_code !== 200) {
            return [
                'success' => false,
                'error' => 'API Error: HTTP ' . $http_code,
                'response' => $response
            ];
        }
        
        $response_data = json_decode($response, true);
        
        if (!$response_data || !isset($response_data['choices'][0]['message']['content'])) {
            return [
                'success' => false,
                'error' => 'Invalid API response format'
            ];
        }
        
        $content = $response_data['choices'][0]['message']['content'];
        
        // Try to parse JSON response
        $json_start = strpos($content, '{');
        $json_end = strrpos($content, '}');
        
        if ($json_start !== false && $json_end !== false) {
            $json_content = substr($content, $json_start, $json_end - $json_start + 1);
            $parsed_json = json_decode($json_content, true);
            
            if ($parsed_json) {
                return [
                    'success' => true,
                    'data' => $parsed_json
                ];
            }
        }
        
        // If JSON parsing fails, return the raw content
        return [
            'success' => true,
            'data' => $content
        ];
    }
}

// Initialize ChatGPT API with the provided key
$chatgpt_api = new ChatGPTAPI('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');
?>
