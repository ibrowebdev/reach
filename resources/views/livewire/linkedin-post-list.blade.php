<div class="max-w-7xl mx-auto p-6">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <flux:heading size="xl" class="text-gray-900 dark:text-white">My LinkedIn Posts</flux:heading>
            <flux:subheading class="mt-2">Manage your generated LinkedIn content</flux:subheading>
        </div>
        <a href="{{ route('linkedin-posts.create') }}" wire:navigate>
            <flux:button variant="primary" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Generate New Post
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
            placeholder="Search posts by title or content..."
            icon="magnifying-glass"
        />
    </div>

    <!-- Posts List -->
    @if($posts->count() > 0)
        <div class="space-y-4">
            @foreach($posts as $post)
                <div class="bg-white dark:bg-zinc-900 rounded-xl shadow border border-gray-200 dark:border-zinc-800 p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <!-- Title and Meta -->
                            <div class="flex items-center gap-3 mb-3">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white truncate">
                                    {{ $post->title }}
                                </h3>
                                @if($post->is_favorite)
                                    <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endif
                            </div>

                            <!-- Topic -->
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">
                                <span class="font-medium">Topic:</span> {{ $post->topic }}
                            </p>

                            <!-- Tags -->
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                @if($post->tone)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                                        {{ ucfirst($post->tone) }}
                                    </span>
                                @endif
                                @if($post->audience)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400">
                                        {{ ucfirst($post->audience) }}
                                    </span>
                                @endif
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $post->word_count }} words
                                </span>
                            </div>

                            <!-- Generated Content Preview -->
                            <div class="bg-gray-50 dark:bg-zinc-800/50 rounded-lg p-4 mb-4">
                                <p class="text-sm text-gray-700 dark:text-gray-300 line-clamp-3 whitespace-pre-wrap">{{ $post->generated_content }}</p>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-3">
                                <button 
                                    type="button"
                                    onclick="navigator.clipboard.writeText(`{{ addslashes($post->generated_content) }}`); this.innerHTML = 'Copied!'; setTimeout(() => this.innerHTML = 'Copy', 2000)"
                                    class="px-3 py-1.5 bg-purple-600 text-white rounded text-xs font-medium hover:bg-purple-700 transition-colors flex items-center gap-1"
                                >
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    Copy
                                </button>

                                <button 
                                    wire:click="toggleFavorite({{ $post->id }})"
                                    class="px-3 py-1.5 {{ $post->is_favorite ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }} dark:bg-zinc-800 dark:text-gray-300 dark:hover:bg-zinc-700 rounded text-xs font-medium transition-colors flex items-center gap-1"
                                    title="{{ $post->is_favorite ? 'Remove from favorites' : 'Add to favorites' }}"
                                >
                                    <svg class="w-3 h-3" fill="{{ $post->is_favorite ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                    </svg>
                                    {{ $post->is_favorite ? 'Favorited' : 'Favorite' }}
                                </button>

                                <button 
                                    wire:click="delete({{ $post->id }})" 
                                    wire:confirm="Are you sure you want to delete this post?"
                                    class="px-3 py-1.5 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded text-xs font-medium transition-colors flex items-center gap-1"
                                    title="Delete"
                                >
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Delete
                                </button>
                            </div>

                            <!-- Meta Info -->
                            <div class="flex items-center gap-4 mt-3 text-xs text-gray-500 dark:text-gray-400">
                                <span>Created {{ $post->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white dark:bg-zinc-900 rounded-xl shadow border border-gray-200 dark:border-zinc-800 p-12 text-center">
            <div class="w-20 h-20 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </div>
            <flux:heading size="lg" class="text-gray-900 dark:text-white mb-2">No LinkedIn Posts Yet</flux:heading>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                @if($search)
                    No posts found matching "{{ $search }}"
                @else
                    Start generating engaging LinkedIn content with AI
                @endif
            </p>
            @if(!$search)
                <a href="{{ route('linkedin-posts.create') }}" wire:navigate>
                    <flux:button variant="primary" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700">
                        Generate Your First Post
                    </flux:button>
                </a>
            @endif
        </div>
    @endif
</div>
