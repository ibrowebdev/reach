<div class="h-full flex flex-col">
    <!-- Header -->
    <div class="bg-white dark:bg-zinc-900 border-b border-gray-200 dark:border-zinc-800 px-8 py-4 flex justify-between items-center sticky top-0 z-20">
        <div>
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $coverLetter ? 'Edit' : 'Create' }} Cover Letter</h1>
            <p class="text-sm text-gray-500">{{ $company_name ? $company_name . ' - ' . $position : 'New Application' }}</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('cover-letters.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">Cancel</a>
            <button wire:click="save" class="px-4 py-2 border border-gray-300 dark:border-zinc-700 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                Save Draft
            </button>
            <button wire:click="saveAndPublish" class="px-4 py-2 bg-purple-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 shadow-sm">
                Save & Finish
            </button>
        </div>
    </div>

    <div class="flex-grow flex overflow-hidden">
        <!-- Sidebar Settings -->
        <nav class="w-80 bg-gray-50 dark:bg-zinc-900 border-r border-gray-200 dark:border-zinc-800 overflow-y-auto p-6 hidden md:block">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Job Details</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Internal Title</label>
                    <input type="text" wire:model="title" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-zinc-800 dark:border-zinc-700 text-sm" placeholder="e.g. Google Application">
                    @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Company Name</label>
                    <input type="text" wire:model="company_name" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-zinc-800 dark:border-zinc-700 text-sm">
                    @error('company_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Job Position</label>
                    <input type="text" wire:model="position" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-zinc-800 dark:border-zinc-700 text-sm">
                    @error('position') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hiring Manager</label>
                    <input type="text" wire:model="hiring_manager" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-zinc-800 dark:border-zinc-700 text-sm" placeholder="Optional">
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-zinc-700 my-6 pt-6">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">AI Assistant</h3>
                <p class="text-xs text-gray-500 mb-4">Generate a base tailored cover letter based on job details.</p>
                
                <!-- Credit Badge -->
                <div class="flex items-center justify-center gap-1.5 px-3 py-1.5 mb-3 bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 border border-purple-200 dark:border-purple-700 rounded-full w-fit mx-auto">
                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-sm font-semibold text-purple-700 dark:text-purple-300">
                        {{ auth()->user()->credits_display }} {{ auth()->user()->is_premium ? '' : 'credits remaining' }}
                    </span>
                </div>
                
                <button wire:click="generateWithAI" class="w-full flex justify-center items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:from-purple-700 hover:to-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150" wire:loading.attr="disabled">
                    <svg wire:loading.remove wire:target="generateWithAI" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <svg wire:loading wire:target="generateWithAI" class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span wire:loading.remove wire:target="generateWithAI">Generate with AI</span>
                    <span wire:loading wire:target="generateWithAI">Writing...</span>
                </button>
            </div>
            
            <div class="border-t border-gray-200 dark:border-zinc-700 my-6 pt-6">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Design</h3>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Template</label>
                <select wire:model="template" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-zinc-800 dark:border-zinc-700 text-sm">
                    <option value="professional">Professional</option>
                    <option value="modern">Modern</option>
                    <option value="simple">Simple</option>
                </select>
            </div>
            
            <div class="border-t border-gray-200 dark:border-zinc-700 my-6 pt-6">
                 <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Link Resume</h3>
                 <select wire:model="resume_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-zinc-800 dark:border-zinc-700 text-sm">
                     <option value="">Select a resume...</option>
                     @foreach($resumes as $resume)
                        <option value="{{ $resume->id }}">{{ $resume->title }}</option>
                     @endforeach
                 </select>
            </div>
        </nav>

        <!-- Main Editor Area -->
        <main class="flex-grow bg-white dark:bg-zinc-800 overflow-y-auto">
            <div class="max-w-4xl mx-auto p-8 h-full flex flex-col">
                <div class="bg-white dark:bg-zinc-900 shadow-lg rounded-xl border border-gray-200 dark:border-zinc-700 flex-grow flex flex-col p-8 md:p-12">
                    <!-- Letter Header (Visual Preview) -->
                    <div class="border-b border-gray-200 pb-6 mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h2>
                        <div class="text-sm text-gray-500 mt-1 flex space-x-4">
                            <span>{{ auth()->user()->email }}</span>
                            <!-- Assuming phone/location come from linked resume or user profile later -->
                        </div>
                    </div>

                    <!-- Editor -->
                    <div class="flex-grow">
                        <textarea wire:model="content" class="w-full h-full p-4 border-0 focus:ring-0 text-gray-800 dark:text-gray-200 leading-relaxed resize-none bg-transparent" placeholder="Start typing your cover letter here or use the generator on the left..."></textarea>
                        @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
