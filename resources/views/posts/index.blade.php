@php use App\Models\Post; @endphp
<x-layout >
    <x-slot:title >News Page</x-slot:title >

    @can('create', Post::class)
        <div class = "flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6" >
            <h2 class = "text-2xl font-semibold text-gray-900" >News & Posts</h2 >

            <a href = "#"
               class = "inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-blue-300" >
                <!-- Plus icon -->
                <svg class = "w-4 h-4" fill = "none" stroke = "currentColor" stroke-width = "2" viewBox = "0 0 24 24" aria-hidden = "true" xmlns = "http://www.w3.org/2000/svg" >
                    <path stroke-linecap = "round" stroke-linejoin = "round" d = "M12 4v16m8-8H4" ></path >
                </svg >
                Create New Post
            </a >
        </div >
    @endcan

    <div class = "grid grid-cols-1 md:grid-cols-3 gap-4 mb-6" >

        @foreach($posts as $post)
            <!-- resources/views/posts/show.blade.php -->
            <div class = "max-w-2xl mx-auto bg-white rounded-lg shadow p-8 mt-10" >
                <a href = "{{route('posts.show', $post->id)}}" class = "text-3xl font-bold text-blue-900 mb-4 hover:text-red-500" >{{ $post->title }}</a >
                <p class = "text-gray-700 text-lg mb-6 leading-relaxed" >{{ $post->description }}</p >
                <div class = "flex flex-wrap gap-2 mt-4" >
                    @foreach(explode(',', $post->tags) as $tag)
                        <span class = "bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium" >{{ucwords(trim($tag)) }}</span >
                    @endforeach
                </div >
            </div >

        @endforeach


    </div >

</x-layout >
