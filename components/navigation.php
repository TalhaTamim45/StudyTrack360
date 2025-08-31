<?php
// Navigation component for StudyTrack360
// This file should be included in all pages to provide consistent navigation
?>
<nav class="bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-xl sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo/Brand -->
            <div class="flex items-center">
                <a href="<?php echo isset($_SESSION['user_id']) ? 'dashboard.php' : 'index.php'; ?>" class="text-2xl font-bold bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent hover:from-blue-200 hover:to-white transition-all duration-300 flex items-center space-x-2">
                    <span class="text-3xl">🎓</span>
                    <span>StudyTrack360</span>
                </a>
            </div>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <!-- Main Navigation Menu for Logged-in Users -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="cgpa-tracker.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">📊</span>
                        <span class="text-sm font-medium">CGPA</span>
                    </a>
                    <a href="country-guidelines.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">🌍</span>
                        <span class="text-sm font-medium">Countries</span>
                    </a>
                    <a href="scholarship-matcher.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">💰</span>
                        <span class="text-sm font-medium">Scholarships</span>
                    </a>
                    <a href="moi-generator.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">✍️</span>
                        <span class="text-sm font-medium">MOI Letter</span>
                    </a>
                    <a href="ielts-practice.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">📝</span>
                        <span class="text-sm font-medium">IELTS</span>
                    </a>
                    <a href="eligibility.php" class="group flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200 hover:scale-105">
                        <span class="text-lg group-hover:scale-110 transition-transform duration-200">🎯</span>
                        <span class="text-sm font-medium">Eligibility</span>
                    </a>
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center space-x-3">
                    <span class="hidden sm:block text-sm text-blue-100">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="profile.php" class="flex items-center space-x-1 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200">
                        <span class="text-lg">👤</span>
                        <span class="text-sm font-medium">Profile</span>
                    </a>
                    <a href="admin-login.php" class="flex items-center space-x-1 px-3 py-2 rounded-lg hover:bg-blue-500 hover:shadow-md transition-all duration-200">
                        <span class="text-lg">👨‍💼</span>
                        <span class="text-sm font-medium">Admin</span>
                    </a>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 font-medium">
                        Logout
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="lg:hidden">
                    <button id="mobile-menu-button" class="text-white hover:text-blue-200 focus:outline-none focus:text-blue-200 p-2 rounded-lg hover:bg-blue-500 transition-all duration-200">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            <?php else: ?>
                <!-- Navigation for Non-logged-in Users -->
                <div class="flex items-center space-x-4">
                    <a href="login.php" class="text-blue-100 hover:text-white transition-colors duration-200 font-medium">Login</a>
                    <a href="register.php" class="bg-green-500 hover:bg-green-600 px-6 py-2 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 font-medium">
                        Get Started
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Mobile Menu for Logged-in Users -->
        <?php if(isset($_SESSION['user_id'])): ?>
            <div id="mobile-menu" class="lg:hidden hidden bg-blue-700 border-t border-blue-500 shadow-lg">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="cgpa-tracker.php" class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium hover:text-blue-200 hover:bg-blue-600 transition-all duration-200">
                        <span class="text-xl">📊</span>
                        <span>Update CGPA</span>
                    </a>
                    <a href="country-guidelines.php" class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium hover:text-blue-200 hover:bg-blue-600 transition-all duration-200">
                        <span class="text-xl">🌍</span>
                        <span>Country Guidelines</span>
                    </a>
                    <a href="scholarship-matcher.php" class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium hover:text-blue-200 hover:bg-blue-600 transition-all duration-200">
                        <span class="text-xl">💰</span>
                        <span>Find Scholarships</span>
                    </a>
                    <a href="moi-generator.php" class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium hover:text-blue-200 hover:bg-blue-600 transition-all duration-200">
                        <span class="text-xl">✍️</span>
                        <span>Generate MOI Letter</span>
                    </a>
                    <a href="ielts-practice.php" class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium hover:text-blue-200 hover:bg-blue-600 transition-all duration-200">
                        <span class="text-xl">📝</span>
                        <span>IELTS Practice</span>
                    </a>
                    <a href="eligibility.php" class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium hover:text-blue-200 hover:bg-blue-600 transition-all duration-200">
                        <span class="text-xl">🎯</span>
                        <span>Eligibility Score</span>
                    </a>
                    <a href="profile.php" class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium hover:text-blue-200 hover:bg-blue-600 transition-all duration-200">
                        <span class="text-xl">👤</span>
                        <span>Edit Profile</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>

<script>
// Mobile menu toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('#mobile-menu-button') && !event.target.closest('#mobile-menu')) {
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        }
    });
});
</script>
