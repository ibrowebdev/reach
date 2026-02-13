<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <flux:heading size="xl" class="text-gray-900 dark:text-white">My Short URLs</flux:heading>
            <flux:subheading class="mt-2">Manage and track your shortened links</flux:subheading>
        </div>
        <a href="{{ route('short-urls.create') }}" wire:navigate>
            <flux:button variant="primary" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Short URL
            </flux:button>
        </a>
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

    <!-- Search -->
    <div class="mb-6">
        <flux:input
            wire:model.live.debounce.300ms="search"
            type="text"
            placeholder="Search by title, URL, or slug..."
            icon="magnifying-glass"
        />
    </div>

    <!-- URLs List -->
    @if($shortUrls->count() > 0)
        <div class="space-y-4">
            @foreach($shortUrls as $shortUrl)
                <div class="bg-white dark:bg-zinc-900 rounded-xl shadow border border-gray-200 dark:border-zinc-800 p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <!-- Title or URL -->
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white truncate">
                                    {{ $shortUrl->title ?: 'Untitled Link' }}
                                </h3>
                                @if($shortUrl->clicks > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                                        {{ $shortUrl->clicks }} {{ Str::plural('click', $shortUrl->clicks) }}
                                    </span>
                                @endif
                            </div>

                            <!-- Original URL -->
                            <p class="text-sm text-gray-600 dark:text-gray-400 truncate mb-3">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                </svg>
                                {{ $shortUrl->original_url }}
                            </p>

                            <!-- Short URL -->
                            <div class="flex items-center gap-2 bg-purple-50 dark:bg-purple-900/20 rounded-lg p-3 border border-purple-200 dark:border-purple-800">
                                <input 
                                    type="text" 
                                    value="{{ $shortUrl->short_url }}" 
                                    readonly 
                                    class="flex-1 bg-transparent border-0 text-sm font-mono text-purple-700 dark:text-purple-400 focus:ring-0 p-0"
                                />
                                <button 
                                    type="button"
                                    onclick="navigator.clipboard.writeText('{{ $shortUrl->short_url }}'); this.innerHTML = 'Copied!'; setTimeout(() => this.innerHTML = 'Copy', 2000)"
                                    class="px-3 py-1 bg-purple-600 text-white rounded text-xs font-medium hover:bg-purple-700 transition-colors"
                                >
                                    Copy
                                </button>
                                <a 
                                    href="{{ $shortUrl->short_url }}" 
                                    target="_blank"
                                    class="px-3 py-1 bg-gray-600 text-white rounded text-xs font-medium hover:bg-gray-700 transition-colors"
                                >
                                    Visit
                                </a>
                            </div>

                            <!-- Meta Info -->
                            <div class="flex items-center gap-4 mt-3 text-xs text-gray-500 dark:text-gray-400">
                                <span>Created {{ $shortUrl->created_at->diffForHumans() }}</span>
                                @if($shortUrl->last_clicked_at)
                                    <span>Last clicked {{ $shortUrl->last_clicked_at->diffForHumans() }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            <button 
                                wire:click="delete({{ $shortUrl->id }})" 
                                wire:confirm="Are you sure you want to delete this short URL?"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                title="Delete"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $shortUrls->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow border border-gray-200 dark:border-zinc-800 p-12 text-center">
            <div class="w-20 h-20 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                </svg>
            </div>
            <flux:heading size="lg" class="text-gray-900 dark:text-white mb-2">No Short URLs Yet</flux:heading>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                @if($search)
                    No URLs found matching "{{ $search }}"
                @else
                    Start creating short URLs to see them here
                @endif
            </p>
            @if(!$search)
                <a href="{{ route('short-urls.create') }}" wire:navigate>
                    <flux:button variant="primary" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700">
                        Create Your First Short URL
                    </flux:button>
                </a>
            @endif
        </div>
    @endif
</div>
