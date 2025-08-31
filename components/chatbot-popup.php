<?php
// Chatbot Popup Component for StudyTrack360
// This component should be included at the bottom of all pages for logged-in users
if (!isset($_SESSION['user_id'])) return;
?>
<!-- AI Chatbot Popup -->
<div id="chatbot-popup" class="fixed bottom-6 right-6 z-50">
    <!-- Chatbot Toggle Button -->
    <button id="chatbot-toggle" class="bg-blue-600 hover:bg-blue-700 text-white rounded-full w-16 h-16 shadow-lg transition-all duration-300 hover:scale-110 flex items-center justify-center">
        <span class="text-2xl">🤖</span>
    </button>
    
    <!-- Chatbot Chat Window -->
    <div id="chatbot-window" class="hidden absolute bottom-20 right-0 w-96 bg-white rounded-lg shadow-2xl border border-gray-200">
        <!-- Chat Header -->
        <div class="bg-blue-600 text-white p-4 rounded-t-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-xl">🤖</span>
                    <h3 class="font-semibold">AI Study Abroad Advisor</h3>
                </div>
                <button id="chatbot-close" class="text-white hover:text-blue-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Chat Messages -->
        <div id="chatbot-messages" class="h-80 overflow-y-auto p-4 space-y-3">
            <!-- Welcome Message -->
            <div class="flex items-start space-x-2">
                <div class="bg-blue-100 text-blue-800 rounded-lg px-3 py-2 max-w-xs">
                    <p class="text-sm">Hello! I'm your AI study abroad advisor. How can I help you today?</p>
                </div>
            </div>
            
            <!-- Quick Questions -->
            <div class="space-y-2">
                <p class="text-xs text-gray-500 font-medium">Quick Questions:</p>
                <div class="flex flex-wrap gap-2">
                    <button class="quick-question bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1 rounded-full text-xs transition-colors" data-question="What CGPA do I need for scholarships?">
                        CGPA Requirements
                    </button>
                    <button class="quick-question bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1 rounded-full text-xs transition-colors" data-question="When should I apply for study abroad?">
                        Application Timeline
                    </button>
                    <button class="quick-question bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1 rounded-full text-xs transition-colors" data-question="What documents do I need for visa?">
                        Visa Documents
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Chat Input -->
        <div class="border-t border-gray-200 p-4">
            <form id="chatbot-form" class="flex space-x-2">
                <input type="text" id="chatbot-input" placeholder="Ask me anything about study abroad..." 
                       class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors text-sm">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotForm = document.getElementById('chatbot-form');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotMessages = document.getElementById('chatbot-messages');
    
    // Toggle chatbot window
    chatbotToggle.addEventListener('click', function() {
        chatbotWindow.classList.toggle('hidden');
        if (!chatbotWindow.classList.contains('hidden')) {
            chatbotInput.focus();
        }
    });
    
    // Close chatbot window
    chatbotClose.addEventListener('click', function() {
        chatbotWindow.classList.add('hidden');
    });
    
    // Handle quick questions
    document.querySelectorAll('.quick-question').forEach(button => {
        button.addEventListener('click', function() {
            const question = this.getAttribute('data-question');
            addMessage(question, 'user');
            sendMessage(question);
        });
    });
    
    // Handle form submission
    chatbotForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = chatbotInput.value.trim();
        if (message) {
            addMessage(message, 'user');
            sendMessage(message);
            chatbotInput.value = '';
        }
    });
    
    // Add message to chat
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex items-start space-x-2';
        
        if (sender === 'user') {
            messageDiv.innerHTML = `
                <div class="ml-auto">
                    <div class="bg-blue-600 text-white rounded-lg px-3 py-2 max-w-xs">
                        <p class="text-sm">${text}</p>
                    </div>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="bg-blue-100 text-blue-800 rounded-lg px-3 py-2 max-w-xs">
                    <p class="text-sm">${text}</p>
                </div>
            `;
        }
        
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }
    
    // Send message to ChatGPT API
    function sendMessage(message) {
        // Show typing indicator
        const typingDiv = document.createElement('div');
        typingDiv.className = 'flex items-start space-x-2';
        typingDiv.innerHTML = `
            <div class="bg-gray-100 text-gray-600 rounded-lg px-3 py-2">
                <p class="text-sm">🤖 Thinking...</p>
            </div>
        `;
        chatbotMessages.appendChild(typingDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        
        // Make API call
        fetch('chatbot-api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                message: message,
                action: 'chat'
            })
        })
        .then(response => response.json())
        .then(data => {
            // Remove typing indicator
            chatbotMessages.removeChild(typingDiv);
            
            if (data.success) {
                addMessage(data.response, 'bot');
            } else {
                addMessage('Sorry, I encountered an error. Please try again.', 'bot');
            }
        })
        .catch(error => {
            // Remove typing indicator
            chatbotMessages.removeChild(typingDiv);
            addMessage('Sorry, I encountered an error. Please try again.', 'bot');
            console.error('Error:', error);
        });
    }
});
</script>
