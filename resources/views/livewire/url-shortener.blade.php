<div class="max-w-4xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-8">
        <flux:heading size="xl" class="text-gray-900 dark:text-white">URL Shortener</flux:heading>
        <flux:subheading class="mt-2">Create short, memorable links for your long URLs</flux:subheading>
    </div>

    @if (session()->has('message'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 dark:bg-green-900/20 dark:border-green-800 dark:text-green-400">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ session('message') }}
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Shortener Form -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow-lg border border-gray-200 dark:border-zinc-800 p-8">
            <flux:heading size="lg" class="mb-6">Shorten a URL</flux:heading>

            <form wire:submit="shorten" class="space-y-5">
                <!-- Original URL -->
                <div>
                    <flux:input
                        wire:model="original_url"
                        label="Long URL"
                        type="url"
                        placeholder="https://example.com/very/long/url/here"
                        required
                    />
                    @error('original_url') 
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Title (Optional) -->
                <div>
                    <flux:input
                        wire:model="title"
                        label="Title (Optional)"
                        type="text"
                        placeholder="My Important Link"
                    />
                    @error('title') 
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Custom Slug (Optional) -->
                <div>
                    <flux:input
                        wire:model="custom_slug"
                        label="Custom Slug (Optional, min 5 chars)"
                        type="text"
                        placeholder="mylink"
                    />
                    <p class="text-xs text-gray-500 mt-1">Leave empty for auto-generated slug</p>
                    @error('custom_slug') 
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Submit Button -->
                <flux:button 
                    type="submit" 
                    variant="primary" 
                    class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700"
                >
                    Shorten URL
                </flux:button>
            </form>
        </div>

        <!-- Result Display -->
        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 rounded-xl shadow-lg border border-purple-200 dark:border-purple-800 p-8">
            @if($showResult)
                <div class="space-y-6">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-600 rounded-full mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <flux:heading size="lg" class="text-gray-900 dark:text-white">Success!</flux:heading>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">Your short URL is ready</p>
                    </div>

                    <!-- Short URL Display -->
                    <div class="bg-white dark:bg-zinc-800 rounded-lg p-4 border border-purple-200 dark:border-purple-700">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Your Short URL</label>
                        <div class="flex items-center gap-2">
                            <input 
                                type="text" 
                                value="{{ $short_url }}" 
                                readonly 
                                class="flex-1 px-3 py-2 bg-gray-50 dark:bg-zinc-900 border border-gray-300 dark:border-zinc-700 rounded-md text-sm font-mono"
                                id="short-url-input"
                            />
                            <button 
                                type="button"
                                onclick="navigator.clipboard.writeText('{{ $short_url }}'); this.innerHTML = 'Copied!'; setTimeout(() => this.innerHTML = 'Copy', 2000)"
                                class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 text-sm font-medium transition-colors"
                            >
                                Copy
                            </button>
                        </div>
                    </div>

                    <!-- Slug Info -->
                    <div class="bg-white dark:bg-zinc-800 rounded-lg p-4 border border-purple-200 dark:border-purple-700">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Slug:</span>
                            <span class="font-mono font-semibold text-purple-600 dark:text-purple-400">{{ $generated_slug }}</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <flux:button 
                            wire:click="resetForm" 
                            variant="ghost"
                            class="flex-1"
                        >
                            Create Another
                        </flux:button>
                        <a 
                            href="{{ route('short-urls.index') }}" 
                            wire:navigate
                            class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition-colors"
                        >
                            View All URLs
                        </a>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-full text-center py-12">
                    <div class="w-20 h-20 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                        </svg>
                    </div>
                    <flux:heading size="lg" class="text-gray-900 dark:text-white mb-2">Ready to Shorten</flux:heading>
                    <p class="text-gray-600 dark:text-gray-400">Enter your long URL and click "Shorten URL" to get started</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow border border-gray-200 dark:border-zinc-800 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total URLs</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ auth()->user()->shortUrls()->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow border border-gray-200 dark:border-zinc-800 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Clicks</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ auth()->user()->shortUrls()->sum('clicks') }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow border border-gray-200 dark:border-zinc-800 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Avg. Clicks</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                        {{ auth()->user()->shortUrls()->count() > 0 ? round(auth()->user()->shortUrls()->sum('clicks') / auth()->user()->shortUrls()->count(), 1) : 0 }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>
