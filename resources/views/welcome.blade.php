<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'ResumeBuilder') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 font-sans">
        
        <!-- Navigation -->
        <nav class="fixed w-full z-50 bg-white/80 dark:bg-zinc-950/80 backdrop-blur-md border-b border-zinc-100 dark:border-zinc-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <x-logo/>
                        <x-logo-text/>
                    </div>
                    <div>
                        @if (Route::has('login'))
                            <div class="flex items-center gap-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-sm font-medium hover:text-indigo-600 dark:hover:text-indigo-400">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="text-sm font-medium hover:text-indigo-600 dark:hover:text-indigo-400">Log in</a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Get Started</a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="relative pt-32 pb-20 sm:pt-40 sm:pb-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-zinc-900 dark:text-white mb-6">
                    Build a <span class="text-indigo-600 dark:text-indigo-500">Job-Winning Resume</span> <br class="hidden sm:block" /> in Minutes.
                </h1>
                <p class="mt-4 text-xl text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto mb-10">
                    Create professional, ATS-friendly resumes and cover letters that get you hired. No design skills required.
                </p>
                <div class="flex justify-center gap-4">
                    @auth
                        <a href="{{ route('resumes.create') }}" class="rounded-full bg-indigo-600 px-8 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all transform hover:-translate-y-1">
                            Create Your Resume
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-full bg-indigo-600 px-8 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all transform hover:-translate-y-1">
                            Start for Free
                        </a>
                    @endauth
                    <a href="#features" class="rounded-full bg-white dark:bg-zinc-800 px-8 py-3.5 text-base font-semibold text-zinc-900 dark:text-white shadow-sm ring-1 ring-inset ring-zinc-300 dark:ring-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-all">
                        Learn More
                    </a>
                </div>
                
                <!-- Preview Image -->
                <div class="mt-16 relative">
                    <div class="relative rounded-xl bg-gradient-to-br from-purple-100 to-indigo-100 dark:from-purple-900/20 dark:to-indigo-900/20 p-2 ring-1 ring-inset ring-purple-200 dark:ring-purple-800 lg:rounded-2xl lg:p-4 shadow-2xl">
                        <img 
                            src="{{ asset('images/resume-preview.png') }}" 
                            alt="Resume Builder Interface Preview" 
                            class="rounded-lg shadow-xl w-full h-auto"
                        />
                        <!-- Overlay gradient for depth -->
                        <div class="absolute inset-0 rounded-xl bg-gradient-to-t from-white/5 to-transparent pointer-events-none"></div>
                    </div>
                    
                    <!-- Floating badges -->
                    <div class="absolute -top-4 -left-4 bg-white dark:bg-zinc-800 rounded-lg shadow-lg px-4 py-2 border border-purple-200 dark:border-purple-800">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm font-semibold text-zinc-900 dark:text-white">ATS-Friendly</span>
                        </div>
                    </div>
                    
                    <div class="absolute -bottom-4 -right-4 bg-white dark:bg-zinc-800 rounded-lg shadow-lg px-4 py-2 border border-indigo-200 dark:border-indigo-800">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                            </svg>
                            <span class="text-sm font-semibold text-zinc-900 dark:text-white">AI-Powered</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Background Gradients -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 pointer-events-none overflow-hidden">
                <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-purple-500/10 blur-3xl"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-500/10 blur-3xl"></div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="py-24 sm:py-32 bg-zinc-50 dark:bg-zinc-900/50">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl lg:text-center">
                    <h2 class="text-base font-semibold leading-7 text-indigo-600">Faster Hiring</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">Everything you need to land your dream job</p>
                    <p class="mt-6 text-lg leading-8 text-zinc-600 dark:text-zinc-400">
                        Our AI-powered platform helps you build ATS-compliant resumes and tailored cover letters in minutes, not hours.
                    </p>
                </div>
                <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-4xl">
                    <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-10 lg:max-w-none lg:grid-cols-2 lg:gap-y-16">
                        <div class="relative pl-16">
                            <dt class="text-base font-semibold leading-7 text-zinc-900 dark:text-white">
                                <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                </div>
                                ATS-Optimized Templates
                            </dt>
                            <dd class="mt-2 text-base leading-7 text-zinc-600 dark:text-zinc-400">Ensure your resume gets past the Applicant Tracking Systems with our clean, standardized formats.</dd>
                        </div>
                        <div class="relative pl-16">
                            <dt class="text-base font-semibold leading-7 text-zinc-900 dark:text-white">
                                <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                </div>
                                Cover Letter Generator
                            </dt>
                            <dd class="mt-2 text-base leading-7 text-zinc-600 dark:text-zinc-400">Instantly generate tailored cover letters for specific job applications using our smart templates.</dd>
                        </div>
                        <div class="relative pl-16">
                            <dt class="text-base font-semibold leading-7 text-zinc-900 dark:text-white">
                                <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0015 0m-15 0a7.5 7.5 0 1115 0m-15 0H3m16.5 0H21m-1.5 0H12m-8.457 3.077l1.41-.513m14.095-5.13l1.41-.513M5.106 17.785l1.15-.964m11.49-9.642l1.149-.964M7.501 19.795l.75-1.3m7.5-12.99l.75-1.3m-6.063 16.658l.26-1.477m2.605-14.755l.26-1.477m0 17.726l-.26-1.477M10.698 4.614l-.26-1.477M16.5 19.794l-.75-1.299M7.5 4.205L12 12m6.894 5.785l-1.149-.964M6.256 7.178l-1.15-.964m15.352 8.864l-1.41-.513M4.954 9.435l-1.41-.514M12.002 12l-3.75 6.495" />
                                    </svg>
                                </div>
                                Real-time Preview
                            </dt>
                            <dd class="mt-2 text-base leading-7 text-zinc-600 dark:text-zinc-400">See changes instantly as you type. No more guessing how your resume will look.</dd>
                        </div>
                        <div class="relative pl-16">
                            <dt class="text-base font-semibold leading-7 text-zinc-900 dark:text-white">
                                <div class="absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                </div>
                                Easy PDF Export
                            </dt>
                            <dd class="mt-2 text-base leading-7 text-zinc-600 dark:text-zinc-400">Download your resume as a perfectly formatted PDF, ready to send to recruiters.</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div class="py-24 sm:py-32 bg-white dark:bg-zinc-950">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-xl text-center">
                    <h2 class="text-base font-semibold leading-7 text-indigo-600">Testimonials</h2>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-zinc-900 dark:text-white sm:text-4xl">
                        Loved by job seekers worldwide
                    </p>
                </div>
                <div class="mx-auto mt-16 flow-root max-w-2xl sm:mt-20 lg:mx-0 lg:max-w-none">
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <!-- Testimonial 1 -->
                        <div class="rounded-2xl bg-zinc-50 dark:bg-zinc-900 p-8 border border-zinc-200 dark:border-zinc-800 hover:shadow-lg transition-shadow">
                            <div class="flex gap-1 mb-4">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <blockquote class="text-zinc-700 dark:text-zinc-300 mb-4">
                                "This resume builder helped me land my dream job at a Fortune 500 company. The AI-powered suggestions made my resume stand out!"
                            </blockquote>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-indigo-600 flex items-center justify-center text-white font-semibold">
                                    SM
                                </div>
                                <div>
                                    <p class="font-semibold text-zinc-900 dark:text-white">Sarah Martinez</p>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">Software Engineer</p>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 2 -->
                        <div class="rounded-2xl bg-zinc-50 dark:bg-zinc-900 p-8 border border-zinc-200 dark:border-zinc-800 hover:shadow-lg transition-shadow">
                            <div class="flex gap-1 mb-4">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <blockquote class="text-zinc-700 dark:text-zinc-300 mb-4">
                                "I created a professional resume in under 10 minutes. The templates are clean and the PDF export is perfect. Highly recommend!"
                            </blockquote>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-purple-600 flex items-center justify-center text-white font-semibold">
                                    JC
                                </div>
                                <div>
                                    <p class="font-semibold text-zinc-900 dark:text-white">James Chen</p>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">Product Manager</p>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="rounded-2xl bg-zinc-50 dark:bg-zinc-900 p-8 border border-zinc-200 dark:border-zinc-800 hover:shadow-lg transition-shadow">
                            <div class="flex gap-1 mb-4">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <blockquote class="text-zinc-700 dark:text-zinc-300 mb-4">
                                "The cover letter generator is a game-changer. It helped me customize my applications and I got 3x more interview callbacks!"
                            </blockquote>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-pink-600 flex items-center justify-center text-white font-semibold">
                                    EP
                                </div>
                                <div>
                                    <p class="font-semibold text-zinc-900 dark:text-white">Emily Parker</p>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">Marketing Specialist</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-br from-purple-600 to-indigo-700 py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Ready to build your winning resume?
                    </h2>
                    <p class="mx-auto mt-6 max-w-xl text-lg leading-8 text-purple-100">
                        Join thousands of job seekers who have successfully landed their dream jobs with our platform.
                    </p>
                    <div class="mt-10 flex items-center justify-center gap-x-6">
                        @auth
                            <a href="{{ route('resumes.create') }}" class="rounded-full bg-white px-8 py-3.5 text-base font-semibold text-purple-600 shadow-sm hover:bg-purple-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white transition-all transform hover:-translate-y-1">
                                Create Your Resume
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="rounded-full bg-white px-8 py-3.5 text-base font-semibold text-purple-600 shadow-sm hover:bg-purple-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white transition-all transform hover:-translate-y-1">
                                Get Started Free
                            </a>
                            <a href="{{ route('login') }}" class="text-base font-semibold leading-7 text-white hover:text-purple-100 transition-colors">
                                Sign in <span aria-hidden="true">→</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-zinc-900 dark:bg-black" aria-labelledby="footer-heading">
            <h2 id="footer-heading" class="sr-only">Footer</h2>
            <div class="mx-auto max-w-7xl px-6 pb-8 pt-16 sm:pt-24 lg:px-8 lg:pt-32">
                <div class="xl:grid xl:grid-cols-3 xl:gap-8">
                    <div class="space-y-8">
                        <div class="flex items-center gap-2">
                            <x-logo/>
                            <x-logo-text/>
                        </div>
                        <p class="text-sm leading-6 text-zinc-400">
                            Build professional, ATS-friendly resumes and cover letters that get you hired. Powered by AI.
                        </p>
                        <div class="flex space-x-6">
                            <a href="#" class="text-zinc-400 hover:text-zinc-300 transition-colors">
                                <span class="sr-only">Twitter</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/>
                                </svg>
                            </a>
                            <a href="#" class="text-zinc-400 hover:text-zinc-300 transition-colors">
                                <span class="sr-only">GitHub</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                            <a href="#" class="text-zinc-400 hover:text-zinc-300 transition-colors">
                                <span class="sr-only">LinkedIn</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="mt-16 grid grid-cols-2 gap-8 xl:col-span-2 xl:mt-0">
                        <div class="md:grid md:grid-cols-2 md:gap-8">
                            <div>
                                <h3 class="text-sm font-semibold leading-6 text-white">Product</h3>
                                <ul role="list" class="mt-6 space-y-4">
                                    <li>
                                        <a href="{{ route('resumes.index') }}" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Resume Builder</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('cover-letters.index') }}" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Cover Letters</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('short-urls.index') }}" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">URL Shortener</a>
                                    </li>
                                    <li>
                                        <a href="#features" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Features</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="mt-10 md:mt-0">
                                <h3 class="text-sm font-semibold leading-6 text-white">Support</h3>
                                <ul role="list" class="mt-6 space-y-4">
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Help Center</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Documentation</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Contact Us</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">FAQ</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="md:grid md:grid-cols-2 md:gap-8">
                            <div>
                                <h3 class="text-sm font-semibold leading-6 text-white">Company</h3>
                                <ul role="list" class="mt-6 space-y-4">
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">About</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Blog</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Careers</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Press</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="mt-10 md:mt-0">
                                <h3 class="text-sm font-semibold leading-6 text-white">Legal</h3>
                                <ul role="list" class="mt-6 space-y-4">
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Privacy</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Terms</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Cookie Policy</a>
                                    </li>
                                    <li>
                                        <a href="#" class="text-sm leading-6 text-zinc-400 hover:text-white transition-colors">Licenses</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-16 border-t border-zinc-800 pt-8 sm:mt-20 lg:mt-24">
                    <p class="text-xs leading-5 text-zinc-400 text-center">
                        &copy; {{ date('Y') }} Reach. All rights reserved. Built with ❤️ for job seekers.
                    </p>
                </div>
            </div>
        </footer>

    </body>
</html>
