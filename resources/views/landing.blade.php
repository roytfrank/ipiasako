<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ipiasako - Welcome</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white dark:bg-slate-950">
    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 bg-white dark:bg-slate-950 border-b border-gray-200 dark:border-slate-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <h1 class="text-2xl font-bold text-blue-600">ipiasako</h1>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#features" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">Features</a>
                    <a href="#about" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">About</a>
                    <a href="#contact" class="text-gray-700 dark:text-gray-300 hover:text-blue-600">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4 h-screen flex items-center sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-5xl sm:text-6xl font-bold text-gray-900 dark:text-white mb-6">
                Welcome to ipiasako
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 mb-8 max-w-2xl mx-auto">
                Build amazing web applications with a modern, powerful Laravel framework. Create, innovate, and scale with ease.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#features" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Get Started
                </a>
                <a href="#about" class="bg-gray-200 dark:bg-slate-800 text-gray-900 dark:text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-slate-700 transition">
                    Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-4 h-screen flex items-center  sm:px-6 lg:px-8 bg-gray-50 dark:bg-slate-900">
        <div class="max-w-6xl mx-auto">
            <h3 class="text-4xl font-bold text-center text-gray-900 dark:text-white mb-16">
                Features
            </h3>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white dark:bg-slate-800 rounded-lg p-8 shadow-md hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Lightning Fast</h4>
                    <p class="text-gray-600 dark:text-gray-400">Built on modern frameworks with optimized performance out of the box.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white dark:bg-slate-800 rounded-lg p-8 shadow-md hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Secure</h4>
                    <p class="text-gray-600 dark:text-gray-400">Enterprise-grade security with built-in protection against common vulnerabilities.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white dark:bg-slate-800 rounded-lg p-8 shadow-md hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">Scalable</h4>
                    <p class="text-gray-600 dark:text-gray-400">Designed to grow with your application from startup to enterprise scale.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 h-screen flex items-center  px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h3 class="text-4xl font-bold text-gray-900 dark:text-white mb-8">About ipiasako</h3>
            <p class="text-lg text-gray-600 dark:text-gray-400 mb-6">
                ipiasako is a modern web application built on Laravel, a beautiful and elegant PHP framework.
                We're committed to providing developers with the tools they need to build amazing applications quickly and securely.
            </p>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Whether you're building a simple website or a complex enterprise application, our platform provides
                the flexibility, power, and security you need to succeed.
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 px-4 sm:px-6 lg:px-8 bg-blue-600">
        <div class="max-w-4xl mx-auto text-center">
            <h3 class="text-4xl font-bold text-white mb-4">Ready to get started?</h3>
            <p class="text-blue-100 mb-8 text-lg">
                Join thousands of developers building with ipiasako today.
            </p>
            <button class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                Get Started Now
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 dark:bg-black text-gray-400 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto text-center">
            <p>&copy; 2026 ipiasako. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
