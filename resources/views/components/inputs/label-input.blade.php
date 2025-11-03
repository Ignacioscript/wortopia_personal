@props(['input'])
<div class="mb-4">
    <label class="block text-gray-700" for="{{$input}}">{{$slot}}</label>
    <input {{$attributes->merge(['id' => $input, 'type'=> "text", 'name' => $input, 'placeholder'=> " " ])}}
           class="w-full px-4 py-2 border rounded focus:outline-none @error($input) border-red-500 @enderror"
           value="{{old($input)}}"
    />
    @error($input)
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
