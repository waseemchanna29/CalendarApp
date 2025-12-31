<?php
// ============================================
// File: resources/views/welcome.blade.php (Updated)
// ============================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Calendar App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-50 to-blue-100">
    <div class="flex justify-center items-center px-4 py-12 min-h-screen">
        <div class="w-full max-w-4xl">
            <div class="mb-12 text-center">
                <h1 class="mb-4 font-bold text-gray-900 text-6xl">📅</h1>
                <h2 class="mb-4 font-bold text-gray-900 text-4xl">Calendar Management App</h2>
                <p class="mb-8 text-gray-600 text-xl">
                    Seamlessly manage your Google Calendar events in one place
                </p>
                
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 shadow-lg px-8 py-4 rounded-lg font-semibold text-white hover:scale-105 transition duration-150 transform">
                    Get Started
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <!-- Features Grid -->
            <div class="gap-8 grid md:grid-cols-3 mt-16">
                <div class="bg-white shadow-md p-6 rounded-xl">
                    <div class="mb-4 text-3xl">🔐</div>
                    <h3 class="mb-2 font-semibold text-xl">Secure Login</h3>
                    <p class="text-gray-600">Sign in safely with your Google account</p>
                </div>
                
                <div class="bg-white shadow-md p-6 rounded-xl">
                    <div class="mb-4 text-3xl">📝</div>
                    <h3 class="mb-2 font-semibold text-xl">Easy Event Creation</h3>
                    <p class="text-gray-600">Create and manage events with simple forms</p>
                </div>
                
                <div class="bg-white shadow-md p-6 rounded-xl">
                    <div class="mb-4 text-3xl">🔄</div>
                    <h3 class="mb-2 font-semibold text-xl">Real-time Sync</h3>
                    <p class="text-gray-600">All changes sync instantly with Google Calendar</p>
                </div>
            </div>
        </div>
    </div>
</body>