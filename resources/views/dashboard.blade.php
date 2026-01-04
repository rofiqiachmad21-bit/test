<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Posts Card -->
                <a href="{{ route('admin.posts.index') }}" class="group block transform transition duration-300 hover:scale-105">
                    <div class="bg-gradient-to-br from-pink-500 to-pink-700 rounded-lg shadow-lg p-6 text-white relative overflow-hidden">
                        <div class="absolute right-0 top-0 opacity-20 transform translate-x-3 -translate-y-3">
                             <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        </div>
                        <div class="relative z-10">
                            <p class="text-pink-100 font-semibold mb-1">Total Posts</p>
                            <h3 class="text-4xl font-bold">{{ $postsCount }}</h3>
                            <div class="mt-4 flex items-center text-sm font-medium text-pink-100 group-hover:text-white">
                                View Details <span class="ml-1 transition-transform group-hover:translate-x-1">&rarr;</span>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Categories Card -->
                <a href="{{ route('admin.categories.index') }}" class="group block transform transition duration-300 hover:scale-105">
                     <div class="bg-gradient-to-br from-rose-500 to-rose-700 rounded-lg shadow-lg p-6 text-white relative overflow-hidden">
                        <div class="absolute right-0 top-0 opacity-20 transform translate-x-3 -translate-y-3">
                           <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        </div>
                        <div class="relative z-10">
                            <p class="text-rose-100 font-semibold mb-1">Categories</p>
                            <h3 class="text-4xl font-bold">{{ $categoriesCount }}</h3>
                            <div class="mt-4 flex items-center text-sm font-medium text-rose-100 group-hover:text-white">
                                Manage Categories <span class="ml-1 transition-transform group-hover:translate-x-1">&rarr;</span>
                            </div>
                         </div>
                    </div>
                </a>

                <!-- Comments Card -->
                <a href="{{ route('admin.comments.index') }}" class="group block transform transition duration-300 hover:scale-105">
                     <div class="bg-gradient-to-br from-fuchsia-500 to-fuchsia-700 rounded-lg shadow-lg p-6 text-white relative overflow-hidden">
                        <div class="absolute right-0 top-0 opacity-20 transform translate-x-3 -translate-y-3">
                           <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <div class="relative z-10">
                            <p class="text-fuchsia-100 font-semibold mb-1">Comments</p>
                            <h3 class="text-4xl font-bold">{{ $commentsCount }}</h3>
                            <div class="mt-4 flex items-center text-sm font-medium text-fuchsia-100 group-hover:text-white">
                                Moderate Comments <span class="ml-1 transition-transform group-hover:translate-x-1">&rarr;</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Posts -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                             <h3 class="text-lg font-bold text-gray-900 dark:text-white">Recent Posts</h3>
                             <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-pink-600 hover:text-pink-500 dark:text-pink-400">View All</a>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 rounded-l-lg">Title</th>
                                        <th scope="col" class="px-4 py-3">Date</th>
                                        <th scope="col" class="px-4 py-3 rounded-r-lg">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPosts as $post)
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white whitespace-nowrap overflow-hidden text-ellipsis max-w-xs">
                                                {{ $post->title }}
                                            </td>
                                            <td class="px-4 py-3">
                                                {{ $post->created_at->format('M d') }}
                                            </td>
                                            <td class="px-4 py-3">
                                                 <span class="px-2 py-1 font-semibold leading-tight text-white rounded-full {{ $post->status === 'published' ? 'bg-green-500' : 'bg-gray-500' }} text-xs">
                                                    {{ ucfirst($post->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if($recentPosts->isEmpty())
                                         <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                            <td colspan="3" class="px-4 py-3 text-center">No posts yet.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Comments -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-6">
                             <h3 class="text-lg font-bold text-gray-900 dark:text-white">Recent Comments</h3>
                             <a href="{{ route('admin.comments.index') }}" class="text-sm font-semibold text-pink-600 hover:text-pink-500 dark:text-pink-400">View All</a>
                        </div>
                        <div class="space-y-4">
                            @foreach($recentComments as $comment)
                                <div class="group flex items-start space-x-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition border border-transparent hover:border-gray-100 dark:hover:border-gray-600">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 rounded-full bg-pink-100 dark:bg-pink-900 flex items-center justify-center text-pink-700 dark:text-pink-300 font-bold text-xs">
                                            {{ substr($comment->name, 0, 2) }}
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                         <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ $comment->name }}
                                            <span class="text-gray-400 font-normal">on</span> 
                                            <a href="{{ route('posts.show', $comment->post) }}" class="text-pink-500 hover:underline hover:text-pink-600">{{ Str::limit($comment->post->title, 15) }}</a>
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 italic line-clamp-2">"{{ $comment->content }}"</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                             @if($recentComments->isEmpty())
                                <p class="text-center text-gray-500 text-sm py-4">No comments yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>