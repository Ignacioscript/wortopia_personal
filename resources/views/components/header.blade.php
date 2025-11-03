

<header class="bg-blue-900 text-white p-4" x-data="{open: false}">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-semibold">
            <a href="{{url('/')}}" class="{{request()->is('/') ? 'text-yellow-500 font-bold' : ''}}">Workopia</a>
        </h1>
        <nav class="hidden md:flex items-center space-x-4">
            <x-nav-link id="name" name="title" :url="route('home')" :active="request()->is('/') "> Home</x-nav-link>
            <x-nav-link :url="route('jobs.index')" :active="request()->is('jobs')">Jobs</x-nav-link>
            <x-nav-link :url="route('posts.index')" :active="request()->is('posts')">News</x-nav-link>
            @auth
{{--            <x-nav-link :url="route('jobs.show')" :active="request()->is('jobs/saved')">Saved</x-nav-link>--}}
{{--            <x-nav-link  href="#" :active="request()->is('dashboard')" icon="gauge">Dashboard</x-nav-link>--}}

            <x-logout-button/>
            <x-button-link :url="route('jobs.create')" icon="edit">Create Job</x-button-link>
            @else
                <x-nav-link :url="route('login')" :active="request()->is('login')">Login</x-nav-link>
                <x-nav-link :url="route('register')" :active="request()->is('register')">Register</x-nav-link>
            @endauth
        </nav>
        <button @click="open = !open" id="hamburger" class="text-white md:hidden flex items-center">
            <i class="fa fa-bars text-2xl"></i>
        </button>
    </div>
    <!-- Mobile Menu -->
    <nav x-show="open" @click.away="open = false" id="mobile-menu" class="md:hidden bg-blue-900 text-white mt-5 pb-4 space-y-2">
        <x-nav-link :url="route('home')" :active="request()->is('/')" :mobile="true">Home</x-nav-link>
        <x-nav-link :url="route('jobs.index')" :active="request()->is('jobs')" :mobile="true">Jobs</x-nav-link>
        <x-nav-link :url="route('posts.index')" :active="request()->is('posts')">News</x-nav-link>


        <a href="{{url('/dashboard')}}" class="block text-white hover:underline py-2">
            <i class="fa fa-gauge mr-1"></i> Dashboard
        </a>
        @auth
        <x-button-link :url="route('jobs.create')" icon="edit" :mobile="true" :block="true">Create Job</x-button-link>
        @else
        <x-nav-link :url="route('login')" :active="request()->is('login')">Login</x-nav-link>
        <x-nav-link :url="route('register')" :active="request()->is('register')">Register</x-nav-link>
        @endauth
    </nav>
</header>
