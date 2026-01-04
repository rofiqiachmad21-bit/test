<x-public-layout>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <article class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                @if($post->image)
                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"
                        class="w-full h-auto object-cover max-h-[500px]">
                @endif

                <div class="p-8">
                    <div class="flex items-center text-sm text-indigo-600 dark:text-indigo-400 font-semibold mb-3">
                        <a href="{{ route('categories.show', $post->category) }}"
                            class="uppercase tracking-wide hover:underline">{{ $post->category->name }}</a>
                        <span class="mx-2">•</span>
                        <span>{{ $post->created_at->format('M d, Y') }}</span>
                        <span class="mx-2">•</span>
                        <span>by {{ $post->user->name ?? 'Admin' }}</span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">{{ $post->title }}
                    </h1>

                    <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300">
                        {!! $post->content !!}
                    </div>
                </div>
            </article>

            <!-- Comments Section -->
            <div class="mt-8 bg-white dark:bg-gray-800 rounded-lg shadow-md p-8">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Comments
                    ({{ $post->comments->count() }})</h3>

                <!-- Comment Form -->
                <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-10">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                            <input type="text" name="name" id="name"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="content"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Comment</label>
                        <textarea name="content" id="content" rows="3"
                            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:ring-indigo-500 focus:border-indigo-500"
                            required></textarea>
                    </div>
                    <button type="submit"
                        class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-md transition-colors">
                        Post Comment
                    </button>
                </form>

                <!-- List Comments -->
                <div class="space-y-6">
                    @foreach($post->comments as $comment)
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-6 last:border-0">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-bold text-gray-900 dark:text-white">{{ $comment->name }}</h4>
                                <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300">{{ $comment->content }}</p>
                        </div>
                    @endforeach
                    @if($post->comments->isEmpty())
                        <p class="text-gray-500 italic">No comments yet. Be the first to share your thoughts!</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar / Related -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 sticky top-24">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b pb-2">Related News</h3>
                <div class="space-y-6">
                    @foreach($relatedPosts as $related)
                        <div class="flex flex-col">
                            @if($related->image)
                                <a href="{{ route('posts.show', $related) }}" class="mb-2 overflow-hidden rounded-md">
                                    <img src="{{ Storage::url($related->image) }}" alt="{{ $related->title }}"
                                        class="w-full h-32 object-cover hover:scale-105 transition-transform">
                                </a>
                            @endif
                            <a href="{{ route('posts.show', $related) }}">
                                <h4
                                    class="font-semibold text-gray-800 dark:text-gray-200 hover:text-indigo-600 transition-colors leading-tight mb-1">
                                    {{ $related->title }}
                                </h4>
                            </a>
                            <span class="text-xs text-gray-500">{{ $related->created_at->format('M d') }}</span>
                        </div>
                    @endforeach
                    @if($relatedPosts->isEmpty())
                        <p class="text-gray-500 text-sm">No related news at the moment.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-public-layout>