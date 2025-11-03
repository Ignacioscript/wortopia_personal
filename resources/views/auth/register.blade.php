<x-layout>
    <div class="bg-white rounded-lg shadow-md w-full md:max-w-xl mx-auto mt-12 p-8 py-12">
    <h2 class="text-4xl text-center font-bold mb-4">Register</h2>
        <form action="{{route('register.store')}}" method="POST">
            @csrf
            <x-inputs.label-input input="name" placeholder="John Doe">Full Name</x-inputs.label-input>
            <x-inputs.label-input input="email" placeholder="johndoe@example.com" type="email">Email</x-inputs.label-input>
            <x-inputs.label-input input="password" placeholder="8 characteres min" type="password">Password</x-inputs.label-input>
            <x-inputs.label-input input="password_confirmation" placeholder="retype password" type="password">Confirm Password</x-inputs.label-input>

            <button type = "submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded focus:outline-none">Submit</button >
            <p class="mt-4 text-gray-500">
                Already have an account?
                <a href="{{route('login')}}" class="text-blue-500 hover:underline">Login</a>
            </p>
        </form>
    </div>
</x-layout>
