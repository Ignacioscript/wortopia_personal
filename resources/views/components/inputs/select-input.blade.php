@props(['subtitle', 'input'])


<div class="mb-4">
    <label class="block text-gray-700" for="{{$input}}" >{{$subtitle}}</label>
    <select {{$attributes->merge(['id' => $input, 'name'=> $input])}}
        class="w-full px-4 py-2 border rounded focus:outline-none @error($input) border-red-500 @enderror">
        {{$slot}}
    </select>
</div>
