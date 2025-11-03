<!-- resources/views/posts/show.blade.php -->
<x-layout>
    <x-slot:title>{{ $post->title }} - News</x-slot:title>

    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                <a href="{{ route('posts.index') }}" class="text-sm text-blue-600 hover:underline">&#8592; Back to News</a>

                <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold text-gray-900">{{ $post->title }}</h1>

                <div class="mt-2 text-sm text-gray-500">
                    By <span class="font-medium text-gray-700">{{ $post->user->name ?? 'Unknown' }}</span>
                    · {{ $post->created_at->format('F j, Y') }}
                    @if(isset($post->reading_time))
                    · {{ $post->reading_time }} min read
                    @endif
                </div>
            </div>

            @can('update', $post)
            <div class="flex items-center gap-2">
                <a href="#" class="inline-flex items-center px-3 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm rounded-md shadow">
                    Edit
                </a>

                <form method="POST" action="#" onsubmit="return confirm('Delete this post?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-md shadow">
                        Delete
                    </button>
                </form>
            </div>
            @endcan
        </div>

        @if(!empty($post->image))
            <div class="mb-6">
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full rounded-lg shadow-md object-cover h-64 sm:h-96">
            </div>
        @endif

        <article class="prose prose-lg max-w-none text-gray-700 mb-6">
            {!! $post->body ?? nl2br(e($post->description ?? '')) !!}
        </article>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                @if(!empty($post->tags))
                    @foreach(explode(',', $post->tags) as $tag)
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">{{ucwords(trim($tag)) }}</span>
                    @endforeach
                @endif
            </div>

            <div class="flex items-center gap-2">
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener" class="inline-flex items-center px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded-md">
                    Share
                </a>

                <a href="{{ route('posts.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-100 hover:bg-gray-200 text-sm rounded-md">
                    More posts
                </a>
            </div>
        </div>
    </div>
</x-layout>
