<x-public-layout>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Main News Feed -->
        <div class="md:col-span-3">
            <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-white border-l-4 border-indigo-600 pl-4">Latest
                News</h1>

            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($posts as $post)
                        <article
                            class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col h-full">
                            @if($post->image)
                                <a href="{{ route('posts.show', $post) }}" class="block aspect-[3/2] overflow-hidden group">
                                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"
                                        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                </a>
                            @else
                                <div class="h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <span class="text-gray-400">No Image</span>
                                </div>
                            @endif
                            <div class="p-5 flex-grow flex flex-col">
                                <div class="flex items-center text-xs text-indigo-600 dark:text-indigo-400 font-semibold mb-2">
                                    <a href="{{ route('categories.show', $post->category) }}"
                                        class="uppercase tracking-wide hover:underline">{{ $post->category->name }}</a>
                                    <span class="mx-2">•</span>
                                    <span>{{ $post->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 leading-tight">
                                    <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-600 transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                <div class="text-gray-600 dark:text-gray-300 text-sm mb-4 flex-grow line-clamp-3">
                                    {!! Str::limit(strip_tags($post->content), 150) !!}
                                </div>
                                <a href="{{ route('posts.show', $post) }}"
                                    class="inline-block mt-auto text-indigo-600 font-semibold hover:tracking-wide transition-all">
                                    Read more &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <p class="text-gray-500 text-lg">No news found.</p>
                </div>
            @endif
        </div>
    </div>
</x-public-layout>