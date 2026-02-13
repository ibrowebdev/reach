<div class="h-full flex flex-col">
    <!-- Header -->
    <div class="bg-white dark:bg-zinc-900 border-b border-gray-200 dark:border-zinc-800 px-8 py-4 flex justify-between items-center sticky top-0 z-20">
        <div>
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $resume ? 'Edit' : 'Create' }} Resume</h1>
            <p class="text-sm text-gray-500">{{ $title ?: 'Untitled Resume' }}</p>
        </div>
        <div class="flex items-center space-x-3">
            @if($resume)
                <a href="{{ route('resumes.download', $resume) }}" target="_blank" class="px-4 py-2 border border-gray-300 dark:border-zinc-700 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    Download
                </a>
            @endif
            <a href="{{ route('resumes.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">Cancel</a>
            <button wire:click="save" class="px-4 py-2 border border-gray-300 dark:border-zinc-700 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Save Draft
            </button>
            <button wire:click="saveAndPublish" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-sm">
                Save & Finish
            </button>
        </div>
    </div>

    <div class="flex-grow flex overflow-hidden">
        <!-- Sidebar Navigation -->
        <nav class="w-64 bg-gray-50 dark:bg-zinc-900 border-r border-gray-200 dark:border-zinc-800 overflow-y-auto hidden md:block">
            <div class="p-4 space-y-1">
                <button wire:click="goToStep(1)" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ $currentStep === 1 ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-zinc-800' }}">
                    <span class="mr-3 {{ $currentStep === 1 ? 'text-indigo-500' : 'text-gray-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </span>
                    Personal Info
                </button>
                <button wire:click="goToStep(2)" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ $currentStep === 2 ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-zinc-800' }}">
                    <span class="mr-3 {{ $currentStep === 2 ? 'text-indigo-500' : 'text-gray-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </span>
                    Work Experience
                </button>
                <button wire:click="goToStep(3)" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ $currentStep === 3 ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-zinc-800' }}">
                    <span class="mr-3 {{ $currentStep === 3 ? 'text-indigo-500' : 'text-gray-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v5"></path></svg>
                    </span>
                    Education
                </button>
                <button wire:click="goToStep(4)" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ $currentStep === 4 ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-zinc-800' }}">
                    <span class="mr-3 {{ $currentStep === 4 ? 'text-indigo-500' : 'text-gray-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </span>
                    Skills
                </button>
                <button wire:click="goToStep(5)" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ $currentStep === 5 ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-zinc-800' }}">
                    <span class="mr-3 {{ $currentStep === 5 ? 'text-indigo-500' : 'text-gray-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </span>
                    Certifications
                </button>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="flex-grow bg-white dark:bg-zinc-800 p-8 overflow-y-auto">
            <div class="max-w-3xl mx-auto">
                
                <!-- Step 1: Personal Info -->
                <div x-show="$wire.currentStep === 1">
                    <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Personal Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Resume Title</label>
                            <input type="text" wire:model="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700" placeholder="e.g. Senior Backend Engineer">
                            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Design Template</label>
                            <select wire:model="template" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700">
                                <option value="modern">Modern</option>
                                <option value="classic">Classic</option>
                                <option value="minimal">Minimal</option>
                                <option value="creative">Creative</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Full Name</label>
                            <input type="text" wire:model="full_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700">
                            @error('full_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                            <input type="email" wire:model="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700">
                            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                            <input type="text" wire:model="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Location</label>
                            <input type="text" wire:model="location" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700" placeholder="City, Country">
                        </div>

                        <div class="col-span-2">
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Professional Summary</label>
                                <div class="flex items-center gap-2">
                                    <!-- Credit Badge -->
                                    <div class="flex items-center gap-1.5 px-2.5 py-1 bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 border border-purple-200 dark:border-purple-700 rounded-full">
                                        <svg class="w-3.5 h-3.5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        <span class="text-xs font-semibold text-purple-700 dark:text-purple-300">
                                            {{ auth()->user()->credits_display }} {{ auth()->user()->is_premium ? '' : 'credits' }}
                                        </span>
                                    </div>
                                    
                                    <button wire:click="generateSummary" type="button" class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded hover:bg-purple-200 flex items-center transition-colors" wire:loading.attr="disabled">
                                        <svg wire:loading.remove wire:target="generateSummary" class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        <svg wire:loading wire:target="generateSummary" class="animate-spin w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        <span wire:loading wire:target="generateSummary">Generating...</span>
                                        <span wire:loading.remove wire:target="generateSummary">Generate with AI</span>
                                    </button>
                                </div>
                            </div>
                            <textarea wire:model="professional_summary" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700" placeholder="Briefly describe your experience and career goals..."></textarea>
                            @error('professional_summary') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        
                        <h3 class="col-span-2 text-lg font-medium text-gray-900 dark:text-white mt-4 border-b border-gray-200 dark:border-zinc-700 pb-2">Social Links</h3>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">LinkedIn URL</label>
                            <input type="text" wire:model="linkedin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">GitHub URL</label>
                            <input type="text" wire:model="github" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Personal Website</label>
                            <input type="text" wire:model="website" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-900 dark:border-zinc-700">
                        </div>
                    </div>
                </div>

                <!-- Step 2: Work Experience -->
                <div x-show="$wire.currentStep === 2">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Work Experience</h2>
                        <button wire:click="$set('showWorkExperienceForm', true)" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 font-medium">
                            + Add Experience
                        </button>
                    </div>

                    @if($showWorkExperienceForm)
                        <div class="bg-gray-50 dark:bg-zinc-900 p-6 rounded-xl border border-gray-200 dark:border-zinc-700 mb-6 animate-fade-in-down">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium">Job Title</label>
                                    <input type="text" wire:model="newWorkExperience.job_title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Company</label>
                                    <input type="text" wire:model="newWorkExperience.company" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Location</label>
                                    <input type="text" wire:model="newWorkExperience.location" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Start Date</label>
                                    <input type="date" wire:model="newWorkExperience.start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                    @error('newWorkExperience.start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <div class="flex justify-between">
                                        <label class="block text-sm font-medium">End Date</label>
                                        <label class="flex items-center space-x-2 text-xs text-gray-500">
                                            <input type="checkbox" wire:model.live="newWorkExperience.is_current" class="rounded text-indigo-600">
                                            <span>Current Role</span>
                                        </label>
                                    </div>
                                    <input type="date" wire:model="newWorkExperience.end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800 disabled:opacity-50" :disabled="$wire.newWorkExperience.is_current">
                                    @error('newWorkExperience.end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium mb-2">Key Achievements</label>
                                    <div class="space-y-2">
                                        @foreach($newWorkExperience['achievements'] as $i => $achievement)
                                            <div class="flex gap-2">
                                                <input type="text" wire:model="newWorkExperience.achievements.{{ $i }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800" placeholder="e.g. Increased sales by 20%">
                                                <button wire:click="removeAchievementFromNewWork({{ $i }})" class="text-red-500 hover:text-red-700">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </div>
                                        @endforeach
                                        <button wire:click="addAchievementToNewWork" class="text-sm text-indigo-600 font-medium hover:text-indigo-800 flex items-center mt-2">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                            Add Achievement
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button wire:click="$set('showWorkExperienceForm', false)" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                                <button wire:click="addWorkExperience" class="px-4 py-2 bg-indigo-600 rounded-lg text-sm font-medium text-white hover:bg-indigo-700">Save</button>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-4">
                        @foreach($workExperiences as $index => $work)
                            <div class="p-4 border border-gray-200 dark:border-zinc-700 rounded-lg flex justify-between items-start group hover:border-indigo-200 dark:hover:border-indigo-900 hover:shadow-sm transition-all">
                                <div>
                                    <h3 class="font-bold text-gray-900 dark:text-white">{{ $work['job_title'] }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $work['company'] }} • {{ $work['location'] }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ \Carbon\Carbon::parse($work['start_date'])->format('M Y') }} - 
                                        {{ $work['is_current'] ? 'Present' : \Carbon\Carbon::parse($work['end_date'])->format('M Y') }}
                                    </p>
                                </div>
                                <button wire:click="removeWorkExperience({{ $index }})" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Step 3: Education -->
                <div x-show="$wire.currentStep === 3">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Education</h2>
                        <button wire:click="$set('showEducationForm', true)" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 font-medium">
                            + Add Education
                        </button>
                    </div>

                    @if($showEducationForm)
                        <div class="bg-gray-50 dark:bg-zinc-900 p-6 rounded-xl border border-gray-200 dark:border-zinc-700 mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium">Institution</label>
                                    <input type="text" wire:model="newEducation.institution" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                    @error('newEducation.institution') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Degree</label>
                                    <input type="text" wire:model="newEducation.degree" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                    @error('newEducation.degree') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Field of Study</label>
                                    <input type="text" wire:model="newEducation.field_of_study" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                    @error('newEducation.field_of_study') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Start Date</label>
                                    <input type="date" wire:model="newEducation.start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                    @error('newEducation.start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">End Date</label>
                                    <input type="date" wire:model="newEducation.end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                    @error('newEducation.end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button wire:click="$set('showEducationForm', false)" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                                <button wire:click="addEducation" class="px-4 py-2 bg-indigo-600 rounded-lg text-sm font-medium text-white hover:bg-indigo-700">Save</button>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-4">
                        @foreach($educations as $index => $edu)
                            <div class="p-4 border border-gray-200 dark:border-zinc-700 rounded-lg flex justify-between items-start group hover:border-indigo-200 transition-all">
                                <div>
                                    <h3 class="font-bold text-gray-900 dark:text-white">{{ $edu['institution'] }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $edu['degree'] }} in {{ $edu['field_of_study'] }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $edu['start_date'] }} - {{ $edu['end_date'] }}
                                    </p>
                                </div>
                                <button wire:click="removeEducation({{ $index }})" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Step 4: Skills -->
                <div x-show="$wire.currentStep === 4">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Skills</h2>
                        <button wire:click="$set('showSkillForm', true)" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 font-medium">
                            + Add Skill
                        </button>
                    </div>

                    @if($showSkillForm)
                        <div class="bg-gray-50 dark:bg-zinc-900 p-6 rounded-xl border border-gray-200 dark:border-zinc-700 mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium">Skill Name</label>
                                    <input type="text" wire:model="newSkill.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800" placeholder="e.g. LARAVEL, REACT">
                                    @error('newSkill.name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Proficiency</label>
                                    <select wire:model="newSkill.proficiency" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                        <option value="Beginner">Beginner</option>
                                        <option value="Intermediate">Intermediate</option>
                                        <option value="Advanced">Advanced</option>
                                        <option value="Expert">Expert</option>
                                    </select>
                                    @error('newSkill.proficiency') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button wire:click="$set('showSkillForm', false)" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                                <button wire:click="addSkill" class="px-4 py-2 bg-indigo-600 rounded-lg text-sm font-medium text-white hover:bg-indigo-700">Add</button>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-2">
                        @foreach($skills as $index => $skill)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-50 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200">
                                {{ $skill['name'] }}
                                <button wire:click="removeSkill({{ $index }})" class="ml-2 text-indigo-400 hover:text-indigo-600">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                            </span>
                        @endforeach
                    </div>
                </div>
                <!-- Step 5: Certifications -->
                <div x-show="$wire.currentStep === 5">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Certifications</h2>
                        <button wire:click="$set('showCertificationForm', true)" class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 font-medium">
                            + Add Certification
                        </button>
                    </div>

                    @if($showCertificationForm)
                        <div class="bg-gray-50 dark:bg-zinc-900 p-6 rounded-xl border border-gray-200 dark:border-zinc-700 mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="col-span-2">
                                    <label class="block text-sm font-medium">Certification Name</label>
                                    <input type="text" wire:model="newCertification.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800" placeholder="e.g. AWS Certified Solutions Architect">
                                    @error('newCertification.name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Issuing Organization</label>
                                    <input type="text" wire:model="newCertification.issuing_organization" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800" placeholder="e.g. Amazon Web Services">
                                    @error('newCertification.issuing_organization') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Issue Date</label>
                                    <input type="date" wire:model="newCertification.issue_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-zinc-800">
                                    @error('newCertification.issue_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button wire:click="$set('showCertificationForm', false)" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                                <button wire:click="addCertification" class="px-4 py-2 bg-indigo-600 rounded-lg text-sm font-medium text-white hover:bg-indigo-700">Save</button>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-4">
                        @foreach($certifications as $index => $cert)
                            <div class="p-4 border border-gray-200 dark:border-zinc-700 rounded-lg flex justify-between items-start group hover:border-indigo-200 transition-all">
                                <div>
                                    <h3 class="font-bold text-gray-900 dark:text-white">{{ $cert['name'] }}</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $cert['issuing_organization'] }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Issued: {{ $cert['issue_date'] }}</p>
                                </div>
                                <button wire:click="removeCertification({{ $index }})" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                

                <!-- Footer Navigation -->
                <div class="mt-10 pt-6 border-t border-gray-200 dark:border-zinc-700 flex justify-between">
                    @if($currentStep > 1)
                        <button wire:click="previousStep" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Back
                        </button>
                    @else
                        <div></div>
                    @endif
                    
                    @if($currentStep < 5)
                        <button wire:click="nextStep" class="px-4 py-2 bg-indigo-600 rounded-lg text-sm font-medium text-white hover:bg-indigo-700">
                            Next Step
                        </button>
                    @endif
                </div>

            </div>
        </main>
    </div>
</div>
