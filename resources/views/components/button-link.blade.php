@props([
    'url' => route('home'),
    'icon' => null,
    'bgClass' => ' bg-yellow-500 ',
    'hoverClass' => ' hover:bg-yellow-600',
    'textClass' => ' text-black',
    'mobile' => false,
    'block' => false
    ])

@php
    $class = $mobile ? $bgClass . $hoverClass . $textClass . ' px-2 py-1 rounded' : $bgClass . $hoverClass . $textClass . ' px-4 py-2 rounded';
    if($block)
        $class .= ' block';
@endphp

<a {{$attributes->merge(['href' => $url, 'class' => $class])}}>
    @if($icon)
        <i class="fa fa-{{$icon}}"></i>
    @endif
    {{$slot}}
</a>
