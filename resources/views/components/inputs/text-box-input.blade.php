@props(['input', 'value' => ''])

<div class="mb-4">
    <label class="block text-gray-700" for="{{$input}}">{{$slot}}</label>
    <textarea {{$attributes->merge(['id'=>$input, 'name'=>$input, 'cols'=>'30', 'rows'=>'7', 'placeholder'=>''])}}
        class="w-full px-4 py-2 border rounded focus:outline-none @error($input) border-red-500 @enderror"
    >{{old($input, $value)}}</textarea>
    @error($input)
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
