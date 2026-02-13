<div>
    <div class="mb-8">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Hello, {{ auth()->user()->name }}</h1>
        <p class="text-gray-500 mt-2">Welcome back to your career command center.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        <!-- Resume Stats -->
        <div class="bg-white dark:bg-zinc-900 overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 rounded-xl border border-gray-100 dark:border-zinc-800 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-50 text-indigo-600 dark:bg-indigo-900/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div class="ml-5">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Resumes</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $resumeCount }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('resumes.create') }}" class="text-sm text-indigo-600 font-medium hover:text-indigo-800 flex items-center">
                    Create New <span aria-hidden="true" class="ml-1">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Cover Letter Stats -->
        <div class="bg-white dark:bg-zinc-900 overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 rounded-xl border border-gray-100 dark:border-zinc-800 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-50 text-purple-600 dark:bg-purple-900/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="ml-5">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cover Letters</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $coverLetterCount }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('cover-letters.create') }}" class="text-sm text-purple-600 font-medium hover:text-purple-800 flex items-center">
                    Write New <span aria-hidden="true" class="ml-1">&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Url Shortener stats -->
         <div class="bg-white dark:bg-zinc-900 overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 rounded-xl border border-gray-100 dark:border-zinc-800 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-50 text-purple-600 dark:bg-purple-900/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="ml-5">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Url Shortener</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $urlShortenerCount }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('short-urls.create') }}" class="text-sm text-purple-600 font-medium hover:text-purple-800 flex items-center">
                    Shorten Url <span aria-hidden="true" class="ml-1">&rarr;</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Resumes -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow-sm border border-gray-100 dark:border-zinc-800 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Recent Resumes</h2>
                <a href="{{ route('resumes.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            
            @if($recentResumes->isEmpty())
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4 text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <p class="text-gray-500">No resumes created yet.</p>
                    <div class="mt-4">
                        <a href="{{ route('resumes.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                            Create Resume
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($recentResumes as $resume)
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-zinc-800/50 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 transition-colors cursor-pointer" onclick="window.location='{{ route('resumes.edit', $resume) }}'">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 font-bold">
                                        {{ substr($resume->title, 0, 1) }}
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $resume->title }}</p>
                                    <p class="text-xs text-gray-500">Updated {{ $resume->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $resume->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $resume->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Cover Letters -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow-sm border border-gray-100 dark:border-zinc-800 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Recent Cover Letters</h2>
                <a href="{{ route('cover-letters.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
            </div>
            
            @if($recentCoverLetters->isEmpty())
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-4 text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <p class="text-gray-500">No cover letters created yet.</p>
                    <div class="mt-4">
                        <a href="{{ route('cover-letters.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
                            Write Cover Letter
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($recentCoverLetters as $cl)
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-zinc-800/50 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-800 transition-colors cursor-pointer" onclick="window.location='{{ route('cover-letters.edit', $cl) }}'">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 font-bold">
                                        {{ substr($cl->company_name, 0, 1) }}
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $cl->company_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $cl->position }}</p>
                                </div>
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $cl->updated_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
