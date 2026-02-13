<div class="max-w-7xl mx-auto p-6" x-data="{ 
                                    copied: false, 
                                        
                                    }">
    <!-- Header -->
    <div class="mb-8">
        <flux:heading size="xl" class="text-gray-900 dark:text-white">LinkedIn Post Generator</flux:heading>
        <flux:subheading class="mt-2">Create engaging LinkedIn posts with AI assistance</flux:subheading>
    </div>

    @if (session()->has('message'))
        <div
            class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 dark:bg-green-900/20 dark:border-green-800 dark:text-green-400">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('message') }}
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Generator Form -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow-lg border border-gray-200 dark:border-zinc-800 p-8">
            <flux:heading size="lg" class="mb-6">Generate Post</flux:heading>

            <form wire:submit="generate" class="space-y-5">
                <!-- Topic -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        What do you want to post about? <span class="text-red-500">*</span>
                    </label>
                    <textarea wire:model="topic" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-zinc-800 dark:text-white resize-none"
                        placeholder="E.g., Share my experience transitioning from marketing to product management..." required></textarea>
                    <p class="text-xs text-gray-500 mt-1">Describe your topic in detail (10-500 characters)</p>
                    @error('topic')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tone (Optional)
                    </label>
                    <select wire:model="tone"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-zinc-800 dark:text-white">
                        @foreach ($toneOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('tone')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Audience -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Target Audience (Optional)
                    </label>
                    <select wire:model="audience"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-zinc-800 dark:text-white">
                        @foreach ($audienceOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('audience')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Credit Badge -->
                <div class="flex items-center justify-center gap-1.5 px-3 py-1.5 mb-4 bg-gradient-to-r from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 border border-purple-200 dark:border-purple-700 rounded-full w-fit mx-auto">
                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-sm font-semibold text-purple-700 dark:text-purple-300">
                        {{ auth()->user()->credits_display }} {{ auth()->user()->is_premium ? '' : 'AI credits' }}
                    </span>
                </div>

                <!-- Generate Button -->
                <flux:button type="submit" variant="primary"
                    class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700"
                    wire:loading.attr="disabled">
                    <svg wire:loading.remove wire:target="generate" class="w-5 h-5 mr-2 inline" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <svg wire:loading wire:target="generate" class="animate-spin w-5 h-5 mr-2 inline" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span wire:loading.remove wire:target="generate">Generate Post</span>
                    <span wire:loading wire:target="generate">Generating...</span>
                </flux:button>
            </form>
        </div>

        <!-- Result Display -->
        <div
            class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 rounded-xl shadow-lg border border-purple-200 dark:border-purple-800 p-8">
            @if ($showResult && $generated_content)
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <flux:heading size="lg" class="text-gray-900 dark:text-white">Your LinkedIn Post
                        </flux:heading>
                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            {{ str_word_count($generated_content) }} words
                        </div>
                    </div>

                    <!-- Generated Content -->
                    <div
                        class="bg-white dark:bg-zinc-800 rounded-lg p-6 border border-purple-200 dark:border-purple-700 min-h-[300px]">
                        <div class="prose dark:prose-invert max-w-none">
                            <div id="linkedin-post-content"
                                class="text-gray-800 dark:text-gray-200 leading-relaxed whitespace-pre-wrap">{{ trim($generated_content) }}</div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3" wire:ignore>
                        <button type="button" id="copy-btn"
                            @click="
                                    window.navigator.clipboard.writeText('Hello');
                                    copied = true;
                                    setTimeout(() => copied = false, 2000);
                                "
                            class="copy-linkedin-btn flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition-colors flex items-center justify-center gap-2">
                            <svg class="copy-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span x-show="!copied">Copy to Clipboard</span>
                            <span x-show="copied" class="text-green-200">Copied!</span>
                        </button>
                    </div>

                    <!-- Save Form -->
                    <div
                        class="bg-white dark:bg-zinc-800 rounded-lg p-4 border border-purple-200 dark:border-purple-700">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Save this post (Optional)
                        </label>
                        <div class="flex gap-2">
                            <input type="text" wire:model="title" placeholder="Give it a title..."
                                class="flex-1 px-3 py-2 border border-gray-300 dark:border-zinc-700 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-zinc-900 dark:text-white text-sm" />
                            <button wire:click="save"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium transition-colors">
                                Save
                            </button>
                        </div>
                    </div>

                    <!-- New Post Button -->
                    <flux:button wire:click="resetForm" variant="ghost" color="purple" class="w-full">
                        Create Another Post
                    </flux:button>
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-full text-center py-12">
                    <div
                        class="w-20 h-20 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-purple-600 dark:text-purple-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                    </div>
                    <flux:heading size="lg" class="text-gray-900 dark:text-white mb-2">Ready to Generate
                    </flux:heading>
                    <p class="text-gray-600 dark:text-gray-400">Fill in the form and click "Generate Post" to create
                        your LinkedIn content</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Tips -->
    <div
        class="mt-8 bg-indigo-50 dark:bg-indigo-900/20 rounded-xl p-6 border border-indigo-200 dark:border-indigo-800">
        <h3 class="text-lg font-semibold text-indigo-900 dark:text-indigo-300 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Tips for Great LinkedIn Posts
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-indigo-800 dark:text-indigo-300">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <span>Be specific about your topic for better results</span>
            </div>
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <span>Choose the right tone for your audience</span>
            </div>
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <span>Review and personalize before posting</span>
            </div>
        </div>
    </div>
</div>

